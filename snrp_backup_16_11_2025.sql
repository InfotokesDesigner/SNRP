-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 17/11/2026 às 01:57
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
-- Banco de dados: `snrp`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `auditorias`
--

CREATE TABLE `auditorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `acao` varchar(50) NOT NULL,
  `modulo` varchar(100) DEFAULT NULL,
  `auditable_type` varchar(150) DEFAULT NULL,
  `auditable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `dados_anteriores` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dados_anteriores`)),
  `dados_novos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dados_novos`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `auditorias`
--

INSERT INTO `auditorias` (`id`, `user_id`, `acao`, `modulo`, `auditable_type`, `auditable_id`, `descricao`, `dados_anteriores`, `dados_novos`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(2, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-03 08:59:37', '2026-09-03 08:59:37'),
(3, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-03 09:00:05', '2026-09-03 09:00:05'),
(4, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-03 09:00:15', '2026-09-03 09:00:15'),
(5, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-03 09:09:07', '2026-09-03 09:09:07'),
(6, NULL, 'editar', 'pessoa', 'App\\Models\\Pessoa', 1, 'Pessoa atualizado.', '{\"id\":1,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000001\",\"nome_completo\":\"Jelson Fernandes\",\"bi\":null,\"nif\":null,\"data_nascimento\":null,\"sexo\":null,\"telefone\":\"900000000\",\"email\":\"jelson@email.com\",\"morada\":\"Viana - Luanda\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-07 14:53:54\",\"updated_at\":\"2026-08-19 13:06:26\"}', '{\"id\":1,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000001\",\"nome_completo\":\" - TESTE AUDITORIA\",\"bi\":null,\"nif\":null,\"data_nascimento\":null,\"sexo\":null,\"telefone\":\"900000000\",\"email\":\"jelson@email.com\",\"morada\":\"Viana - Luanda\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-07 14:53:54\",\"updated_at\":\"2026-09-03 10:54:46\"}', '127.0.0.1', 'Symfony', '2026-09-03 09:54:46', '2026-09-03 09:54:46'),
(7, NULL, 'editar', 'pessoa', 'App\\Models\\Pessoa', 1, 'Pessoa atualizado.', '{\"id\":1,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000001\",\"nome_completo\":\" - TESTE AUDITORIA\",\"bi\":null,\"nif\":null,\"data_nascimento\":null,\"sexo\":null,\"telefone\":\"900000000\",\"email\":\"jelson@email.com\",\"morada\":\"Viana - Luanda\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-07 14:53:54\",\"updated_at\":\"2026-09-03 10:54:46\"}', '{\"id\":1,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000001\",\"nome_completo\":\" - TESTE AUDITORIA - TESTE AUDITORIA\",\"bi\":null,\"nif\":null,\"data_nascimento\":null,\"sexo\":null,\"telefone\":\"900000000\",\"email\":\"jelson@email.com\",\"morada\":\"Viana - Luanda\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-07 14:53:54\",\"updated_at\":\"2026-09-03 10:58:44\"}', '127.0.0.1', 'Symfony', '2026-09-03 09:58:44', '2026-09-03 09:58:44'),
(8, NULL, 'editar', 'pessoa', 'App\\Models\\Pessoa', 1, 'Pessoa atualizado.', '{\"id\":1,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000001\",\"nome_completo\":\" - TESTE AUDITORIA - TESTE AUDITORIA\",\"bi\":null,\"nif\":null,\"data_nascimento\":null,\"sexo\":null,\"telefone\":\"900000000\",\"email\":\"jelson@email.com\",\"morada\":\"Viana - Luanda\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-07 14:53:54\",\"updated_at\":\"2026-09-03 10:58:44\"}', '{\"id\":1,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000001\",\"nome_completo\":\"Jelson Fernandes\",\"bi\":null,\"nif\":null,\"data_nascimento\":null,\"sexo\":null,\"telefone\":\"900000000\",\"email\":\"jelson@email.com\",\"morada\":\"Viana - Luanda\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-07 14:53:54\",\"updated_at\":\"2026-09-03 11:08:53\"}', '127.0.0.1', 'Symfony', '2026-09-03 10:08:53', '2026-09-03 10:08:53'),
(9, NULL, 'editar', 'instituicoes', 'App\\Models\\Instituicao', 1, 'Instituicao atualizado.', '{\"id\":1,\"nome\":\"Administra\\u00e7\\u00e3o Municipal de Viana\",\"sigla\":\"AMV\",\"nif\":null,\"telefone\":\"000000000\",\"email\":\"admin@snrp.gov.ao\",\"endereco\":null,\"logo\":null,\"ativo\":1,\"created_at\":\"2026-08-07 09:42:08\",\"updated_at\":\"2026-08-07 09:42:08\"}', '{\"id\":1,\"nome\":\"Administra\\u00e7\\u00e3o Municipal de Viana - TESTE AUDITORIA\",\"sigla\":\"AMV\",\"nif\":null,\"telefone\":\"000000000\",\"email\":\"admin@snrp.gov.ao\",\"endereco\":null,\"logo\":null,\"ativo\":1,\"created_at\":\"2026-08-07 09:42:08\",\"updated_at\":\"2026-09-03 12:42:08\"}', '127.0.0.1', 'Symfony', '2026-09-03 11:42:08', '2026-09-03 11:42:08'),
(10, NULL, 'editar', 'instituicoes', 'App\\Models\\Instituicao', 1, 'Instituicao atualizado.', '{\"id\":1,\"nome\":\"Administra\\u00e7\\u00e3o Municipal de Viana - TESTE AUDITORIA\",\"sigla\":\"AMV\",\"nif\":null,\"telefone\":\"000000000\",\"email\":\"admin@snrp.gov.ao\",\"endereco\":null,\"logo\":null,\"ativo\":1,\"created_at\":\"2026-08-07 09:42:08\",\"updated_at\":\"2026-09-03 12:42:08\"}', '{\"id\":1,\"nome\":\"Administra\\u00e7\\u00e3o Municipal de Viana\",\"sigla\":\"AMV\",\"nif\":null,\"telefone\":\"000000000\",\"email\":\"admin@snrp.gov.ao\",\"endereco\":null,\"logo\":null,\"ativo\":1,\"created_at\":\"2026-08-07 09:42:08\",\"updated_at\":\"2026-09-03 12:45:08\"}', '127.0.0.1', 'Symfony', '2026-09-03 11:45:08', '2026-09-03 11:45:08'),
(11, NULL, 'editar', 'patrimonios', 'App\\Models\\Patrimonio', 1, 'Patrimonio atualizado.', '{\"id\":1,\"codigo\":\"SNRP-CAS-000001\",\"tipo_patrimonio_id\":1,\"pessoa_id\":4,\"instituicao_id\":1,\"nome\":\"Resid\\u00eancia Principal\",\"descricao\":\"Patrim\\u00f3nio registado no Sistema Nacional de Registo Patrimonial.\",\"localizacao\":\"Viana, Luanda\",\"latitude\":\"-8.8912000\",\"longitude\":\"13.3124000\",\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-08-07 15:00:32\",\"updated_at\":\"2026-08-20 16:55:13\"}', '{\"id\":1,\"codigo\":\"SNRP-CAS-000001\",\"tipo_patrimonio_id\":1,\"pessoa_id\":4,\"instituicao_id\":1,\"nome\":\"Resid\\u00eancia Principal - TESTE AUDITORIA\",\"descricao\":\"Patrim\\u00f3nio registado no Sistema Nacional de Registo Patrimonial.\",\"localizacao\":\"Viana, Luanda\",\"latitude\":\"-8.8912000\",\"longitude\":\"13.3124000\",\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-08-07 15:00:32\",\"updated_at\":\"2026-09-03 13:41:28\"}', '127.0.0.1', 'Symfony', '2026-09-03 12:41:29', '2026-09-03 12:41:29'),
(12, NULL, 'editar', 'patrimonios', 'App\\Models\\Patrimonio', 1, 'Patrimonio atualizado.', '{\"id\":1,\"codigo\":\"SNRP-CAS-000001\",\"tipo_patrimonio_id\":1,\"pessoa_id\":4,\"instituicao_id\":1,\"nome\":\"Resid\\u00eancia Principal - TESTE AUDITORIA\",\"descricao\":\"Patrim\\u00f3nio registado no Sistema Nacional de Registo Patrimonial.\",\"localizacao\":\"Viana, Luanda\",\"latitude\":\"-8.8912000\",\"longitude\":\"13.3124000\",\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-08-07 15:00:32\",\"updated_at\":\"2026-09-03 13:41:28\"}', '{\"id\":1,\"codigo\":\"SNRP-CAS-000001\",\"tipo_patrimonio_id\":1,\"pessoa_id\":4,\"instituicao_id\":1,\"nome\":\"Resid\\u00eancia Principal\",\"descricao\":\"Patrim\\u00f3nio registado no Sistema Nacional de Registo Patrimonial.\",\"localizacao\":\"Viana, Luanda\",\"latitude\":\"-8.8912000\",\"longitude\":\"13.3124000\",\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-08-07 15:00:32\",\"updated_at\":\"2026-09-03 13:46:12\"}', '127.0.0.1', 'Symfony', '2026-09-03 12:46:12', '2026-09-03 12:46:12'),
(13, NULL, 'editar', 'tipos_patrimonio', 'App\\Models\\TipoPatrimonio', 1, 'TipoPatrimonio atualizado.', '{\"id\":1,\"nome\":\"Casa\",\"descricao\":\"Resid\\u00eancias e im\\u00f3veis habitacionais\",\"ativo\":1,\"created_at\":\"2026-08-07 11:36:31\",\"updated_at\":\"2026-08-07 11:50:53\"}', '{\"id\":1,\"nome\":\"Casa - TESTE AUDITORIA\",\"descricao\":\"Resid\\u00eancias e im\\u00f3veis habitacionais\",\"ativo\":1,\"created_at\":\"2026-08-07 11:36:31\",\"updated_at\":\"2026-09-03 13:57:13\"}', '127.0.0.1', 'Symfony', '2026-09-03 12:57:14', '2026-09-03 12:57:14'),
(14, NULL, 'editar', 'tipos_patrimonio', 'App\\Models\\TipoPatrimonio', 1, 'TipoPatrimonio atualizado.', '{\"id\":1,\"nome\":\"Casa - TESTE AUDITORIA\",\"descricao\":\"Resid\\u00eancias e im\\u00f3veis habitacionais\",\"ativo\":1,\"created_at\":\"2026-08-07 11:36:31\",\"updated_at\":\"2026-09-03 13:57:13\"}', '{\"id\":1,\"nome\":\"Casa\",\"descricao\":\"Resid\\u00eancias e im\\u00f3veis habitacionais\",\"ativo\":1,\"created_at\":\"2026-08-07 11:36:31\",\"updated_at\":\"2026-09-03 13:58:20\"}', '127.0.0.1', 'Symfony', '2026-09-03 12:58:20', '2026-09-03 12:58:20'),
(15, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-03 13:10:01', '2026-09-03 13:10:01'),
(16, NULL, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 16:05:39\",\"updated_at\":\"2026-08-07 09:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes - TESTE AUDITORIA\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 16:05:39\",\"updated_at\":\"2026-09-04 08:43:16\"}', '127.0.0.1', 'Symfony', '2026-09-04 07:44:18', '2026-09-04 07:44:18'),
(17, NULL, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes - TESTE AUDITORIA\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 16:05:39\",\"updated_at\":\"2026-09-04 08:43:16\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 16:05:39\",\"updated_at\":\"2026-09-04 09:30:27\"}', '127.0.0.1', 'Symfony', '2026-09-04 08:30:30', '2026-09-04 08:30:30'),
(18, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-04 13:43:48', '2026-09-04 13:43:48'),
(19, 1, 'criar', 'transferencias', 'App\\Models\\TransferenciaPatrimonial', 2, 'TransferenciaPatrimonial criado.', NULL, '{\"patrimonio_id\":1,\"proprietario_anterior_id\":4,\"novo_proprietario_id\":\"5\",\"data_transferencia\":\"2026-09-04 00:00:00\",\"observacao\":\"Patrim\\u00f3nio de Heran\\u00e7a\",\"updated_at\":\"2026-09-04 14:45:48\",\"created_at\":\"2026-09-04 14:45:48\",\"id\":2}', '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-04 13:45:48', '2026-09-04 13:45:48'),
(20, 1, 'editar', 'patrimonios', 'App\\Models\\Patrimonio', 1, 'Patrimonio atualizado.', '{\"id\":1,\"codigo\":\"SNRP-CAS-000001\",\"tipo_patrimonio_id\":1,\"pessoa_id\":4,\"instituicao_id\":1,\"nome\":\"Resid\\u00eancia Principal\",\"descricao\":\"Patrim\\u00f3nio registado no Sistema Nacional de Registo Patrimonial.\",\"localizacao\":\"Viana, Luanda\",\"latitude\":\"-8.8912000\",\"longitude\":\"13.3124000\",\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-08-07 15:00:32\",\"updated_at\":\"2026-09-03 13:46:12\"}', '{\"id\":1,\"codigo\":\"SNRP-CAS-000001\",\"tipo_patrimonio_id\":1,\"pessoa_id\":\"5\",\"instituicao_id\":1,\"nome\":\"Resid\\u00eancia Principal\",\"descricao\":\"Patrim\\u00f3nio registado no Sistema Nacional de Registo Patrimonial.\",\"localizacao\":\"Viana, Luanda\",\"latitude\":\"-8.8912000\",\"longitude\":\"13.3124000\",\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-08-07 15:00:32\",\"updated_at\":\"2026-09-04 14:45:49\"}', '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-04 13:45:49', '2026-09-04 13:45:49'),
(21, 1, 'transferir', 'transferencias', 'App\\Models\\TransferenciaPatrimonial', 2, 'Património SNRP-CAS-000001 transferido de Daniel para Bernardo Peres Bartolomeu.', '{\"patrimonio_id\":1,\"proprietario_anterior_id\":4}', '{\"patrimonio_id\":1,\"novo_proprietario_id\":5,\"data_transferencia\":\"2026-09-04\",\"observacao\":\"Patrim\\u00f3nio de Heran\\u00e7a\"}', '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-04 13:45:49', '2026-09-04 13:45:49'),
(22, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-05 09:21:04', '2026-09-05 09:21:04'),
(23, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '192.168.100.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-08 10:27:26', '2026-09-08 10:27:26'),
(24, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-15 11:02:25', '2026-09-15 11:02:25'),
(25, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-15 14:07:50', '2026-09-15 14:07:50'),
(26, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '154.66.107.106', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-17 08:14:25', '2026-09-17 08:14:25'),
(27, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 20:35:39\",\"updated_at\":\"2026-08-07 14:18:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 20:35:39\",\"updated_at\":\"2026-08-07 14:18:03\"}', '154.66.107.106', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-17 08:14:31', '2026-09-17 08:14:31'),
(28, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '154.66.107.106', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-17 08:14:31', '2026-09-17 08:14:31'),
(29, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '154.66.107.106', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-17 08:14:44', '2026-09-17 08:14:44'),
(30, 1, 'eliminar', 'utilizadores', 'App\\Models\\User', 2, 'User eliminado.', '{\"id\":2,\"role_id\":1,\"instituicao_id\":4,\"name\":\"Daniel Dono do Sistema\",\"email\":\"minhamoeda@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-28 18:19:44\",\"updated_at\":\"2026-08-28 18:19:44\"}', NULL, '154.66.107.106', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-17 08:16:24', '2026-09-17 08:16:24'),
(31, 1, 'criar', 'utilizadores', 'App\\Models\\User', 4, 'User criado.', NULL, '{\"name\":\"Daniel Dono do Sistema\",\"email\":\"minhamoeda109@gmail.com\",\"role_id\":\"1\",\"instituicao_id\":\"1\",\"ativo\":true,\"updated_at\":\"2026-09-17 13:47:51\",\"created_at\":\"2026-09-17 13:47:51\",\"id\":4}', '154.66.107.106', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2026-09-17 08:17:51', '2026-09-17 08:17:51'),
(32, 4, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '154.66.107.106', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Mobile Safari/537.36', '2026-09-17 08:18:58', '2026-09-17 08:18:58'),
(33, 4, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '102.218.85.110', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Mobile Safari/537.36', '2026-09-17 18:24:44', '2026-09-17 18:24:44'),
(34, 4, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '102.214.36.190', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-18 17:06:04', '2026-09-18 17:06:04'),
(35, 4, 'eliminar', 'instituicoes', 'App\\Models\\Instituicao', 3, 'Instituicao eliminado.', '{\"id\":3,\"nome\":\"TESTE CREATE\",\"sigla\":\"TC\",\"nif\":\"888888888\",\"telefone\":\"911111111\",\"email\":\"create@snrp.local\",\"endereco\":\"Luanda\",\"logo\":null,\"ativo\":1,\"created_at\":\"2026-08-22 20:05:03\",\"updated_at\":\"2026-08-22 20:05:03\"}', NULL, '102.214.36.190', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-18 17:18:11', '2026-09-18 17:18:11'),
(36, 4, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '102.214.36.163', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-19 04:01:24', '2026-09-19 04:01:24'),
(37, 4, 'criar', 'pessoa', 'App\\Models\\Pessoa', 9, 'Pessoa criado.', NULL, '{\"nome_completo\":\"manuela salopessa\",\"bi\":\"008421522la045\",\"nif\":\"008421522la045\",\"data_nascimento\":\"2001-03-05\",\"sexo\":\"Feminino\",\"telefone\":\"926368035\",\"email\":\"danisuenga@gmail.com\",\"morada\":\"Luanda\\r\\nLuanda\\r\\nCabinda\",\"ativo\":true,\"codigo_cidadao\":\"SNRP-PES-000008\",\"updated_at\":\"2026-09-19 10:12:53\",\"created_at\":\"2026-09-19 10:12:53\",\"id\":9}', '102.214.36.163', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-19 04:42:53', '2026-09-19 04:42:53'),
(38, 4, 'criar', 'patrimonios', 'App\\Models\\Patrimonio', 4, 'Patrimonio criado.', NULL, '{\"tipo_patrimonio_id\":\"2\",\"pessoa_id\":\"9\",\"instituicao_id\":\"1\",\"nome\":\"terreno no kikuxi 1\",\"descricao\":\"esta bem localizado\",\"localizacao\":\"esta localizado em luanda em viana\",\"latitude\":\"50\",\"longitude\":\"7\",\"estado\":\"Ativo\",\"codigo\":\"SNRP-TER-000002\",\"updated_at\":\"2026-09-19 10:15:47\",\"created_at\":\"2026-09-19 10:15:47\",\"id\":4}', '102.214.36.163', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-19 04:45:47', '2026-09-19 04:45:47'),
(39, 4, 'criar', 'transferencias', 'App\\Models\\TransferenciaPatrimonial', 4, 'TransferenciaPatrimonial criado.', NULL, '{\"patrimonio_id\":4,\"proprietario_anterior_id\":9,\"novo_proprietario_id\":\"7\",\"data_transferencia\":\"2026-09-19 00:00:00\",\"observacao\":\"venda por 11 milh\\u00f5es\",\"updated_at\":\"2026-09-19 10:16:45\",\"created_at\":\"2026-09-19 10:16:45\",\"id\":4}', '102.214.36.163', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-19 04:46:45', '2026-09-19 04:46:45'),
(40, 4, 'editar', 'patrimonios', 'App\\Models\\Patrimonio', 4, 'Patrimonio atualizado.', '{\"id\":4,\"codigo\":\"SNRP-TER-000002\",\"tipo_patrimonio_id\":2,\"pessoa_id\":9,\"instituicao_id\":1,\"nome\":\"terreno no kikuxi 1\",\"descricao\":\"esta bem localizado\",\"localizacao\":\"esta localizado em luanda em viana\",\"latitude\":\"50.0000000\",\"longitude\":\"7.0000000\",\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-09-19 10:15:47\",\"updated_at\":\"2026-09-19 10:15:47\"}', '{\"id\":4,\"codigo\":\"SNRP-TER-000002\",\"tipo_patrimonio_id\":2,\"pessoa_id\":\"7\",\"instituicao_id\":1,\"nome\":\"terreno no kikuxi 1\",\"descricao\":\"esta bem localizado\",\"localizacao\":\"esta localizado em luanda em viana\",\"latitude\":\"50.0000000\",\"longitude\":\"7.0000000\",\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-09-19 10:15:47\",\"updated_at\":\"2026-09-19 10:16:45\"}', '102.214.36.163', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-19 04:46:45', '2026-09-19 04:46:45'),
(41, 4, 'transferir', 'transferencias', 'App\\Models\\TransferenciaPatrimonial', 4, 'Património SNRP-TER-000002 transferido de manuela salopessa para Daniel Béua.', '{\"patrimonio_id\":4,\"proprietario_anterior_id\":9}', '{\"patrimonio_id\":4,\"novo_proprietario_id\":7,\"data_transferencia\":\"2026-09-19\",\"observacao\":\"venda por 11 milh\\u00f5es\"}', '102.214.36.163', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0', '2026-09-19 04:46:45', '2026-09-19 04:46:45'),
(42, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '154.66.107.106', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', '2026-09-21 04:24:19', '2026-09-21 04:24:19'),
(43, 4, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '102.130.194.70', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-21 08:03:09', '2026-09-21 08:03:09'),
(44, 4, 'editar', 'pessoa', 'App\\Models\\Pessoa', 9, 'Pessoa atualizado.', '{\"id\":9,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000008\",\"nome_completo\":\"manuela salopessa\",\"bi\":\"008421522la045\",\"nif\":\"008421522la045\",\"data_nascimento\":\"2001-03-05\",\"sexo\":\"Feminino\",\"telefone\":\"926368035\",\"email\":\"danisuenga@gmail.com\",\"morada\":\"Luanda\\r\\nLuanda\\r\\nCabinda\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-09-19 10:12:53\",\"updated_at\":\"2026-09-19 10:12:53\"}', '{\"id\":9,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000008\",\"nome_completo\":\"manuela salopessa\",\"bi\":\"008421522la045\",\"nif\":\"008421522la045\",\"data_nascimento\":\"2001-03-05\",\"sexo\":null,\"telefone\":\"926368035\",\"email\":\"danisuenga@gmail.com\",\"morada\":\"Luanda\\r\\nLuanda\\r\\nCabinda\",\"fotografia\":null,\"ativo\":true,\"created_at\":\"2026-09-19 10:12:53\",\"updated_at\":\"2026-09-21 13:34:18\"}', '102.130.194.70', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-21 08:04:18', '2026-09-21 08:04:18'),
(45, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '192.168.100.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-25 16:58:34', '2026-09-25 16:58:34'),
(46, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '192.168.100.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-25 20:10:59', '2026-09-25 20:10:59'),
(47, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-28 16:29:15', '2026-09-28 16:29:15'),
(48, 1, 'criar', 'patrimonios', 'App\\Models\\Patrimonio', 5, 'Patrimonio criado.', NULL, '{\"tipo_patrimonio_id\":\"3\",\"pessoa_id\":\"3\",\"instituicao_id\":\"2\",\"nome\":\"Viatura de marca HYUNDAI\",\"descricao\":\"Patrim\\u00f3nio de teste\",\"localizacao\":\"Luanda, Viana, Regedoria\",\"latitude\":null,\"longitude\":null,\"estado\":\"Ativo\",\"codigo\":\"SNRP-VIA-000001\",\"updated_at\":\"2026-09-28 13:35:31\",\"created_at\":\"2026-09-28 13:35:31\",\"id\":5}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-28 16:35:31', '2026-09-28 16:35:31'),
(49, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-29 01:27:01', '2026-09-29 01:27:01'),
(50, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-30 15:56:28', '2026-09-30 15:56:28'),
(51, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-30 15:56:34', '2026-09-30 15:56:34'),
(52, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-30 17:58:37', '2026-09-30 17:58:37'),
(53, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-30 18:05:06', '2026-09-30 18:05:06'),
(54, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 14:54:52', '2026-10-01 14:54:52'),
(55, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 14:55:00', '2026-10-01 14:55:00'),
(56, 1, 'editar', 'pessoa', 'App\\Models\\Pessoa', 1, 'Pessoa atualizado.', '{\"id\":1,\"user_id\":1,\"codigo_cidadao\":\"SNRP-PES-000001\",\"nome_completo\":\"Jelson Fernandes\",\"bi\":null,\"nif\":null,\"data_nascimento\":null,\"sexo\":null,\"telefone\":\"900000000\",\"email\":\"jelson@email.com\",\"morada\":\"Viana - Luanda\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-07 10:53:54\",\"updated_at\":\"2026-10-01 11:39:31\"}', '{\"id\":1,\"user_id\":\"1\",\"codigo_cidadao\":\"SNRP-PES-000001\",\"nome_completo\":\"Jelson Fernandes\",\"bi\":\"00322103KN037\",\"nif\":\"00322103KN037\",\"data_nascimento\":\"1986-06-05\",\"sexo\":\"Masculino\",\"telefone\":\"900000000\",\"email\":\"jelson@email.com\",\"morada\":\"Viana - Luanda\",\"fotografia\":null,\"ativo\":true,\"created_at\":\"2026-08-07 10:53:54\",\"updated_at\":\"2026-10-01 14:10:34\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:10:34', '2026-10-01 17:10:34'),
(57, 1, 'editar', 'pessoa', 'App\\Models\\Pessoa', 2, 'Pessoa atualizado.', '{\"id\":2,\"user_id\":3,\"codigo_cidadao\":\"SNRP-PES-000002\",\"nome_completo\":\"Jorgina Dias Segunda Fernandes\",\"bi\":null,\"nif\":\"003221343KN037\",\"data_nascimento\":\"1986-05-06\",\"sexo\":null,\"telefone\":\"953083325\",\"email\":\"jelsonfernandestj@gmail.com\",\"morada\":\"Regedoria Viana\\r\\nBelo horizonte Viana\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-14 10:54:10\",\"updated_at\":\"2026-10-01 11:39:57\"}', '{\"id\":2,\"user_id\":\"3\",\"codigo_cidadao\":\"SNRP-PES-000002\",\"nome_completo\":\"Jorgina Dias Segunda Fernandes\",\"bi\":\"0032456LA046\",\"nif\":\"003221343KN037\",\"data_nascimento\":\"1986-05-06\",\"sexo\":\"Feminino\",\"telefone\":\"953083325\",\"email\":\"jelsonfernandestj@gmail.com\",\"morada\":\"Regedoria Viana\\r\\nBelo horizonte Viana\",\"fotografia\":null,\"ativo\":true,\"created_at\":\"2026-08-14 10:54:10\",\"updated_at\":\"2026-10-01 14:11:25\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:11:25', '2026-10-01 17:11:25'),
(58, 1, 'editar', 'pessoa', 'App\\Models\\Pessoa', 7, 'Pessoa atualizado.', '{\"id\":7,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000007\",\"nome_completo\":\"Daniel B\\u00e9ua\",\"bi\":null,\"nif\":null,\"data_nascimento\":null,\"sexo\":null,\"telefone\":\"938791914\",\"email\":\"danisuenga@gmail.com\",\"morada\":\"Luanda\\r\\nLuanda\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-09-03 05:44:27\",\"updated_at\":\"2026-09-03 05:44:27\"}', '{\"id\":7,\"user_id\":\"4\",\"codigo_cidadao\":\"SNRP-PES-000007\",\"nome_completo\":\"Daniel B\\u00e9ua\",\"bi\":\"00446CA0654\",\"nif\":\"00446CA0654\",\"data_nascimento\":\"1998-06-01\",\"sexo\":null,\"telefone\":\"938791914\",\"email\":\"danisuenga@gmail.com\",\"morada\":\"Luanda\\r\\nLuanda\",\"fotografia\":null,\"ativo\":true,\"created_at\":\"2026-09-03 05:44:27\",\"updated_at\":\"2026-10-01 14:13:46\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:13:46', '2026-10-01 17:13:46'),
(59, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:48:47', '2026-10-01 17:48:47'),
(60, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:48:47', '2026-10-01 17:48:47'),
(61, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:49:01', '2026-10-01 17:49:01'),
(62, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:50:46', '2026-10-01 17:50:46'),
(63, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:50:46', '2026-10-01 17:50:46'),
(64, 4, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:53:24', '2026-10-01 17:53:24'),
(65, 4, 'editar', 'patrimonios', 'App\\Models\\Patrimonio', 5, 'Patrimonio atualizado.', '{\"id\":5,\"codigo\":\"SNRP-VIA-000001\",\"tipo_patrimonio_id\":3,\"pessoa_id\":3,\"instituicao_id\":2,\"nome\":\"Viatura de marca HYUNDAI\",\"descricao\":\"Patrim\\u00f3nio de teste\",\"localizacao\":\"Luanda, Viana, Regedoria\",\"latitude\":null,\"longitude\":null,\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-09-28 13:35:31\",\"updated_at\":\"2026-09-28 13:35:31\"}', '{\"id\":5,\"codigo\":\"SNRP-VIA-000001\",\"tipo_patrimonio_id\":\"3\",\"pessoa_id\":3,\"instituicao_id\":\"2\",\"nome\":\"Viatura de marca HYUNDAI\",\"descricao\":\"Patrim\\u00f3nio de teste novo\",\"localizacao\":\"Luanda, Viana, Regedoria\",\"latitude\":null,\"longitude\":null,\"qr_code\":null,\"estado\":\"Ativo\",\"created_at\":\"2026-09-28 13:35:31\",\"updated_at\":\"2026-10-01 14:54:30\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-01 17:54:30', '2026-10-01 17:54:30'),
(66, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 15:41:58', '2026-10-05 15:41:58'),
(67, 1, 'criar', 'patrimonios', 'App\\Models\\Patrimonio', 6, 'Patrimonio criado.', NULL, '{\"tipo_patrimonio_id\":\"6\",\"pessoa_id\":\"1\",\"instituicao_id\":\"2\",\"nome\":\"Viatura de Marca i10\",\"descricao\":\"Teste apenas\",\"localizacao\":\"Regedoria Viana\",\"latitude\":\"59\",\"longitude\":\"86\",\"estado\":\"Ativo\",\"codigo\":\"SNRP-VEI-000001\",\"updated_at\":\"2026-10-05 12:51:45\",\"created_at\":\"2026-10-05 12:51:45\",\"id\":6}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 15:51:45', '2026-10-05 15:51:45'),
(68, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 16:29:22', '2026-10-05 16:29:22'),
(69, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 16:29:22', '2026-10-05 16:29:22'),
(70, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 16:29:44', '2026-10-05 16:29:44'),
(71, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 18:08:10', '2026-10-05 18:08:10'),
(72, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 18:08:10', '2026-10-05 18:08:10'),
(73, 4, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 18:09:21', '2026-10-05 18:09:21'),
(74, 4, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 18:54:42', '2026-10-05 18:54:42'),
(75, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 18:54:51', '2026-10-05 18:54:51'),
(76, 1, 'editar', 'utilizadores', 'App\\Models\\User', 3, 'User atualizado.', '{\"id\":3,\"role_id\":2,\"instituicao_id\":1,\"name\":\"Jorgina Fernandes\",\"email\":\"gidegi@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-28 09:52:30\",\"updated_at\":\"2026-08-28 09:52:30\"}', '{\"id\":3,\"role_id\":\"2\",\"instituicao_id\":\"1\",\"name\":\"Jorgina Fernandes\",\"email\":\"gidegi@gmail.com\",\"email_verified_at\":null,\"ativo\":true,\"ultimo_acesso\":null,\"created_at\":\"2026-08-28 09:52:30\",\"updated_at\":\"2026-10-05 15:56:35\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 18:56:35', '2026-10-05 18:56:35'),
(77, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 18:56:52', '2026-10-05 18:56:52'),
(78, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 18:56:52', '2026-10-05 18:56:52'),
(79, 3, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-05 18:57:01', '2026-10-05 18:57:01'),
(80, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-06 20:36:16', '2026-10-06 20:36:16'),
(81, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 15:15:49', '2026-10-07 15:15:49'),
(82, 1, 'criar', 'patrimonios', 'App\\Models\\Patrimonio', 7, 'Patrimonio criado.', NULL, '{\"tipo_patrimonio_id\":\"1\",\"pessoa_id\":\"2\",\"instituicao_id\":\"1\",\"nome\":\"Familia Dias\",\"descricao\":\"Terreno familia Dias\",\"localizacao\":\"Bairro 11 de Novembro\",\"latitude\":\"20\",\"longitude\":\"15\",\"estado\":\"Inativo\",\"codigo\":\"SNRP-CAS-000003\",\"updated_at\":\"2026-10-07 12:27:48\",\"created_at\":\"2026-10-07 12:27:48\",\"id\":7}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 15:27:48', '2026-10-07 15:27:48'),
(83, 1, 'criar', 'patrimonios', 'App\\Models\\Patrimonio', 8, 'Patrimonio criado.', NULL, '{\"tipo_patrimonio_id\":\"4\",\"pessoa_id\":\"2\",\"instituicao_id\":\"1\",\"nome\":\"Motorizada Ling Ken\",\"descricao\":\"Motorizada de w3 Rodas\",\"localizacao\":\"Icolo e Bengo-Km-30\",\"latitude\":null,\"longitude\":null,\"estado\":\"Inativo\",\"codigo\":\"SNRP-OUT-000001\",\"updated_at\":\"2026-10-07 12:30:17\",\"created_at\":\"2026-10-07 12:30:17\",\"id\":8}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 15:30:17', '2026-10-07 15:30:17'),
(84, 1, 'criar', 'transferencias', 'App\\Models\\TransferenciaPatrimonial', 5, 'TransferenciaPatrimonial criado.', NULL, '{\"patrimonio_id\":7,\"proprietario_anterior_id\":2,\"novo_proprietario_id\":\"1\",\"data_transferencia\":\"2026-10-07 00:00:00\",\"observacao\":\"Tranfer\\u00eancia de teste\",\"updated_at\":\"2026-10-07 13:27:25\",\"created_at\":\"2026-10-07 13:27:25\",\"id\":5}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 16:27:25', '2026-10-07 16:27:25'),
(85, 1, 'editar', 'patrimonios', 'App\\Models\\Patrimonio', 7, 'Patrimonio atualizado.', '{\"id\":7,\"codigo\":\"SNRP-CAS-000003\",\"tipo_patrimonio_id\":1,\"pessoa_id\":2,\"instituicao_id\":1,\"nome\":\"Familia Dias\",\"descricao\":\"Terreno familia Dias\",\"localizacao\":\"Bairro 11 de Novembro\",\"latitude\":\"20.0000000\",\"longitude\":\"15.0000000\",\"qr_code\":null,\"estado\":\"Inativo\",\"created_at\":\"2026-10-07 12:27:48\",\"updated_at\":\"2026-10-07 12:27:48\"}', '{\"id\":7,\"codigo\":\"SNRP-CAS-000003\",\"tipo_patrimonio_id\":1,\"pessoa_id\":\"1\",\"instituicao_id\":1,\"nome\":\"Familia Dias\",\"descricao\":\"Terreno familia Dias\",\"localizacao\":\"Bairro 11 de Novembro\",\"latitude\":\"20.0000000\",\"longitude\":\"15.0000000\",\"qr_code\":null,\"estado\":\"Inativo\",\"created_at\":\"2026-10-07 12:27:48\",\"updated_at\":\"2026-10-07 13:27:25\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 16:27:25', '2026-10-07 16:27:25'),
(86, 1, 'transferir', 'transferencias', 'App\\Models\\TransferenciaPatrimonial', 5, 'Património SNRP-CAS-000003 transferido de Jorgina Dias Segunda Fernandes para Jelson Fernandes.', '{\"patrimonio_id\":7,\"proprietario_anterior_id\":2}', '{\"patrimonio_id\":7,\"novo_proprietario_id\":1,\"data_transferencia\":\"2026-10-07\",\"observacao\":\"Tranfer\\u00eancia de teste\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 16:27:25', '2026-10-07 16:27:25'),
(87, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 16:28:10', '2026-10-07 16:28:10'),
(88, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 16:28:10', '2026-10-07 16:28:10'),
(89, 3, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 16:28:19', '2026-10-07 16:28:19'),
(90, 3, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 16:31:50', '2026-10-07 16:31:50'),
(91, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-07 16:31:57', '2026-10-07 16:31:57'),
(92, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-08 17:27:14', '2026-10-08 17:27:14'),
(93, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-10 15:44:20', '2026-10-10 15:44:20'),
(94, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-12 20:09:53', '2026-10-12 20:09:53'),
(95, 1, 'editar', 'pessoa', 'App\\Models\\Pessoa', 6, 'Pessoa atualizado.', '{\"id\":6,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000006\",\"nome_completo\":\"Ad\\u00e3o Manuel Jose\",\"bi\":\"00673221343KN049\",\"nif\":\"00673221343KN049\",\"data_nascimento\":\"2000-02-22\",\"sexo\":\"Masculino\",\"telefone\":\"934938287\",\"email\":\"andremorais@gmail.com\",\"morada\":\"Belo horizonte Viana\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-19 10:16:30\",\"updated_at\":\"2026-08-19 10:16:30\"}', '{\"id\":6,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000006\",\"nome_completo\":\"Ad\\u00e3o Manuel Jose\",\"bi\":\"00673221343KN049\",\"nif\":\"00673221343KN049\",\"data_nascimento\":\"2000-02-22\",\"sexo\":null,\"telefone\":\"934938287\",\"email\":\"andremorais@gmail.com\",\"morada\":\"Belo horizonte Viana\",\"fotografia\":null,\"ativo\":false,\"created_at\":\"2026-08-19 10:16:30\",\"updated_at\":\"2026-10-12 17:14:17\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-12 20:14:17', '2026-10-12 20:14:17'),
(96, 1, 'editar', 'pessoa', 'App\\Models\\Pessoa', 6, 'Pessoa atualizado.', '{\"id\":6,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000006\",\"nome_completo\":\"Ad\\u00e3o Manuel Jose\",\"bi\":\"00673221343KN049\",\"nif\":\"00673221343KN049\",\"data_nascimento\":\"2000-02-22\",\"sexo\":null,\"telefone\":\"934938287\",\"email\":\"andremorais@gmail.com\",\"morada\":\"Belo horizonte Viana\",\"fotografia\":null,\"ativo\":0,\"created_at\":\"2026-08-19 10:16:30\",\"updated_at\":\"2026-10-12 17:14:17\"}', '{\"id\":6,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000006\",\"nome_completo\":\"Ad\\u00e3o Manuel Jose\",\"bi\":\"00673221343KN049\",\"nif\":\"00673221343KN049\",\"data_nascimento\":\"2000-02-22\",\"sexo\":null,\"telefone\":\"934938287\",\"email\":\"andremorais@gmail.com\",\"morada\":\"Belo horizonte Viana\",\"fotografia\":null,\"ativo\":true,\"created_at\":\"2026-08-19 10:16:30\",\"updated_at\":\"2026-10-12 17:14:31\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-12 20:14:31', '2026-10-12 20:14:31'),
(97, 1, 'criar', 'utilizadores', 'App\\Models\\User', 5, 'User criado.', NULL, '{\"name\":\"Marcelina Saldanha\",\"email\":\"marcelina@gmail.com\",\"role_id\":\"4\",\"instituicao_id\":\"2\",\"ativo\":true,\"updated_at\":\"2026-10-12 17:16:29\",\"created_at\":\"2026-10-12 17:16:29\",\"id\":5}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-12 20:16:29', '2026-10-12 20:16:29'),
(98, 5, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 14:13:02', '2026-10-13 14:13:02'),
(99, 5, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 14:36:09', '2026-10-13 14:36:09');
INSERT INTO `auditorias` (`id`, `user_id`, `acao`, `modulo`, `auditable_type`, `auditable_id`, `descricao`, `dados_anteriores`, `dados_novos`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(100, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 14:36:59', '2026-10-13 14:36:59'),
(101, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 15:03:00', '2026-10-13 15:03:00'),
(102, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 15:03:04', '2026-10-13 15:03:04'),
(103, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 15:03:04', '2026-10-13 15:03:04'),
(104, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 15:05:28', '2026-10-13 15:05:28'),
(105, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 15:06:51', '2026-10-13 15:06:51'),
(106, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 15:06:51', '2026-10-13 15:06:51'),
(107, NULL, 'criar', 'utilizadores', 'App\\Models\\User', 6, 'User criado.', NULL, '{\"name\":\"Lidia Nguma Fernandes\",\"email\":\"fernandeslidia@gmail.com\",\"role_id\":4,\"ativo\":false,\"updated_at\":\"2026-10-13 16:11:43\",\"created_at\":\"2026-10-13 16:11:43\",\"id\":6}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 19:11:43', '2026-10-13 19:11:43'),
(108, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 19:12:05', '2026-10-13 19:12:05'),
(109, 1, 'editar', 'utilizadores', 'App\\Models\\User', 6, 'User atualizado.', '{\"id\":6,\"role_id\":4,\"instituicao_id\":null,\"name\":\"Lidia Nguma Fernandes\",\"email\":\"fernandeslidia@gmail.com\",\"email_verified_at\":null,\"ativo\":0,\"ultimo_acesso\":null,\"created_at\":\"2026-10-13 16:11:43\",\"updated_at\":\"2026-10-13 16:11:43\"}', '{\"id\":6,\"role_id\":4,\"instituicao_id\":null,\"name\":\"Lidia Nguma Fernandes\",\"email\":\"fernandeslidia@gmail.com\",\"email_verified_at\":null,\"ativo\":true,\"ultimo_acesso\":null,\"created_at\":\"2026-10-13 16:11:43\",\"updated_at\":\"2026-10-13 16:12:30\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 19:12:30', '2026-10-13 19:12:30'),
(110, 1, 'editar', 'utilizadores', 'App\\Models\\User', 6, 'User atualizado.', '{\"id\":6,\"role_id\":4,\"instituicao_id\":null,\"name\":\"Lidia Nguma Fernandes\",\"email\":\"fernandeslidia@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-10-13 16:11:43\",\"updated_at\":\"2026-10-13 16:12:30\"}', '{\"id\":6,\"role_id\":\"4\",\"instituicao_id\":\"2\",\"name\":\"Lidia Nguma Fernandes\",\"email\":\"fernandeslidia@gmail.com\",\"email_verified_at\":null,\"ativo\":true,\"ultimo_acesso\":null,\"created_at\":\"2026-10-13 16:11:43\",\"updated_at\":\"2026-10-13 16:15:09\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 19:15:09', '2026-10-13 19:15:09'),
(111, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 19:16:41', '2026-10-13 19:16:41'),
(112, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-10-13 19:16:41', '2026-10-13 19:16:41'),
(113, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-14 18:43:16', '2026-10-14 18:43:16'),
(114, NULL, 'criar', 'utilizadores', 'App\\Models\\User', 7, 'User criado.', NULL, '{\"name\":\"Jeremias Filipe\",\"email\":\"jeremiasjosefilipe2025@gmail.com\",\"role_id\":4,\"ativo\":false,\"updated_at\":\"2026-10-19 12:40:17\",\"created_at\":\"2026-10-19 12:40:17\",\"id\":7}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 15:40:17', '2026-10-19 15:40:17'),
(115, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 15:40:40', '2026-10-19 15:40:40'),
(116, 1, 'criar', 'pessoa', 'App\\Models\\Pessoa', 10, 'Pessoa criado.', NULL, '{\"user_id\":7,\"nome_completo\":\"Jeremias Filipe\",\"email\":\"jeremiasjosefilipe2025@gmail.com\",\"codigo_cidadao\":\"SNRP-PES-000009\",\"ativo\":true,\"updated_at\":\"2026-10-19 12:41:04\",\"created_at\":\"2026-10-19 12:41:04\",\"id\":10}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 15:41:04', '2026-10-19 15:41:04'),
(117, 1, 'editar', 'utilizadores', 'App\\Models\\User', 7, 'User atualizado.', '{\"id\":7,\"role_id\":4,\"instituicao_id\":null,\"name\":\"Jeremias Filipe\",\"email\":\"jeremiasjosefilipe2025@gmail.com\",\"email_verified_at\":null,\"ativo\":0,\"ultimo_acesso\":null,\"created_at\":\"2026-10-19 12:40:17\",\"updated_at\":\"2026-10-19 12:40:17\"}', '{\"id\":7,\"role_id\":4,\"instituicao_id\":null,\"name\":\"Jeremias Filipe\",\"email\":\"jeremiasjosefilipe2025@gmail.com\",\"email_verified_at\":null,\"ativo\":true,\"ultimo_acesso\":null,\"created_at\":\"2026-10-19 12:40:17\",\"updated_at\":\"2026-10-19 12:41:04\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-19 15:41:04', '2026-10-19 15:41:04'),
(118, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-21 09:19:27', '2026-10-21 09:19:27'),
(119, 1, 'editar', 'pessoa', 'App\\Models\\Pessoa', 10, 'Pessoa atualizado.', '{\"id\":10,\"user_id\":7,\"codigo_cidadao\":\"SNRP-PES-000009\",\"nome_completo\":\"Jeremias Filipe\",\"bi\":null,\"nif\":null,\"data_nascimento\":null,\"sexo\":null,\"telefone\":null,\"email\":\"jeremiasjosefilipe2025@gmail.com\",\"morada\":null,\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-10-19 12:41:04\",\"updated_at\":\"2026-10-19 12:41:04\"}', '{\"id\":10,\"user_id\":\"7\",\"codigo_cidadao\":\"SNRP-PES-000009\",\"nome_completo\":\"Jeremias Filipe\",\"bi\":\"8886754LA045\",\"nif\":\"8886754LA045\",\"data_nascimento\":null,\"sexo\":\"Masculino\",\"telefone\":\"956789065\",\"email\":\"jeremiasjosefilipe2025@gmail.com\",\"morada\":\"Teste pessoa\",\"fotografia\":null,\"ativo\":true,\"created_at\":\"2026-10-19 12:41:04\",\"updated_at\":\"2026-10-21 06:22:12\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-21 09:22:12', '2026-10-21 09:22:12'),
(120, 1, 'editar', 'utilizadores', 'App\\Models\\User', 1, 'User atualizado.', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '{\"id\":1,\"role_id\":1,\"instituicao_id\":1,\"name\":\"Jelson Fernandes\",\"email\":\"jelsonfernandestj@gmail.com\",\"email_verified_at\":null,\"ativo\":1,\"ultimo_acesso\":null,\"created_at\":\"2026-08-04 12:05:39\",\"updated_at\":\"2026-08-07 05:48:03\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-21 09:23:09', '2026-10-21 09:23:09'),
(121, 1, 'logout', 'autenticacao', NULL, NULL, 'Utilizador terminou a sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-21 09:23:09', '2026-10-21 09:23:09'),
(122, NULL, 'criar', 'utilizadores', 'App\\Models\\User', 8, 'User criado.', NULL, '{\"name\":\"Sinistro Nguma Fernandes\",\"email\":\"sinifernandes@gmail.com\",\"role_id\":4,\"ativo\":false,\"updated_at\":\"2026-10-21 06:24:44\",\"created_at\":\"2026-10-21 06:24:44\",\"id\":8}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-21 09:24:44', '2026-10-21 09:24:44'),
(123, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-21 09:25:04', '2026-10-21 09:25:04'),
(124, 1, 'criar', 'pessoa', 'App\\Models\\Pessoa', 11, 'Pessoa criado.', NULL, '{\"user_id\":8,\"nome_completo\":\"Sinistro Nguma Fernandes\",\"email\":\"sinifernandes@gmail.com\",\"codigo_cidadao\":\"SNRP-PES-000010\",\"ativo\":true,\"updated_at\":\"2026-10-21 06:25:54\",\"created_at\":\"2026-10-21 06:25:54\",\"id\":11}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-21 09:25:54', '2026-10-21 09:25:54'),
(125, 1, 'editar', 'utilizadores', 'App\\Models\\User', 8, 'User atualizado.', '{\"id\":8,\"role_id\":4,\"instituicao_id\":null,\"name\":\"Sinistro Nguma Fernandes\",\"email\":\"sinifernandes@gmail.com\",\"email_verified_at\":null,\"ativo\":0,\"ultimo_acesso\":null,\"created_at\":\"2026-10-21 06:24:44\",\"updated_at\":\"2026-10-21 06:24:44\"}', '{\"id\":8,\"role_id\":4,\"instituicao_id\":null,\"name\":\"Sinistro Nguma Fernandes\",\"email\":\"sinifernandes@gmail.com\",\"email_verified_at\":null,\"ativo\":true,\"ultimo_acesso\":null,\"created_at\":\"2026-10-21 06:24:44\",\"updated_at\":\"2026-10-21 06:25:54\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-21 09:25:54', '2026-10-21 09:25:54'),
(126, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-26 17:07:36', '2026-10-26 17:07:36'),
(127, 1, 'editar', 'pessoa', 'App\\Models\\Pessoa', 6, 'Pessoa atualizado.', '{\"id\":6,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000006\",\"nome_completo\":\"Ad\\u00e3o Manuel Jose\",\"bi\":\"00673221343KN049\",\"nif\":\"00673221343KN049\",\"data_nascimento\":\"2000-02-22\",\"sexo\":null,\"telefone\":\"934938287\",\"email\":\"andremorais@gmail.com\",\"morada\":\"Belo horizonte Viana\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-19 10:16:30\",\"updated_at\":\"2026-10-12 17:14:31\"}', '{\"id\":6,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000006\",\"nome_completo\":\"Ad\\u00e3o Manuel Jose\",\"bi\":\"00673221343KN049\",\"nif\":\"00673221343KN049\",\"data_nascimento\":\"2000-02-22\",\"sexo\":null,\"telefone\":\"934938287\",\"email\":\"andremorais@gmail.com\",\"morada\":\"Belo horizonte Viana\",\"fotografia\":\"pessoas\\/EMrAGaiNldwqrESsWnSjrzSNicxE2fENrW6mnV1v.png\",\"ativo\":true,\"created_at\":\"2026-08-19 10:16:30\",\"updated_at\":\"2026-10-26 14:42:54\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-26 17:42:54', '2026-10-26 17:42:54'),
(128, 1, 'editar', 'pessoa', 'App\\Models\\Pessoa', 4, 'Pessoa atualizado.', '{\"id\":4,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000004\",\"nome_completo\":\"Daniel\",\"bi\":\"003221343KN039\",\"nif\":\"003221343KN090\",\"data_nascimento\":\"2000-12-11\",\"sexo\":\"Masculino\",\"telefone\":\"953083325\",\"email\":\"danielmm@gmail.com\",\"morada\":\"Regedoria Viana\\r\\nBelo horizonte Viana\",\"fotografia\":null,\"ativo\":1,\"created_at\":\"2026-08-14 12:40:33\",\"updated_at\":\"2026-10-19 14:13:08\"}', '{\"id\":4,\"user_id\":null,\"codigo_cidadao\":\"SNRP-PES-000004\",\"nome_completo\":\"Daniel\",\"bi\":\"003221343KN039\",\"nif\":\"003221343KN090\",\"data_nascimento\":\"2000-12-11\",\"sexo\":null,\"telefone\":\"953083325\",\"email\":\"danielmm@gmail.com\",\"morada\":\"Regedoria Viana\\r\\nBelo horizonte Viana\",\"fotografia\":\"pessoas\\/UarWRwOMKF8yYA5szdsijvwZrE61EdWB8haq4rgO.png\",\"ativo\":true,\"created_at\":\"2026-08-14 12:40:33\",\"updated_at\":\"2026-10-26 14:58:00\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', '2026-10-26 17:58:00', '2026-10-26 17:58:00'),
(129, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0', '2026-10-29 17:44:58', '2026-10-29 17:44:58'),
(130, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-14 00:34:28', '2026-11-14 00:34:28'),
(131, 1, 'login', 'autenticacao', NULL, NULL, 'Utilizador iniciou sessão no SNRP.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-14 02:49:56', '2026-11-14 02:49:56');

-- --------------------------------------------------------

--
-- Estrutura para tabela `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('snrp-cache-jeremiasjosefilipe2025@gmail.com|127.0.0.1', 'i:1;', 1792413692),
('snrp-cache-jeremiasjosefilipe2025@gmail.com|127.0.0.1:timer', 'i:1792413692;', 1792413692);

