# 🌱 EcoSports

> **Pagas só o que treinas.**

O **EcoSports** é um projeto académico para gestão de utilização de espaços desportivos. A versão atual inclui uma aplicação web com registo, autenticação, perfil de cliente e dashboards ligados a uma base de dados MySQL/MariaDB.

O pagamento proporcional ao tempo de utilização é o objetivo do projeto, mas o registo NFC, a cobrança e a integração completa com o hardware ainda não estão validados de ponta a ponta.

Projeto desenvolvido no âmbito do 1.º trimestre do 1.º ano do **CTeSP em Programação Web, Dispositivos e Aplicações Móveis (PWDAM)**, na **Escola Superior de Tecnologia do Instituto Politécnico de Setúbal**, na unidade curricular de IoT, por o grupo **Mafarricos** (2026).

---

## 📌 Índice

- [Objetivo](#-objetivo)
- [Funcionalidades disponíveis](#-funcionalidades-disponíveis)
- [Tarifa configurada](#-tarifa-configurada)
- [Tecnologias](#-tecnologias)
- [Limitações atuais](#-limitações-atuais)

---

## 🎯 Objetivo

O projeto explora um modelo em que o custo de utilização de um espaço desportivo depende do tempo utilizado, como alternativa a uma mensalidade fixa. Esta é a finalidade proposta; não significa que a cobrança automática esteja disponível na versão atual.

## ✨ Funcionalidades disponíveis

- Registo de conta de cliente e início/fim de sessão.
- Consulta e edição do nome, email e telemóvel no perfil.
- Dashboard de cliente com contagem de cartões ativos, sessões abertas/concluídas e pagamentos registados como pagos.
- Consulta, no perfil, de cartões, sessões e pagamentos guardados na base de dados.
- Página de administração protegida por papel, com contagens de utilizadores, cartões, sessões abertas e pagamentos pendentes.
- Formulário de contacto com validação; o envio de email depende de configuração SMTP no ambiente.

Os dashboards mostram dados que já existam na base de dados. O ficheiro SQL inclui a estrutura e uma tarifa, mas não inclui contas, cartões, sessões ou pagamentos de demonstração.

## 💶 Tarifa configurada

A base de dados incluída configura uma tarifa de **0,60 € por bloco de 15 minutos**. O código do backend calcula o custo arredondando a utilização para blocos; por isso, não é uma cobrança proporcional ao minuto. O fecho de sessão cria um pagamento pendente. Não existe processamento nem confirmação automática de pagamentos.

---

## 🛠️ Tecnologias

| Camada | Tecnologia |
|---|---|
| Front-End | HTML, CSS e JavaScript |
| Back-End web | PHP e PDO |
| Base de Dados | MySQL/MariaDB |
| Comunicação IoT presente no código | ESP32, RFID e MQTT |

## ⚠️ Limitações atuais

- A página de administração apresenta apenas um resumo; não permite gerir contas, cartões, leitores, tarifas ou pagamentos.
- Não existe gestão de saldo, carregamento de cartões ou cobrança real.
- O registo de cartões e sessões não é feito através da interface web.
- O fluxo de contacto só envia email se o servidor tiver SMTP configurado.
- A integração com ESP32/MQTT e o fluxo completo de utilização ainda precisam de configuração e validação no ambiente de execução.

---
