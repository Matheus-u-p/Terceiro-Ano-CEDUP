-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 09/06/2025 às 01:17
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
-- Banco de dados: `novo_bd353`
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
(5, 'tenis', '999999988', '2025-04-22', 'afonso@gmail.com', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(6, 'tenis', '9999999', '2025-04-22', 'afonso@gmail.com', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(7, 'tenis', '9999999', '2025-04-23', 'bigo@lutz', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(8, 'tenis', '9999999', '2025-04-23', 'bigo@lutz', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(10, 'tenis', '9999999', '2025-04-23', 'bigo@lutz', '1399999999', 'Getulio Vargas', 'Rua 900', 'M', 's'),
(19, 'Matheus', '123456780', '2008-05-20', 'emailteste3@gmail.com', '23435454', 'alvaro catao', '345', 'M', 'N'),
(20, 'teste', '43232443290', '2025-06-19', 'testando12@gmail.com', '991151990', 'av. Assembleia de Deus', 'em algum canto', 'M', 'N');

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
(2, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '2 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(3, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '1 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(4, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '1 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(5, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '1 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(6, 'agressao em horario escola', '2025-04-10', '13:35', 'banheiro', 'agressao', '1 aula inteira no soe', 'zaira', 'otavio', 'leve', '333'),
(9, '', '0000-00-00', '', '', '', '', '', '', '', ''),
(10, '', '0000-00-00', '', '', '', '', '', '', '', ''),
(11, 'agressao em horario escolar', '2025-06-25', '18:42', 'banheiro', 'agressao', 'bilhete', 'zaira', 'matheus', 'leve', '333');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `senha` varchar(40) NOT NULL,
  `tipo` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `login`, `senha`, `tipo`) VALUES
(6, 'testando@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'U');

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
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `alunos`
--
ALTER TABLE `alunos`
  MODIFY `id_aluno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  MODIFY `id_ocorrencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