-- --------------------------------------------------------

--
-- Estrutura para tabela `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `fotografia_patrimonios`
--

CREATE TABLE `fotografia_patrimonios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patrimonio_id` bigint(20) UNSIGNED NOT NULL,
  `caminho` varchar(255) NOT NULL,
  `nome_original` varchar(255) DEFAULT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `principal` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `fotografia_patrimonios`
--

INSERT INTO `fotografia_patrimonios` (`id`, `patrimonio_id`, `caminho`, `nome_original`, `descricao`, `principal`, `created_at`, `updated_at`) VALUES
(4, 1, 'patrimonios/1/QEIYlJ6jPCGrR30CHHmWBu6cuGQ7XYk2diqOfeYA.png', 'ChatGPT Image Jul 4, 2026, 02_39_01 PM.png', 'Foto 4', 0, '2026-08-21 13:23:39', '2026-08-24 17:07:25'),
(5, 1, 'patrimonios/1/BPAhKF25b7I9vZCmwTocPUi3dOqhlcs2vze1qwnG.png', 'ChatGPT Image Jul 8, 2026, 03_35_27 PM.png', 'Primeira faixa', 0, '2026-08-21 13:38:42', '2026-08-24 17:07:25'),
(6, 1, 'patrimonios/1/n53MTjLLp01YROjnKlf2EeCLUGpSJ5KwQNk6FDXO.png', 'ChatGPT Image Jul 8, 2026, 05_23_59 PM.png', 'Foto5', 1, '2026-08-21 15:23:01', '2026-08-24 17:07:25'),
(8, 1, 'patrimonios/1/I0UUOyTCWGINPbASTxCDuDA7UzOkGjLoouToVZdk.png', 'ChatGPT Image Jul 10, 2026, 05_43_03 PM.png', NULL, 0, '2026-08-21 15:38:25', '2026-08-24 17:07:25'),
(12, 3, 'patrimonios/3/w2UqvXEJKUIxwC0kEMtGn3Iz5JsrIcPV9Z72ENsx.png', 'file_00000000c3888246909c58118c649485.png', NULL, 0, '2026-10-07 15:21:51', '2026-10-07 15:21:51'),
(13, 7, 'patrimonios/7/4EfjEmDr23srg1idm3cfpKa7cUHw7CHTdf8TtenQ.jpg', 'Logo Infotokes.jpg', NULL, 0, '2026-10-10 17:57:47', '2026-10-10 18:01:10'),
(14, 7, 'patrimonios/7/NbDDJGkq6ihhQNfIytyMiWSP0wWwOTUc9iOhJv4y.png', 'Logo Fatima Total.png', NULL, 0, '2026-10-10 17:58:02', '2026-10-10 18:01:10'),
(15, 7, 'patrimonios/7/lE6BzmytuOMtWf977daZ9DchGBftZutmyt01SjnD.jpg', 'AhD8m5hCG32q08j99W5YbwSPELLhVkFMt0qqBF-a1iOwlSk39IsTEJ1dKWhtmd_VhXKXBBROIaornNwzzL6LWaxDS9ssaNWmejXGQrbYpSReo5nWeQSEzq-8GRmb-17PicXymk35Slelfs7oadlAyhMlpt3sF7eSOY3evJhgBayg4fxSX7qiyQLSSCx_35f7.jpg', NULL, 0, '2026-10-10 17:58:35', '2026-10-10 18:01:10'),
(16, 7, 'patrimonios/7/90nZWl7oIAaaxze3z4y8ySgCoB8QA7ox73MlAGVY.jpg', 'IFSystem_gráfico.jpg', NULL, 0, '2026-10-10 17:58:51', '2026-10-10 18:01:10'),
(17, 7, 'patrimonios/7/E9zx45fhR6KAVA7HEyROcW30ijmDEy7lUGaaZ6AE.jpg', 'IFSystem.jpg', NULL, 1, '2026-10-10 17:59:05', '2026-10-10 18:01:10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `instituicoes`
--

CREATE TABLE `instituicoes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(255) NOT NULL,
  `sigla` varchar(20) NOT NULL,
  `nif` varchar(30) DEFAULT NULL,
  `telefone` varchar(30) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `endereco` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `instituicoes`
