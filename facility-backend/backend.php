<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once '/home/rafael/Projeto-Web-IoT-main/api-projeto/config/database.php';

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

const MQTT_HOST = '127.0.0.1';
const MQTT_PORT = 1883;
const MQTT_CLIENT_ID = 'PHP_FACILITY_BACKEND';

const TOPIC_SCAN = 'facility/card/scan';
const TOPIC_RESPONSE = 'facility/card/response';

function sendResponse(MqttClient $mqtt, array $response): void
{
    $mqtt->publish(
        TOPIC_RESPONSE,
        json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                   0,
                   false
    );
}

function processScan(PDO $pdo, string $uid, string $deviceId): array
{
    $pdo->beginTransaction();

    try {
        // Check that the RFID reader exists and is active.
        $readerQuery = $pdo->prepare(
            "SELECT id FROM leitores
            WHERE nome = ? AND estado = 'ativo'
            LIMIT 1"
        );
        $readerQuery->execute([$deviceId]);
        $reader = $readerQuery->fetch();

        if (!$reader) {
            throw new RuntimeException('Reader not registered or inactive');
        }

        $readerId = (int) $reader['id'];

        // Find the card and its owner.
        $cardQuery = $pdo->prepare(
            "SELECT c.id AS card_id, c.idutilizador, u.estado AS user_state
            FROM cartoes c
            JOIN utilizadores u ON u.id = c.idutilizador
            WHERE c.uid_nfc = ? AND c.estado = 'ativo'
            LIMIT 1
            FOR UPDATE"
        );
        $cardQuery->execute([$uid]);
        $card = $cardQuery->fetch();

        if (!$card || $card['user_state'] !== 'ativo') {
            throw new RuntimeException('Card not registered, blocked or user inactive');
        }

        $cardId = (int) $card['card_id'];
        $userId = (int) $card['idutilizador'];

        // Is this card already inside?
        $sessionQuery = $pdo->prepare(
            "SELECT
            s.id,
            s.idtarifa,
            TIMESTAMPDIFF(SECOND, s.hora_entrada, NOW()) AS duration_seconds,
                                      t.preco_bloco,
                                      t.duracao_bloco_min
                                      FROM sessoes s
                                      JOIN tarifas t ON t.id = s.idtarifa
                                      WHERE s.idcartao = ? AND s.estado = 'aberta'
                                      LIMIT 1
                                      FOR UPDATE"
        );
        $sessionQuery->execute([$cardId]);
        $session = $sessionQuery->fetch();

        // No open session: register entry.
        if (!$session) {
            $tariffQuery = $pdo->query(
                "SELECT id
                FROM tarifas
                WHERE ativa = 1 AND data_inicio <= CURDATE()
            ORDER BY data_inicio DESC
            LIMIT 1"
            );
            $tariff = $tariffQuery->fetch();

            if (!$tariff) {
                throw new RuntimeException('No active tariff is configured');
            }

            $insert = $pdo->prepare(
                "INSERT INTO sessoes
                (idcartao, idutilizador, idtarifa, idleitorentrada, estado)
            VALUES (?, ?, ?, ?, 'aberta')"
            );
            $insert->execute([
                $cardId,
                $userId,
                (int) $tariff['id'],
                             $readerId
            ]);

            $sessionId = (int) $pdo->lastInsertId();

            $pdo->commit();

            return [
                'card_uid' => $uid,
                'status' => 'success',
                'action' => 'entry',
                'session_id' => $sessionId,
                'user_id' => $userId,
                'message' => 'Entry registered'
            ];
        }

        // Open session found: register exit and calculate payment.
        $sessionId = (int) $session['id'];
        $durationSeconds = max(0, (int) $session['duration_seconds']);
        $blockMinutes = (int) $session['duracao_bloco_min'];
        $blockPrice = (float) $session['preco_bloco'];

        if ($blockMinutes <= 0) {
            throw new RuntimeException('Invalid tariff block duration');
        }

        $durationMinutes = (int) ceil($durationSeconds / 60);

        // Any positive visit is charged at least one block.
        $blocks = $durationSeconds > 0
        ? (int) ceil($durationSeconds / ($blockMinutes * 60))
        : 0;

        $price = round($blocks * $blockPrice, 2);
        ini_set('serialize_precision', '-1');

        $update = $pdo->prepare(
            "UPDATE sessoes
            SET hora_saida = NOW(),
                                duracao_min = ?,
                                valor_cobrado = ?,
                                idleitorsaida = ?,
                                estado = 'fechada'
                                WHERE id = ? AND estado = 'aberta'"
        );
        $update->execute([
            $durationMinutes,
            $price,
            $readerId,
            $sessionId
        ]);

        if ($update->rowCount() !== 1) {
            throw new RuntimeException('Could not close the session');
        }

        $payment = $pdo->prepare(
            "INSERT INTO pagamentos (idsessao, valor, estado)
        VALUES (?, ?, 'pendente')"
        );
        $payment->execute([$sessionId, $price]);

        $pdo->commit();

        return [
            'card_uid' => $uid,
            'status' => 'success',
            'action' => 'exit',
            'session_id' => $sessionId,
            'user_id' => $userId,
            'duration_minutes' => $durationMinutes,
            'price' => $price,
            'message' => 'Exit registered. Payment pending'
        ];

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}

// Connect to MySQL.
$database = new Database();
$pdo = $database->getConnection();

echo "MySQL connection successful.\n";

// Connect to the MQTT broker.
$mqtt = new MqttClient(MQTT_HOST, MQTT_PORT, MQTT_CLIENT_ID);
$settings = (new ConnectionSettings())->setKeepAliveInterval(60);

$mqtt->connect($settings, true);

echo "Connected to MQTT broker.\n";
echo "Listening on " . TOPIC_SCAN . " ...\n";

// Listen for RFID scans from the ESP32.
$mqtt->subscribe(TOPIC_SCAN, function ($topic, $message) use ($mqtt, $pdo) {
    echo "\nReceived: {$message}\n";

    $data = json_decode($message, true);

    if (!is_array($data)) {
        echo "Invalid JSON received.\n";
        return;
    }

    $uid = strtoupper(trim($data['card_uid'] ?? ''));
    $deviceId = trim($data['device_id'] ?? '');

    if ($uid === '' || $deviceId === '') {
        echo "Missing card_uid or device_id.\n";
        return;
    }

    try {
        $response = processScan($pdo, $uid, $deviceId);
    } catch (Throwable $e) {
        echo "Scan error: " . $e->getMessage() . "\n";

        $response = [
            'card_uid' => $uid,
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    }

    sendResponse($mqtt, $response);

    echo "Response: " . json_encode($response) . "\n";
}, 0);

// Keep the subscriber running.
$mqtt->loop(true);
