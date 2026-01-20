-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 17/04/2025 às 20:11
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
-- Banco de dados: `bd_353_2`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `alunos`
--

CREATE TABLE `alunos` (
  `id_aluno` int(11) NOT NULL,
  `nome` varchar(30) DEFAULT NULL,
  `cpf` varchar(11) DEFAULT NULL,
  `data_nasc` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telefone` varchar(15) DEFAULT NULL,
  `endereco` varchar(50) DEFAULT NULL,
  `complemento` varchar(100) DEFAULT NULL,
  `sexo` char(1) DEFAULT NULL,
  `pcd` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `alunos`
--

INSERT INTO `alunos` (`id_aluno`, `nome`, `cpf`, `data_nasc`, `email`, `telefone`, `endereco`, `complemento`, `sexo`, `pcd`) VALUES
(5, 'tenis', '9999999', '2025-04-22', 'afonso@gmail.com', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(6, 'tenis', '9999999', '2025-04-22', 'afonso@gmail.com', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(7, 'tenis', '9999999', '2025-04-23', 'bigo@lutz', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(8, 'tenis', '9999999', '2025-04-23', 'bigo@lutz', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(9, 'tenis', '9999999', '2025-04-23', 'bigo@lutz', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(10, 'tenis', '9999999', '2025-04-23', 'bigo@lutz', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(11, 'tenis', '9999999', '2025-04-23', 'bigo@lutz', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(12, 'tenis', '9999999', '2025-04-23', 'bigo@lutz', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's');

-- --------------------------------------------------------

--
-- Estrutura para tabela `ocorrencias`
--

CREATE TABLE `ocorrencias` (
  `id_ocorrencia` int(11) NOT NULL,
  `especificacao` varchar(250) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `hora_ocorrencia` varchar(10) DEFAULT NULL,
  `local` varchar(250) DEFAULT NULL,
  `tipo_ocorrencia` varchar(50) DEFAULT NULL,
  `punicao` varchar(100) DEFAULT NULL,
  `atendimento` varchar(100) DEFAULT NULL,
  `nome_aluno` varchar(100) DEFAULT NULL,
  `gravidade` varchar(250) DEFAULT NULL,
  `Turma` varchar(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ocorrencias`
--

INSERT INTO `ocorrencias` (`id_ocorrencia`, `especificacao`, `data`, `hora_ocorrencia`, `local`, `tipo_ocorrencia`, `punicao`, `atendimento`, `nome_aluno`, `gravidade`, `Turma`) VALUES
(2, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '1 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(3, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '1 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(4, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '1 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(5, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '1 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(6, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '1 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(7, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', 'bilhete', 'zaira', 'otavio', 'leve', '333');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `alunos`
--
ALTER TABLE `alunos`
  ADD PRIMARY KEY (`id_aluno`);

--
-- Índices de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  ADD PRIMARY KEY (`id_ocorrencia`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `alunos`
--
ALTER TABLE `alunos`
  MODIFY `id_aluno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  MODIFY `id_ocorrencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