--

INSERT INTO `instituicoes` (`id`, `nome`, `sigla`, `nif`, `telefone`, `email`, `endereco`, `logo`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 'Administração Municipal de Viana', 'AMV', NULL, '000000000', 'admin@snrp.gov.ao', NULL, NULL, 1, '2026-08-07 08:42:08', '2026-08-07 08:42:08'),
(2, 'TESTE SNRP', 'TESTE', '999999999', '900000000', 'teste@snrp.local', 'Luanda', NULL, 1, '2026-08-22 14:30:52', '2026-08-22 14:30:52'),
(4, 'Administração Municipal do Cazenga', 'CAZ-ADMIN', '003221343KN037', '953083325', 'gasadmin@gmail.com', 'Município de Viana', NULL, 1, '2026-08-22 14:52:04', '2026-08-22 14:52:04');

-- --------------------------------------------------------

--
-- Estrutura para tabela `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_08_05_112008_create_roles_table', 2),
(5, '2026_08_05_162855_add_role_id_to_users_table', 3),
(6, '2026_08_06_092039_create_pessoas_table', 4),
(7, '2026_08_06_104728_create_instituicaos_table', 5),
(8, '2026_08_06_153807_add_instituicao_id_to_users_table', 6),
(9, '2026_08_06_155120_add_instituicao_id_to_users_table', 7),
(10, '2026_08_07_104424_create_tipo_patrimonios_table', 8),
(11, '2026_08_07_125039_create_patrimonios_table', 9),
(12, '2026_08_14_103949_add_codigo_cidadao_to_pessoas_table', 10),
(13, '2026_08_20_071801_create_transferencia_patrimonials_table', 11),
(14, '2026_08_21_095200_create_fotografia_patrimonios_table', 12),
(15, '2026_08_28_143744_create_permissions_table', 13),
(16, '2026_08_28_143825_create_permission_role_table', 13),
(17, '2026_09_02_121742_create_auditorias_table', 14);

-- --------------------------------------------------------

--
-- Estrutura para tabela `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `patrimonios`
--

