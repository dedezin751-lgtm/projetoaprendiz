-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29/05/2026 às 19:49
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `projetosenac`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `aluno`
--

CREATE TABLE `aluno` (
  `id_aluno` int(11) NOT NULL,
  `nome_aluno` varchar(60) DEFAULT NULL,
  `cpf` varchar(30) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `senha_aluno` varchar(60) DEFAULT NULL,
  `id_empresa` int(11) DEFAULT NULL,
  `id_instituicao_educacao` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `aluno`
--

INSERT INTO `aluno` (`id_aluno`, `nome_aluno`, `cpf`, `email`, `senha_aluno`, `id_empresa`, `id_instituicao_educacao`) VALUES
(6, 'aluno 1 ', '123', 'aluno1@aluno1.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', 6, 5),
(7, 'aluno 22', '45622', 'aluno22@aluno22.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', 6, 5),
(8, 'aluno 3', '098', 'aluno3@aluno3.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', 1, 3),
(11, 'aluno38', '3838', 'aluno38@aluno38.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', 6, 9);

-- --------------------------------------------------------

--
-- Estrutura para tabela `dono_app`
--

CREATE TABLE `dono_app` (
  `id_dono_app` int(11) NOT NULL,
  `nome_usuario` varchar(60) DEFAULT NULL,
  `email` varchar(60) DEFAULT NULL,
  `senha` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `dono_app`
--

INSERT INTO `dono_app` (`id_dono_app`, `nome_usuario`, `email`, `senha`) VALUES
(1, 'marcyo', 'marcyo@marcyo.com', '7c4a8d09ca3762af61e59520943dc26494f8941b'),
(4, 'marilda', 'marilda@marilda', NULL),
(12, 'a', 'marcyorafael2016@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b');

-- --------------------------------------------------------

--
-- Estrutura para tabela `empresa`
--

CREATE TABLE `empresa` (
  `id_empresa` int(11) NOT NULL,
  `nome_empresa` varchar(60) DEFAULT NULL,
  `cnpj` varchar(30) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha_empresa` varchar(60) DEFAULT NULL,
  `id_dono_app` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `empresa`
--

INSERT INTO `empresa` (`id_empresa`, `nome_empresa`, `cnpj`, `email`, `senha_empresa`, `id_dono_app`) VALUES
(1, 'Senac', '145454132131', 'primatabatata@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', 1),
(6, 'Sescs', '098766', 'testes@testes.comx', '7c4a8d09ca3762af61e59520943dc26494f8941b', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `empresa_acompanha_aluno`
--

CREATE TABLE `empresa_acompanha_aluno` (
  `id_empresa_acompanha_aluno` int(11) NOT NULL,
  `presenca_falta` varchar(50) DEFAULT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `anexo_justifica` varchar(255) DEFAULT NULL,
  `data_hora_entrada` datetime DEFAULT NULL,
  `data_hora_saida` datetime DEFAULT NULL,
  `localizacao` varchar(255) DEFAULT NULL,
  `id_aluno` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `instituicao_educacao`
--

CREATE TABLE `instituicao_educacao` (
  `id_instituicao_educacao` int(11) NOT NULL,
  `nome_instituicao` varchar(60) DEFAULT NULL,
  `cnpj_instituicao` varchar(30) NOT NULL,
  `cod_turma` varchar(30) DEFAULT NULL,
  `id_empresa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `instituicao_educacao`
--

INSERT INTO `instituicao_educacao` (`id_instituicao_educacao`, `nome_instituicao`, `cnpj_instituicao`, `cod_turma`, `id_empresa`) VALUES
(3, 'ifal', '1234', '2026.232.2', 6),
(5, 'ufal', '3333', '3333', 6),
(6, 'escola maria das graças', '2222', '22.22.22', 1),
(9, 'escola do ricardo miau miau', '858585', '2026.232.223', 6);

-- --------------------------------------------------------

--
-- Estrutura para tabela `ponto`
--

CREATE TABLE `ponto` (
  `id_ponto` int(11) NOT NULL,
  `id_aluno` int(11) NOT NULL,
  `nome` varchar(60) NOT NULL,
  `nome_empresa` varchar(60) NOT NULL,
  `id_empresa` int(11) NOT NULL,
  `nome_instituicao` varchar(60) NOT NULL,
  `localizacao` varchar(60) NOT NULL,
  `data_hora` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ponto`
--

INSERT INTO `ponto` (`id_ponto`, `id_aluno`, `nome`, `nome_empresa`, `id_empresa`, `nome_instituicao`, `localizacao`, `data_hora`, `status`) VALUES
(2, 6, 'aluno 1 ', 'Sescs', 6, 'ufal', '-9.6643, -35.7279', '2026-05-29 17:28:11', 1),
(3, 6, 'aluno 1 ', 'Sescs', 6, 'ufal', '-9.6643, -35.7279', '2026-05-29 17:38:34', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `aluno`
--
ALTER TABLE `aluno`
  ADD PRIMARY KEY (`id_aluno`),
  ADD KEY `id_empresa` (`id_empresa`),
  ADD KEY `id_instituicao_educacao` (`id_instituicao_educacao`);

--
-- Índices de tabela `dono_app`
--
ALTER TABLE `dono_app`
  ADD PRIMARY KEY (`id_dono_app`);

--
-- Índices de tabela `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`id_empresa`),
  ADD KEY `id_dono_app` (`id_dono_app`);

--
-- Índices de tabela `empresa_acompanha_aluno`
--
ALTER TABLE `empresa_acompanha_aluno`
  ADD PRIMARY KEY (`id_empresa_acompanha_aluno`),
  ADD KEY `id_aluno` (`id_aluno`);

--
-- Índices de tabela `instituicao_educacao`
--
ALTER TABLE `instituicao_educacao`
  ADD PRIMARY KEY (`id_instituicao_educacao`),
  ADD KEY `id_empresa` (`id_empresa`);

--
-- Índices de tabela `ponto`
--
ALTER TABLE `ponto`
  ADD PRIMARY KEY (`id_ponto`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `aluno`
--
ALTER TABLE `aluno`
  MODIFY `id_aluno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `dono_app`
--
ALTER TABLE `dono_app`
  MODIFY `id_dono_app` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `empresa`
--
ALTER TABLE `empresa`
  MODIFY `id_empresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `empresa_acompanha_aluno`
--
ALTER TABLE `empresa_acompanha_aluno`
  MODIFY `id_empresa_acompanha_aluno` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `instituicao_educacao`
--
ALTER TABLE `instituicao_educacao`
  MODIFY `id_instituicao_educacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `ponto`
--
ALTER TABLE `ponto`
  MODIFY `id_ponto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `aluno`
--
ALTER TABLE `aluno`
  ADD CONSTRAINT `aluno_ibfk_1` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `aluno_ibfk_2` FOREIGN KEY (`id_instituicao_educacao`) REFERENCES `instituicao_educacao` (`id_instituicao_educacao`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `empresa`
--
ALTER TABLE `empresa`
  ADD CONSTRAINT `empresa_ibfk_1` FOREIGN KEY (`id_dono_app`) REFERENCES `dono_app` (`id_dono_app`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `empresa_acompanha_aluno`
--
ALTER TABLE `empresa_acompanha_aluno`
  ADD CONSTRAINT `empresa_acompanha_aluno_ibfk_1` FOREIGN KEY (`id_aluno`) REFERENCES `aluno` (`id_aluno`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `instituicao_educacao`
--
ALTER TABLE `instituicao_educacao`
  ADD CONSTRAINT `instituicao_educacao_ibfk_1` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
