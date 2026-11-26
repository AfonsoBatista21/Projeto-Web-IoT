-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Tempo de geração: 26-Nov-2026 às 12:07
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ecogym`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `cartoes`
--

CREATE TABLE `cartoes` (
  `id` int(11) NOT NULL,
  `uid_nfc` varchar(20) NOT NULL,
  `idutilizador` int(11) NOT NULL,
  `estado` enum('ativo','bloqueado','perdido') NOT NULL DEFAULT 'ativo',
  `data_emissao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `leitores`
--

CREATE TABLE `leitores` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `localizacao` varchar(100) DEFAULT NULL,
  `api_key` varchar(64) NOT NULL,
  `estado` enum('ativo','inativo') NOT NULL DEFAULT 'ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `pagamentos`
--

CREATE TABLE `pagamentos` (
  `id` int(11) NOT NULL,
  `idsessao` int(11) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `metodo` varchar(20) DEFAULT NULL,
  `estado` enum('pendente','pago','falhado') NOT NULL DEFAULT 'pendente',
  `data_hora` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sessoes`
--

CREATE TABLE `sessoes` (
  `id` int(11) NOT NULL,
  `idcartao` int(11) NOT NULL,
  `idutilizador` int(11) NOT NULL,
  `idtarifa` int(11) NOT NULL,
  `idleitorentrada` int(11) DEFAULT NULL,
  `idleitorsaida` int(11) DEFAULT NULL,
  `hora_entrada` datetime NOT NULL DEFAULT current_timestamp(),
  `hora_saida` datetime DEFAULT NULL,
  `duracao_min` int(11) DEFAULT NULL,
  `valor_cobrado` decimal(10,2) DEFAULT NULL,
  `estado` enum('aberta','fechada','anulada') NOT NULL DEFAULT 'aberta',
  `cartao_sessao_aberta` int(11) GENERATED ALWAYS AS (if(`estado` = 'aberta',`idcartao`,NULL)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tarifas`
--

CREATE TABLE `tarifas` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `preco_bloco` decimal(10,4) NOT NULL,
  `duracao_bloco_min` int(11) NOT NULL,
  `ativa` tinyint(1) NOT NULL DEFAULT 1,
  `data_inicio` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `tarifas`
--

INSERT INTO `tarifas` (`id`, `nome`, `preco_bloco`, `duracao_bloco_min`, `ativa`, `data_inicio`) VALUES
(1, 'Normal', 0.6000, 15, 1, '2026-01-01');

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

CREATE TABLE `utilizadores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `telemovel` varchar(20) DEFAULT NULL,
  `papel` varchar(10) NOT NULL DEFAULT 'cliente',
  `estado` enum('ativo','inativo') NOT NULL DEFAULT 'ativo',
  `data_registo` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `cartoes`
--
ALTER TABLE `cartoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uid_nfc` (`uid_nfc`),
  ADD KEY `idutilizador` (`idutilizador`);

--
-- Índices para tabela `leitores`
--
ALTER TABLE `leitores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `api_key` (`api_key`);

--
-- Índices para tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idsessao` (`idsessao`);

--
-- Índices para tabela `sessoes`
--
ALTER TABLE `sessoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cartao_sessao_aberta` (`cartao_sessao_aberta`),
  ADD KEY `idcartao` (`idcartao`),
  ADD KEY `idutilizador` (`idutilizador`),
  ADD KEY `idtarifa` (`idtarifa`),
  ADD KEY `idleitorentrada` (`idleitorentrada`),
  ADD KEY `idleitorsaida` (`idleitorsaida`);

--
-- Índices para tabela `tarifas`
--
ALTER TABLE `tarifas`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cartoes`
--
ALTER TABLE `cartoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `leitores`
--
ALTER TABLE `leitores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `sessoes`
--
ALTER TABLE `sessoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tarifas`
--
ALTER TABLE `tarifas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `cartoes`
--
ALTER TABLE `cartoes`
  ADD CONSTRAINT `cartoes_ibfk_1` FOREIGN KEY (`idutilizador`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD CONSTRAINT `pagamentos_ibfk_1` FOREIGN KEY (`idsessao`) REFERENCES `sessoes` (`id`);

--
-- Limitadores para a tabela `sessoes`
--
ALTER TABLE `sessoes`
  ADD CONSTRAINT `sessoes_ibfk_1` FOREIGN KEY (`idcartao`) REFERENCES `cartoes` (`id`),
  ADD CONSTRAINT `sessoes_ibfk_2` FOREIGN KEY (`idutilizador`) REFERENCES `utilizadores` (`id`),
  ADD CONSTRAINT `sessoes_ibfk_3` FOREIGN KEY (`idtarifa`) REFERENCES `tarifas` (`id`),
  ADD CONSTRAINT `sessoes_ibfk_4` FOREIGN KEY (`idleitorentrada`) REFERENCES `leitores` (`id`),
  ADD CONSTRAINT `sessoes_ibfk_5` FOREIGN KEY (`idleitorsaida`) REFERENCES `leitores` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