CREATE TABLE `patrimonios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `tipo_patrimonio_id` bigint(20) UNSIGNED NOT NULL,
  `pessoa_id` bigint(20) UNSIGNED NOT NULL,
  `instituicao_id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `localizacao` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `estado` enum('Ativo','Transferido','Inativo') NOT NULL DEFAULT 'Ativo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `patrimonios`
--

INSERT INTO `patrimonios` (`id`, `codigo`, `tipo_patrimonio_id`, `pessoa_id`, `instituicao_id`, `nome`, `descricao`, `localizacao`, `latitude`, `longitude`, `qr_code`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'SNRP-CAS-000001', 1, 4, 1, 'Residência Principal', 'Património registado no Sistema Nacional de Registo Patrimonial.', 'Viana, Luanda', -8.8912000, 13.3124000, NULL, 'Ativo', '2026-08-07 14:00:32', '2026-08-20 15:55:13'),
(2, 'SNRP-TER-000001', 2, 4, 1, 'Terreno Familia Zangão', 'Terreno da Familia Zangão', 'Bairro Paraiso Caguaco', NULL, NULL, NULL, 'Ativo', '2026-08-19 16:40:18', '2026-09-03 08:47:46'),
(3, 'SNRP-CAS-000002', 1, 7, 1, 'Residencia Tokes', 'Casa Familia Tokes', 'KM-30', NULL, NULL, NULL, 'Ativo', '2026-08-19 16:42:51', '2026-09-03 08:47:04'),
(4, 'SNRP-TER-000002', 2, 7, 1, 'terreno no kikuxi 1', 'esta bem localizado', 'esta localizado em luanda em viana', 50.0000000, 7.0000000, NULL, 'Ativo', '2026-09-19 04:45:47', '2026-09-19 04:46:45'),
(5, 'SNRP-VIA-000001', 3, 3, 2, 'Viatura de marca HYUNDAI', 'Património de teste novo', 'Luanda, Viana, Regedoria', NULL, NULL, NULL, 'Ativo', '2026-09-28 16:35:31', '2026-10-01 17:54:30'),
(6, 'SNRP-VEI-000001', 6, 1, 2, 'Viatura de Marca i10', 'Teste apenas', 'Regedoria Viana', 59.0000000, 86.0000000, NULL, 'Ativo', '2026-10-05 15:51:45', '2026-10-05 15:51:45'),
(7, 'SNRP-CAS-000003', 1, 1, 1, 'Familia Dias', 'Terreno familia Dias', 'Bairro 11 de Novembro', 20.0000000, 15.0000000, NULL, 'Inativo', '2026-10-07 15:27:48', '2026-10-07 16:27:25'),
(8, 'SNRP-OUT-000001', 4, 2, 1, 'Motorizada Ling Ken', 'Motorizada de w3 Rodas', 'Icolo e Bengo-Km-30', NULL, NULL, NULL, 'Inativo', '2026-10-07 15:30:17', '2026-10-07 15:30:17');

-- --------------------------------------------------------

--
-- Estrutura para tabela `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `modulo` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `permissions`
--

INSERT INTO `permissions` (`id`, `nome`, `modulo`, `descricao`, `ativo`, `created_at`, `updated_at`) VALUES
(2, 'dashboard.visualizar', 'dashboard', 'Visualizar o Dashboard', 1, '2026-08-28 14:55:28', '2026-08-28 14:55:28'),
(3, 'utilizadores.visualizar', 'utilizadores', 'Visualizar utilizadores', 1, '2026-08-28 14:55:29', '2026-08-28 14:55:29'),
(4, 'utilizadores.criar', 'utilizadores', 'Criar utilizadores', 1, '2026-08-28 14:55:29', '2026-08-28 14:55:29'),
(5, 'utilizadores.editar', 'utilizadores', 'Editar utilizadores', 1, '2026-08-28 14:55:29', '2026-08-28 14:55:29'),
(6, 'utilizadores.eliminar', 'utilizadores', 'Eliminar utilizadores', 1, '2026-08-28 14:55:30', '2026-08-28 14:55:30'),
(7, 'instituicoes.visualizar', 'instituicoes', 'Visualizar instituições', 1, '2026-08-28 14:55:30', '2026-08-28 14:55:30'),
(8, 'instituicoes.criar', 'instituicoes', 'Criar instituições', 1, '2026-08-28 14:55:30', '2026-08-28 14:55:30'),
(9, 'instituicoes.editar', 'instituicoes', 'Editar instituições', 1, '2026-08-28 14:55:30', '2026-08-28 14:55:30'),
(10, 'instituicoes.eliminar', 'instituicoes', 'Eliminar instituições', 1, '2026-08-28 14:55:30', '2026-08-28 14:55:30'),
(11, 'pessoas.visualizar', 'pessoas', 'Visualizar pessoas', 1, '2026-08-28 14:55:30', '2026-08-28 14:55:30'),
(12, 'pessoas.criar', 'pessoas', 'Criar pessoas', 1, '2026-08-28 14:55:31', '2026-08-28 14:55:31'),
(13, 'pessoas.editar', 'pessoas', 'Editar pessoas', 1, '2026-08-28 14:55:31', '2026-08-28 14:55:31'),
(14, 'pessoas.eliminar', 'pessoas', 'Eliminar pessoas', 1, '2026-08-28 14:55:31', '2026-08-28 14:55:31'),
(15, 'tipos_patrimonio.visualizar', 'tipos_patrimonio', 'Visualizar tipos de património', 1, '2026-08-28 14:55:31', '2026-08-28 14:55:31'),
(16, 'tipos_patrimonio.criar', 'tipos_patrimonio', 'Criar tipos de património', 1, '2026-08-28 14:55:31', '2026-08-28 14:55:31'),
(17, 'tipos_patrimonio.editar', 'tipos_patrimonio', 'Editar tipos de património', 1, '2026-08-28 14:55:31', '2026-08-28 14:55:31'),
(18, 'tipos_patrimonio.eliminar', 'tipos_patrimonio', 'Eliminar tipos de património', 1, '2026-08-28 14:55:31', '2026-08-28 14:55:31'),
(19, 'patrimonios.visualizar', 'patrimonios', 'Visualizar patrimónios', 1, '2026-08-28 14:55:32', '2026-08-28 14:55:32'),
(20, 'patrimonios.criar', 'patrimonios', 'Criar patrimónios', 1, '2026-08-28 14:55:32', '2026-08-28 14:55:32'),
(21, 'patrimonios.editar', 'patrimonios', 'Editar patrimónios', 1, '2026-08-28 14:55:32', '2026-08-28 14:55:32'),
(22, 'patrimonios.eliminar', 'patrimonios', 'Eliminar patrimónios', 1, '2026-08-28 14:55:32', '2026-08-28 14:55:32'),
(23, 'transferencias.visualizar', 'transferencias', 'Visualizar transferências patrimoniais', 1, '2026-08-28 14:55:32', '2026-08-28 14:55:32'),
(24, 'transferencias.criar', 'transferencias', 'Criar transferências patrimoniais', 1, '2026-08-28 14:55:33', '2026-08-28 14:55:33'),
(25, 'consulta_publica.visualizar', 'consulta_publica', 'Consultar património publicamente', 1, '2026-08-28 14:55:33', '2026-08-28 14:55:33'),
(26, 'relatorios.visualizar', 'relatorios', 'Visualizar relatórios', 1, '2026-08-28 14:55:34', '2026-08-28 14:55:34'),
(27, 'relatorios.exportar', 'relatorios', 'Exportar relatórios', 1, '2026-08-28 14:55:34', '2026-08-28 14:55:34'),
(28, 'auditoria.visualizar', 'auditoria', 'Visualizar registos de auditoria', 1, '2026-08-28 14:55:34', '2026-08-28 14:55:34'),
(29, 'administracao.visualizar', 'administracao', 'Aceder à área de administração', 1, '2026-08-28 14:55:35', '2026-08-28 14:55:35');

-- --------------------------------------------------------

--
-- Estrutura para tabela `permission_role`
--

CREATE TABLE `permission_role` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `permission_role`
--

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(7, 2),
(8, 1),
(8, 2),
(9, 1),
(9, 2),
(10, 1),
(11, 1),
(11, 2),
(11, 3),
(12, 1),
(12, 2),
(13, 1),
(13, 2),
(14, 1),
(15, 1),
(15, 2),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(19, 2),
(19, 3),
(19, 4),
(19, 5),
(20, 1),
(20, 2),
(21, 1),
(21, 2),
(21, 3),
(22, 1),
(23, 1),
(23, 2),
(23, 3),
(24, 1),
(24, 2),
(25, 1),
(25, 2),
(25, 3),
(25, 4),
(25, 5),
(26, 1),
(26, 2),
(26, 3),
(27, 1),
(27, 2),
(28, 1),
(29, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pessoas`
--

CREATE TABLE `pessoas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `codigo_cidadao` varchar(50) DEFAULT NULL,
  `nome_completo` varchar(255) NOT NULL,
  `bi` varchar(30) DEFAULT NULL,
  `nif` varchar(30) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `sexo` enum('Masculino','Feminino') DEFAULT NULL,
  `telefone` varchar(30) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `morada` text DEFAULT NULL,
  `fotografia` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pessoas`
--

INSERT INTO `pessoas` (`id`, `user_id`, `codigo_cidadao`, `nome_completo`, `bi`, `nif`, `data_nascimento`, `sexo`, `telefone`, `email`, `morada`, `fotografia`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 1, 'SNRP-PES-000001', 'Jelson Fernandes', '00322103KN037', '00322103KN037', '1986-06-05', 'Masculino', '900000000', 'jelson@email.com', 'Viana - Luanda', NULL, 1, '2026-08-07 13:53:54', '2026-10-01 17:10:34'),
(2, 3, 'SNRP-PES-000002', 'Jorgina Dias Segunda Fernandes', '0032456LA046', '003221343KN037', '1986-05-06', 'Feminino', '953083325', 'jelsonfernandestj@gmail.com', 'Regedoria Viana\r\nBelo horizonte Viana', NULL, 1, '2026-08-14 13:54:10', '2026-10-01 17:11:25'),
(3, NULL, 'SNRP-PES-000003', 'Lídio Nguma Fernandes', '003221343LA037', '003221343LA046', '1990-02-12', 'Masculino', '953083325', 'lidiofernandes@gmail.com', 'Regedoria Viana\r\nBelo horizonte Viana', NULL, 1, '2026-08-14 14:27:59', '2026-10-19 17:12:04'),
(4, NULL, 'SNRP-PES-000004', 'Daniel', '003221343KN039', '003221343KN090', '2000-12-11', NULL, '953083325', 'danielmm@gmail.com', 'Regedoria Viana\r\nBelo horizonte Viana', 'pessoas/UarWRwOMKF8yYA5szdsijvwZrE61EdWB8haq4rgO.png', 1, '2026-08-14 15:40:33', '2026-10-26 17:58:00'),
(5, NULL, 'SNRP-PES-000005', 'Bernardo Peres Bartolomeu', '003221343KN049', '003221343KN049', '1982-02-04', 'Masculino', '953083325', 'mymailj@gmail.com', 'Regedoria Viana', NULL, 1, '2026-08-19 13:11:17', '2026-08-19 13:11:17'),
(6, NULL, 'SNRP-PES-000006', 'Adão Manuel Jose', '00673221343KN049', '00673221343KN049', '2000-02-22', NULL, '934938287', 'andremorais@gmail.com', 'Belo horizonte Viana', 'pessoas/EMrAGaiNldwqrESsWnSjrzSNicxE2fENrW6mnV1v.png', 1, '2026-08-19 13:16:30', '2026-10-26 17:42:54'),
(7, 4, 'SNRP-PES-000007', 'Daniel Béua', '00446CA0654', '00446CA0654', '1998-06-01', NULL, '938791914', 'danisuenga@gmail.com', 'Luanda\r\nLuanda', NULL, 1, '2026-09-03 08:44:27', '2026-10-01 17:13:46'),
(9, NULL, 'SNRP-PES-000008', 'manuela salopessa', '008421522la045', '008421522la045', '2001-03-05', NULL, '926368035', 'danisuenga@gmail.com', 'Luanda\r\nLuanda\r\nCabinda', NULL, 1, '2026-09-19 04:42:53', '2026-09-21 08:04:18'),
(10, 7, 'SNRP-PES-000009', 'Jeremias Filipe', '8886754LA045', '8886754LA045', NULL, 'Masculino', '956789065', 'jeremiasjosefilipe2025@gmail.com', 'Teste pessoa', NULL, 1, '2026-10-19 15:41:04', '2026-10-21 09:22:12'),
(11, 8, 'SNRP-PES-000010', 'Sinistro Nguma Fernandes', NULL, NULL, NULL, NULL, NULL, 'sinifernandes@gmail.com', NULL, NULL, 1, '2026-10-21 09:25:54', '2026-10-21 09:25:54');

-- --------------------------------------------------------

--
-- Estrutura para tabela `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(50) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `roles`
--

INSERT INTO `roles` (`id`, `nome`, `descricao`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'Acesso total ao sistema', 1, NULL, '2026-08-07 10:50:52'),
(2, 'Operador', 'Cadastro e gestão autorizada', 1, NULL, '2026-08-07 10:50:53'),
(3, 'Técnico', 'Validação de informações em campo', 1, NULL, '2026-08-07 10:50:53'),
(4, 'Cidadão', 'Gestão do próprio património', 1, NULL, '2026-08-07 10:50:53'),
(5, 'Parceiro', 'Acesso limitado ao sistema', 1, NULL, '2026-08-07 10:50:53');

-- --------------------------------------------------------

--
-- Estrutura para tabela `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5HaYysz1MxoQCUDhQjk7K1a4QCT5r9K62lO7AEXK', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieDB0T2JzdVcxWk1BbTRtZEtHaXVMUUNxSDB2WkZmQzdaQmZlSnNRNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXRyaW1vbmlvcy8zIjtzOjU6InJvdXRlIjtzOjE2OiJwYXRyaW1vbmlvcy5zaG93Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1793285191),
('esHAsGdaZTNSlYAv7kzU4K9geTOiueny3bpJzs6Q', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibXRETURvdlhXMDJOQmVlMmVvNE1ISlBjbE5CR3lMZURhVHN0S21rcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1794613801),
('smM8GDRXT3fpm5EKFKbywj2jj0UjShAqla2Y3U9R', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRElLN3Q3YkhaeVBXbGVxZVk2Q3hKaWRqajYwUWhBSVMzNkdDc1NsWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1794605672),
('tKPy2eMMdJfunsxunu7issantgR7jUtgZT0u5Dno', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZmtna254QXFvSEF6OG9KSjdwdlgyZHE2QmxBTGNBMGdEQWhGNEVEZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90cmFuc2ZlcmVuY2lhcy1wYXRyaW1vbmlhaXMiO3M6NToicm91dGUiO3M6MzM6InRyYW5zZmVyZW5jaWFzLXBhdHJpbW9uaWFpcy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1793029826),
('xBevchdWS7KwfxBIPAev07uxtMLjQQcs3SLcHm3k', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTlpPaUxGc3hPT1JDN1JUMWswd0RZUzdQQTZTVnF2YkZYeEg0TXlSMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794572596);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tipo_patrimonios`
--

CREATE TABLE `tipo_patrimonios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `tipo_patrimonios`
--

INSERT INTO `tipo_patrimonios` (`id`, `nome`, `descricao`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 'Casa', 'Residências e imóveis habitacionais', 1, '2026-08-07 10:36:31', '2026-08-07 10:50:53'),
(2, 'Terreno', 'Terrenos urbanos ou rurais', 1, '2026-08-07 10:36:31', '2026-08-07 10:50:53'),
(3, 'Viatura', 'Veículos automóveis', 1, '2026-08-07 10:36:31', '2026-08-07 10:50:53'),
(4, 'Outro', 'Outros tipos de bens patrimoniais', 1, '2026-08-07 10:36:31', '2026-08-07 10:50:53'),
(6, 'Veículo', 'Automóvel de marca Rav4', 1, '2026-08-17 09:48:33', '2026-08-17 09:48:33');

-- --------------------------------------------------------

--
-- Estrutura para tabela `transferencia_patrimonials`
--

CREATE TABLE `transferencia_patrimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patrimonio_id` bigint(20) UNSIGNED NOT NULL,
  `proprietario_anterior_id` bigint(20) UNSIGNED NOT NULL,
  `novo_proprietario_id` bigint(20) UNSIGNED NOT NULL,
  `data_transferencia` date NOT NULL,
  `observacao` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `transferencia_patrimonials`
--

INSERT INTO `transferencia_patrimonials` (`id`, `patrimonio_id`, `proprietario_anterior_id`, `novo_proprietario_id`, `data_transferencia`, `observacao`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 4, '2026-08-20', 'Primeiro teste.', '2026-08-20 15:55:13', '2026-08-20 15:55:13'),
(2, 3, 2, 7, '2026-09-03', 'venda deste', '2026-09-03 08:47:04', '2026-09-03 08:47:04'),
(3, 2, 6, 4, '2026-09-03', NULL, '2026-09-03 08:47:46', '2026-09-03 08:47:46'),
(4, 4, 9, 7, '2026-09-19', 'venda por 11 milhões', '2026-09-19 04:46:45', '2026-09-19 04:46:45'),
(5, 7, 2, 1, '2026-10-07', 'Tranferência de teste', '2026-10-07 16:27:25', '2026-10-07 16:27:25');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `instituicao_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_acesso` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `role_id`, `instituicao_id`, `name`, `email`, `email_verified_at`, `password`, `ativo`, `ultimo_acesso`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Jelson Fernandes', 'jelsonfernandestj@gmail.com', NULL, '$2y$12$O1Wp6x68sDxImsun5.UKIecadIySyMdJFH9DiqsvaNANTHhk5so3C', 1, NULL, 'Er3cUCtTEE33RkIG6uTZWwtMedm6AmAueSBZ1DIohGhbKv31LnVTCDIY09al', '2026-08-04 15:05:39', '2026-08-07 08:48:03'),
(3, 2, 1, 'Jorgina Fernandes', 'gidegi@gmail.com', NULL, '$2y$12$yWDqa/2kjlZxcR0O2m9OG.iTkyCfXbqQv7.RioXR80m/KGtF.XG8.', 1, NULL, NULL, '2026-08-28 12:52:30', '2026-10-05 18:56:35'),
(4, 1, 1, 'Daniel Dono do Sistema', 'minhamoeda109@gmail.com', NULL, '$2y$12$pcJkDd3xTx/TeLR.BcPw7uo6H0/8JcyHRMLG3gWFaiOU4Q2S2caDi', 1, NULL, NULL, '2026-09-17 08:17:51', '2026-09-17 08:17:51'),
(5, 4, 2, 'Marcelina Saldanha', 'marcelina@gmail.com', NULL, '$2y$12$IDESxWDVPzR.GC5kJAuu7eItt4DJ7Ny4DWlTfH57vF67rvZGE6fvm', 1, NULL, NULL, '2026-10-12 20:16:29', '2026-10-12 20:16:29'),
(6, 4, 2, 'Lidia Nguma Fernandes', 'fernandeslidia@gmail.com', NULL, '$2y$12$WjyPs3m83/uP76F6TZKjnufi5JQMqkt4iqM8wz8I7gWqAZ55htG9m', 1, NULL, NULL, '2026-10-13 19:11:43', '2026-10-13 19:15:09'),
(7, 4, NULL, 'Jeremias Filipe', 'jeremiasjosefilipe2025@gmail.com', NULL, '$2y$12$CYpQriTUtqQS0ujG30MESuK.mcO2QoTU5Aal7betIMmrhyhHjUj0G', 1, NULL, NULL, '2026-10-19 15:40:17', '2026-10-19 15:41:04'),
(8, 4, NULL, 'Sinistro Nguma Fernandes', 'sinifernandes@gmail.com', NULL, '$2y$12$obx.nEK17b1BIuHa8195set8nG6EDrCOrvVjrvEkM/Q9XlNR20dDy', 1, NULL, NULL, '2026-10-21 09:24:44', '2026-10-21 09:25:54');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `auditorias`
--
ALTER TABLE `auditorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Índices de tabela `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Índices de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Índices de tabela `fotografia_patrimonios`
--
ALTER TABLE `fotografia_patrimonios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fotografia_patrimonios_patrimonio_id_foreign` (`patrimonio_id`);

--
-- Índices de tabela `instituicoes`
--
ALTER TABLE `instituicoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `instituicoes_sigla_unique` (`sigla`),
  ADD UNIQUE KEY `instituicoes_nif_unique` (`nif`);

--
-- Índices de tabela `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Índices de tabela `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Índices de tabela `patrimonios`
--
ALTER TABLE `patrimonios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patrimonios_codigo_unique` (`codigo`),
  ADD KEY `patrimonios_tipo_patrimonio_id_foreign` (`tipo_patrimonio_id`),
  ADD KEY `patrimonios_pessoa_id_foreign` (`pessoa_id`),
  ADD KEY `patrimonios_instituicao_id_foreign` (`instituicao_id`);

--
-- Índices de tabela `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_nome_unique` (`nome`);

--
-- Índices de tabela `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

--
-- Índices de tabela `pessoas`
--
ALTER TABLE `pessoas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pessoas_bi_unique` (`bi`),
  ADD UNIQUE KEY `pessoas_nif_unique` (`nif`),
  ADD UNIQUE KEY `pessoas_codigo_cidadao_unique` (`codigo_cidadao`),
  ADD KEY `pessoas_user_id_foreign` (`user_id`);

--
-- Índices de tabela `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_nome_unique` (`nome`);

--
-- Índices de tabela `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Índices de tabela `tipo_patrimonios`
--
ALTER TABLE `tipo_patrimonios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tipo_patrimonios_nome_unique` (`nome`);

--
-- Índices de tabela `transferencia_patrimonials`
--
ALTER TABLE `transferencia_patrimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transferencia_patrimonials_patrimonio_id_foreign` (`patrimonio_id`),
  ADD KEY `transferencia_patrimonials_proprietario_anterior_id_foreign` (`proprietario_anterior_id`),
  ADD KEY `transferencia_patrimonials_novo_proprietario_id_foreign` (`novo_proprietario_id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_instituicao_id_foreign` (`instituicao_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `auditorias`
--
ALTER TABLE `auditorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `fotografia_patrimonios`
--
ALTER TABLE `fotografia_patrimonios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `instituicoes`
--
ALTER TABLE `instituicoes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `patrimonios`
--
ALTER TABLE `patrimonios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de tabela `pessoas`
--
ALTER TABLE `pessoas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `tipo_patrimonios`
--
ALTER TABLE `tipo_patrimonios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `transferencia_patrimonials`
--
ALTER TABLE `transferencia_patrimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `fotografia_patrimonios`
--
ALTER TABLE `fotografia_patrimonios`
  ADD CONSTRAINT `fotografia_patrimonios_patrimonio_id_foreign` FOREIGN KEY (`patrimonio_id`) REFERENCES `patrimonios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `patrimonios`
--
ALTER TABLE `patrimonios`
  ADD CONSTRAINT `patrimonios_instituicao_id_foreign` FOREIGN KEY (`instituicao_id`) REFERENCES `instituicoes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patrimonios_pessoa_id_foreign` FOREIGN KEY (`pessoa_id`) REFERENCES `pessoas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patrimonios_tipo_patrimonio_id_foreign` FOREIGN KEY (`tipo_patrimonio_id`) REFERENCES `tipo_patrimonios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `pessoas`
--
ALTER TABLE `pessoas`
  ADD CONSTRAINT `pessoas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `transferencia_patrimonials`
--
ALTER TABLE `transferencia_patrimonials`
  ADD CONSTRAINT `transferencia_patrimonials_novo_proprietario_id_foreign` FOREIGN KEY (`novo_proprietario_id`) REFERENCES `pessoas` (`id`),
  ADD CONSTRAINT `transferencia_patrimonials_patrimonio_id_foreign` FOREIGN KEY (`patrimonio_id`) REFERENCES `patrimonios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transferencia_patrimonials_proprietario_anterior_id_foreign` FOREIGN KEY (`proprietario_anterior_id`) REFERENCES `pessoas` (`id`);

--
-- Restrições para tabelas `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_instituicao_id_foreign` FOREIGN KEY (`instituicao_id`) REFERENCES `instituicoes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
