-- Script SQL do Banco de Dados: Escola de Idiomas Vision
-- Compativel com MySQL / MariaDB (phpMyAdmin / MySQL Workbench)
-- Gerado em: 2026-11-27 16:10:22

CREATE DATABASE IF NOT EXISTS `vision_project` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `vision_project`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` DATETIME NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES ('1', 'Coordenação Vision Idiomas', 'admin@visionidiomas.com.br', NULL, '$2y$12$r9fYbATAylfJhmyCxmDHjecBG7PzWE1jj3.dOWoTP4nDYzFR9/XuG', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `ip_address` VARCHAR(255) NULL,
  `user_agent` TEXT NULL,
  `payload` TEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` TEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` TEXT NOT NULL,
  `attempts` INT NOT NULL,
  `reserved_at` INT NULL,
  `available_at` INT NOT NULL,
  `created_at` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` TEXT NOT NULL,
  `options` TEXT NULL,
  `cancelled_at` INT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` VARCHAR(255) NOT NULL,
  `queue` VARCHAR(255) NOT NULL,
  `payload` TEXT NOT NULL,
  `exception` TEXT NOT NULL,
  `failed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `turmas`;
CREATE TABLE `turmas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(255) NOT NULL,
  `ano_letivo` VARCHAR(255) NULL,
  `turno` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `sala` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `turmas` (`id`, `nome`, `ano_letivo`, `turno`, `created_at`, `updated_at`, `sala`) VALUES ('1', 'Inglês Básico (A1) - Manhã', '2026', 'manha', '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Sala London 101');
INSERT INTO `turmas` (`id`, `nome`, `ano_letivo`, `turno`, `created_at`, `updated_at`, `sala`) VALUES ('2', 'Inglês Intermediário (B1) - Manhã', '2026', 'manha', '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Sala New York 102');
INSERT INTO `turmas` (`id`, `nome`, `ano_letivo`, `turno`, `created_at`, `updated_at`, `sala`) VALUES ('3', 'Inglês Avançado & TOEFL (C1)', '2026', 'noite', '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Auditório Cambridge');
INSERT INTO `turmas` (`id`, `nome`, `ano_letivo`, `turno`, `created_at`, `updated_at`, `sala`) VALUES ('4', 'Inglês Kids & Teens (A2)', '2026', 'tarde', '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Sala Dublin 201');
INSERT INTO `turmas` (`id`, `nome`, `ano_letivo`, `turno`, `created_at`, `updated_at`, `sala`) VALUES ('5', 'Espanhol Conversação (B1/B2)', '2026', 'tarde', '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Sala Madrid 202');
INSERT INTO `turmas` (`id`, `nome`, `ano_letivo`, `turno`, `created_at`, `updated_at`, `sala`) VALUES ('6', 'Francês & Cultura (A1/A2)', '2026', 'noite', '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Sala Paris 105');

DROP TABLE IF EXISTS `professors`;
CREATE TABLE `professors` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `cpf` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NULL,
  `telefone` VARCHAR(255) NULL,
  `foto` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `turma_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `professors_email_unique` (`email`),
  UNIQUE KEY `professors_cpf_unique` (`cpf`),
  CONSTRAINT `fk_professors_turma_id_0` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `professors` (`id`, `name`, `cpf`, `email`, `telefone`, `foto`, `created_at`, `updated_at`, `turma_id`) VALUES ('1', 'Teacher Carlos Eduardo Mendes', '111.222.333-44', 'carlos.mendes@visionidiomas.com.br', '(11) 98111-2233', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50', '3');
INSERT INTO `professors` (`id`, `name`, `cpf`, `email`, `telefone`, `foto`, `created_at`, `updated_at`, `turma_id`) VALUES ('2', 'Teacher Mariana Vasconcelos', '222.333.444-55', 'mariana.vasconcelos@visionidiomas.com.br', '(11) 98222-3344', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50', '2');
INSERT INTO `professors` (`id`, `name`, `cpf`, `email`, `telefone`, `foto`, `created_at`, `updated_at`, `turma_id`) VALUES ('3', 'Prof. Roberto Alencar Silveira', '333.444.555-66', 'roberto.alencar@visionidiomas.com.br', '(11) 98333-4455', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50', '5');
INSERT INTO `professors` (`id`, `name`, `cpf`, `email`, `telefone`, `foto`, `created_at`, `updated_at`, `turma_id`) VALUES ('4', 'Profa. Juliana Ribeiro Santos', '444.555.666-77', 'juliana.ribeiro@visionidiomas.com.br', '(11) 98444-5566', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50', '4');
INSERT INTO `professors` (`id`, `name`, `cpf`, `email`, `telefone`, `foto`, `created_at`, `updated_at`, `turma_id`) VALUES ('5', 'Davi Carvalho', '65432178951', NULL, '49856788512', NULL, '2026-11-27 16:10:22', '2026-11-27 16:10:22', '1');

DROP TABLE IF EXISTS `alunos`;
CREATE TABLE `alunos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `identificador_unico` VARCHAR(255) NOT NULL,
  `nome` VARCHAR(255) NOT NULL,
  `cpf` VARCHAR(255) NOT NULL,
  `data_nascimento` DATE NOT NULL,
  `telefone` VARCHAR(255) NULL,
  `endereco` VARCHAR(255) NULL,
  `categoria` VARCHAR(255) NOT NULL DEFAULT 'aluno',
  `turma_id` BIGINT UNSIGNED NULL,
  `status_matricula` VARCHAR(255) NOT NULL DEFAULT 'ativa',
  `data_cancelamento` DATE NULL,
  `motivo_cancelamento` TEXT NULL,
  `nome_responsavel` VARCHAR(255) NULL,
  `telefone_responsavel` VARCHAR(255) NULL,
  `email_responsavel` VARCHAR(255) NULL,
  `parentesco_responsavel` VARCHAR(255) NULL,
  `ultimo_acesso_em` DATETIME NULL,
  `anonimizado` TINYINT(1) NOT NULL DEFAULT '0',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `cargo_funcao` VARCHAR(255) NULL,
  `escala_trabalho` VARCHAR(255) NULL,
  `horario_entrada` TIME NULL,
  `horario_saida` TIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `alunos_cpf_unique` (`cpf`),
  UNIQUE KEY `alunos_identificador_unico_unique` (`identificador_unico`),
  CONSTRAINT `fk_alunos_turma_id_0` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `alunos` (`id`, `identificador_unico`, `nome`, `cpf`, `data_nascimento`, `telefone`, `endereco`, `categoria`, `turma_id`, `status_matricula`, `data_cancelamento`, `motivo_cancelamento`, `nome_responsavel`, `telefone_responsavel`, `email_responsavel`, `parentesco_responsavel`, `ultimo_acesso_em`, `anonimizado`, `created_at`, `updated_at`, `cargo_funcao`, `escala_trabalho`, `horario_entrada`, `horario_saida`) VALUES ('1', 'ALU-2026-0001', 'Lucas Ferreira Lima', '501.234.567-89', '2004-04-12 00:00:00', '(11) 97123-4567', 'Rua das Palmeiras, 120, Bela Vista - São Paulo/SP', 'aluno', '3', 'ativa', NULL, NULL, 'Marcos Lima', '(11) 98111-9988', 'marcos.lima@email.test', 'Pai', '2026-11-27 15:52:50', '0', '2026-11-27 15:52:50', '2026-11-27 15:52:50', NULL, NULL, NULL, NULL);
INSERT INTO `alunos` (`id`, `identificador_unico`, `nome`, `cpf`, `data_nascimento`, `telefone`, `endereco`, `categoria`, `turma_id`, `status_matricula`, `data_cancelamento`, `motivo_cancelamento`, `nome_responsavel`, `telefone_responsavel`, `email_responsavel`, `parentesco_responsavel`, `ultimo_acesso_em`, `anonimizado`, `created_at`, `updated_at`, `cargo_funcao`, `escala_trabalho`, `horario_entrada`, `horario_saida`) VALUES ('2', 'ALU-2026-0002', 'Beatriz Carvalho Rocha', '602.345.678-90', '2006-08-25 00:00:00', '(11) 97234-5678', 'Av. Brigadeiro Luís Antônio, 850 - São Paulo/SP', 'aluno', '2', 'ativa', NULL, NULL, 'Fernanda Carvalho', '(11) 98222-8877', 'fernanda.carvalho@email.test', 'Mãe', '2026-11-27 15:52:50', '0', '2026-11-27 15:52:50', '2026-11-27 15:52:50', NULL, NULL, NULL, NULL);
INSERT INTO `alunos` (`id`, `identificador_unico`, `nome`, `cpf`, `data_nascimento`, `telefone`, `endereco`, `categoria`, `turma_id`, `status_matricula`, `data_cancelamento`, `motivo_cancelamento`, `nome_responsavel`, `telefone_responsavel`, `email_responsavel`, `parentesco_responsavel`, `ultimo_acesso_em`, `anonimizado`, `created_at`, `updated_at`, `cargo_funcao`, `escala_trabalho`, `horario_entrada`, `horario_saida`) VALUES ('3', 'ALU-2026-0003', 'Gabriel Henrique Duarte', '703.456.789-01', '2009-01-15 00:00:00', '(11) 97345-6789', 'Rua Augusta, 430 - Consolação - São Paulo/SP', 'aluno', '5', 'ativa', NULL, NULL, 'Renata Duarte', '(11) 98333-7766', 'renata.duarte@email.test', 'Mãe', '2026-11-27 15:52:50', '0', '2026-11-27 15:52:50', '2026-11-27 15:52:50', NULL, NULL, NULL, NULL);
INSERT INTO `alunos` (`id`, `identificador_unico`, `nome`, `cpf`, `data_nascimento`, `telefone`, `endereco`, `categoria`, `turma_id`, `status_matricula`, `data_cancelamento`, `motivo_cancelamento`, `nome_responsavel`, `telefone_responsavel`, `email_responsavel`, `parentesco_responsavel`, `ultimo_acesso_em`, `anonimizado`, `created_at`, `updated_at`, `cargo_funcao`, `escala_trabalho`, `horario_entrada`, `horario_saida`) VALUES ('4', 'ALU-2026-0004', 'Rafaela Albuquerque', '804.567.890-12', '2003-11-03 00:00:00', '(11) 97456-7890', 'Rua Frei Caneca, 990 - São Paulo/SP', 'aluno', '3', 'cancelada', '2026-03-10 00:00:00', 'Conclusão do preparatório e embarque para intercâmbio (RF-021)', 'Jorge Albuquerque', '(11) 98444-6655', 'jorge.albuquerque@email.test', 'Pai', '2025-10-23 15:52:50', '0', '2026-11-27 15:52:50', '2026-11-27 15:52:50', NULL, NULL, NULL, NULL);
INSERT INTO `alunos` (`id`, `identificador_unico`, `nome`, `cpf`, `data_nascimento`, `telefone`, `endereco`, `categoria`, `turma_id`, `status_matricula`, `data_cancelamento`, `motivo_cancelamento`, `nome_responsavel`, `telefone_responsavel`, `email_responsavel`, `parentesco_responsavel`, `ultimo_acesso_em`, `anonimizado`, `created_at`, `updated_at`, `cargo_funcao`, `escala_trabalho`, `horario_entrada`, `horario_saida`) VALUES ('5', 'PROF-2026-0001', 'Davi Carvalho', '65432178951', '2000-11-01 00:00:00', '49856788512', 'Avenida cataporas', 'professor', '1', 'ativa', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27 16:01:20', '0', '2026-11-27 16:01:20', '2026-11-27 16:01:20', NULL, NULL, NULL, NULL);
INSERT INTO `alunos` (`id`, `identificador_unico`, `nome`, `cpf`, `data_nascimento`, `telefone`, `endereco`, `categoria`, `turma_id`, `status_matricula`, `data_cancelamento`, `motivo_cancelamento`, `nome_responsavel`, `telefone_responsavel`, `email_responsavel`, `parentesco_responsavel`, `ultimo_acesso_em`, `anonimizado`, `created_at`, `updated_at`, `cargo_funcao`, `escala_trabalho`, `horario_entrada`, `horario_saida`) VALUES ('6', 'PROF-2026-0002', 'Teacher Carlos Eduardo Mendes', '111.222.333-44', '1990-01-15 00:00:00', '(11) 98111-2233', NULL, 'professor', '3', 'ativa', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27 16:08:38', '0', '2026-11-27 16:08:38', '2026-11-27 16:08:38', 'Professor de Idiomas', 'Segunda a Sexta (40h)', '08:00:00', '18:00:00');
INSERT INTO `alunos` (`id`, `identificador_unico`, `nome`, `cpf`, `data_nascimento`, `telefone`, `endereco`, `categoria`, `turma_id`, `status_matricula`, `data_cancelamento`, `motivo_cancelamento`, `nome_responsavel`, `telefone_responsavel`, `email_responsavel`, `parentesco_responsavel`, `ultimo_acesso_em`, `anonimizado`, `created_at`, `updated_at`, `cargo_funcao`, `escala_trabalho`, `horario_entrada`, `horario_saida`) VALUES ('7', 'PROF-2026-0003', 'Teacher Mariana Vasconcelos', '222.333.444-55', '1990-01-15 00:00:00', '(11) 98222-3344', NULL, 'professor', '2', 'ativa', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27 16:08:38', '0', '2026-11-27 16:08:38', '2026-11-27 16:08:38', 'Professor de Idiomas', 'Segunda a Sexta (40h)', '08:00:00', '18:00:00');
INSERT INTO `alunos` (`id`, `identificador_unico`, `nome`, `cpf`, `data_nascimento`, `telefone`, `endereco`, `categoria`, `turma_id`, `status_matricula`, `data_cancelamento`, `motivo_cancelamento`, `nome_responsavel`, `telefone_responsavel`, `email_responsavel`, `parentesco_responsavel`, `ultimo_acesso_em`, `anonimizado`, `created_at`, `updated_at`, `cargo_funcao`, `escala_trabalho`, `horario_entrada`, `horario_saida`) VALUES ('8', 'PROF-2026-0004', 'Prof. Roberto Alencar Silveira', '333.444.555-66', '1990-01-15 00:00:00', '(11) 98333-4455', NULL, 'professor', '5', 'ativa', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27 16:08:38', '0', '2026-11-27 16:08:38', '2026-11-27 16:08:38', 'Professor de Idiomas', 'Segunda a Sexta (40h)', '08:00:00', '18:00:00');
INSERT INTO `alunos` (`id`, `identificador_unico`, `nome`, `cpf`, `data_nascimento`, `telefone`, `endereco`, `categoria`, `turma_id`, `status_matricula`, `data_cancelamento`, `motivo_cancelamento`, `nome_responsavel`, `telefone_responsavel`, `email_responsavel`, `parentesco_responsavel`, `ultimo_acesso_em`, `anonimizado`, `created_at`, `updated_at`, `cargo_funcao`, `escala_trabalho`, `horario_entrada`, `horario_saida`) VALUES ('9', 'PROF-2026-0005', 'Profa. Juliana Ribeiro Santos', '444.555.666-77', '1990-01-15 00:00:00', '(11) 98444-5566', NULL, 'professor', '4', 'ativa', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27 16:08:38', '0', '2026-11-27 16:08:38', '2026-11-27 16:08:38', 'Professor de Idiomas', 'Segunda a Sexta (40h)', '08:00:00', '18:00:00');

DROP TABLE IF EXISTS `materiais_didaticos`;
CREATE TABLE `materiais_didaticos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(255) NOT NULL,
  `descricao` TEXT NULL,
  `arquivo_path` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `autor` VARCHAR(255) NULL,
  `edicao` VARCHAR(255) NULL,
  `turma_id` BIGINT UNSIGNED NULL,
  `link_digital` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `materiais_didaticos_turma_id_unique` (`turma_id`),
  CONSTRAINT `fk_materiais_didaticos_turma_id_0` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `materiais_didaticos` (`id`, `titulo`, `descricao`, `arquivo_path`, `created_at`, `updated_at`, `autor`, `edicao`, `turma_id`, `link_digital`) VALUES ('1', 'Guia Oficial TOEFL iBT & IELTS Academic - Vol. 1', 'Estratégias de Reading, Listening, Speaking e Writing com provas comentadas e faixas de áudio.', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Teacher Carlos Eduardo Mendes', '3', '3', 'https://drive.google.com/exemplo-toefl');
INSERT INTO `materiais_didaticos` (`id`, `titulo`, `descricao`, `arquivo_path`, `created_at`, `updated_at`, `autor`, `edicao`, `turma_id`, `link_digital`) VALUES ('2', 'English File Intermediate B1 - Student Book & Audio', 'Livro exclusivo da turma B1 com unidades comunicativas, listening autêntico e workbook.', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Teacher Mariana Vasconcelos', '4', '2', 'https://drive.google.com/exemplo-b1');
INSERT INTO `materiais_didaticos` (`id`, `titulo`, `descricao`, `arquivo_path`, `created_at`, `updated_at`, `autor`, `edicao`, `turma_id`, `link_digital`) VALUES ('3', 'Aula Internacional Plus B1/B2 - Español en Acción', 'Material exclusivo da turma de Espanhol com diálogos hispano-americanos e preparação DELE.', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Prof. Roberto Alencar Silveira', '2', '5', 'https://drive.google.com/exemplo-espanhol');
INSERT INTO `materiais_didaticos` (`id`, `titulo`, `descricao`, `arquivo_path`, `created_at`, `updated_at`, `autor`, `edicao`, `turma_id`, `link_digital`) VALUES ('4', 'Manual Prático de Phrasal Verbs & Conversação Natural', 'Expressões idiomáticas do dia a dia, diálogos reais para viagens e guia de pronúncia americana e britânica.', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50', 'Teacher Mariana Vasconcelos', '2', NULL, 'https://drive.google.com/exemplo-conversacao');

DROP TABLE IF EXISTS `eventos`;
CREATE TABLE `eventos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(255) NOT NULL,
  `descricao` TEXT NULL,
  `inicio_em` DATETIME NULL,
  `fim_em` DATETIME NULL,
  `local` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `limite_participantes` INT NOT NULL DEFAULT '50',
  `imagem` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eventos` (`id`, `titulo`, `descricao`, `inicio_em`, `fim_em`, `local`, `created_at`, `updated_at`, `limite_participantes`, `imagem`) VALUES ('1', 'International Cultural Night & Immersion Day 2026', 'Noite de imersão cultural com gastronomia típica, música internacional, jogos de conversação em inglês, espanhol e francês.', '2026-12-07 14:00:00', '2026-12-07 20:00:00', 'Lounge de Imersão & Auditório Cambridge', '2026-11-27 15:52:50', '2026-11-27 15:52:50', '120', NULL);
INSERT INTO `eventos` (`id`, `titulo`, `descricao`, `inicio_em`, `fim_em`, `local`, `created_at`, `updated_at`, `limite_participantes`, `imagem`) VALUES ('2', 'Conversation Club & Workshop de Entrevistas em Inglês', 'Encontro prático de conversação com professores convidados e simulações de entrevistas internacionais para carreira e intercâmbio.', '2026-12-17 10:00:00', '2026-12-17 15:00:00', 'Auditório Cambridge', '2026-11-27 15:52:50', '2026-11-27 15:52:50', '60', NULL);

DROP TABLE IF EXISTS `inscricoes_eventos`;
CREATE TABLE `inscricoes_eventos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `evento_id` BIGINT UNSIGNED NOT NULL,
  `nome_aluno` VARCHAR(255) NOT NULL,
  `email_aluno` VARCHAR(255) NOT NULL,
  `convidados_extras` INT NOT NULL DEFAULT '0',
  `restricoes_alimentares` VARCHAR(255) NULL,
  `confirmado` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_inscricoes_eventos_evento_id_0` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `inscricoes_eventos` (`id`, `evento_id`, `nome_aluno`, `email_aluno`, `convidados_extras`, `restricoes_alimentares`, `confirmado`, `created_at`, `updated_at`) VALUES ('1', '1', 'Lucas Ferreira Lima', 'lucas.lima@aluno.test', '2', 'Sem restrições', '1', '2026-11-27 15:52:50', '2026-11-27 15:52:50');

DROP TABLE IF EXISTS `avisos`;
CREATE TABLE `avisos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(255) NOT NULL,
  `conteudo` TEXT NOT NULL,
  `tipo` VARCHAR(255) NOT NULL DEFAULT 'institucional',
  `autor` VARCHAR(255) NOT NULL DEFAULT 'Coordenação',
  `turma_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_avisos_turma_id_0` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `avisos` (`id`, `titulo`, `conteudo`, `tipo`, `autor`, `turma_id`, `created_at`, `updated_at`) VALUES ('1', '🚨 Alerta: Clube de Conversação Extra (English & Español)', 'Informamos que nesta quinta-feira às 18h haverá sessão aberta do Conversation Club no Lounge de Imersão com convidados nativos.', 'urgente', 'Coordenação Pedagógica', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50');
INSERT INTO `avisos` (`id`, `titulo`, `conteudo`, `tipo`, `autor`, `turma_id`, `created_at`, `updated_at`) VALUES ('2', '📢 Alteração na Aula de Inglês C1: Laboratório de Listening & Speaking', 'A aula da próxima terça-feira ocorrerá no Laboratório Multimídia para prática oral cronometrada no formato TOEFL (RF-014).', 'aula_alterada', 'Teacher Carlos Eduardo Mendes', '3', '2026-11-27 15:52:50', '2026-11-27 15:52:50');

DROP TABLE IF EXISTS `mensalidades`;
CREATE TABLE `mensalidades` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `aluno_nome` VARCHAR(255) NOT NULL,
  `aluno_cpf` VARCHAR(255) NOT NULL,
  `mes_referencia` VARCHAR(255) NOT NULL,
  `valor_original` DECIMAL(10,2) NOT NULL,
  `desconto` DECIMAL(10,2) NOT NULL DEFAULT '0',
  `valor_final` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'pendente',
  `data_vencimento` DATE NOT NULL,
  `data_pagamento` DATETIME NULL,
  `forma_pagamento` VARCHAR(255) NULL,
  `pix_copia_cola` TEXT NULL,
  `codigo_barras` VARCHAR(255) NULL,
  `desconto_motivo` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `mensalidades` (`id`, `aluno_nome`, `aluno_cpf`, `mes_referencia`, `valor_original`, `desconto`, `valor_final`, `status`, `data_vencimento`, `data_pagamento`, `forma_pagamento`, `pix_copia_cola`, `codigo_barras`, `desconto_motivo`, `created_at`, `updated_at`) VALUES ('1', 'Lucas Ferreira Lima', '501.234.567-89', '11/2026', '480', '48', '432', 'pago', '2026-11-27 00:00:00', '2026-11-27 15:52:50', 'pix', '00020126580014br.gov.bcb.pix0136financeiro@visionidiomas.com.br520400005303986540432.005802BR5921ESCOLA IDIOMAS VISION6009SAO PAULO62070503PIX123456304', '34191.12345 12345.678901 12345.678901 1 98760000043200', 'Programa Fidelidade Pontualidade (10%)', '2026-11-27 15:52:50', '2026-11-27 15:52:50');
INSERT INTO `mensalidades` (`id`, `aluno_nome`, `aluno_cpf`, `mes_referencia`, `valor_original`, `desconto`, `valor_final`, `status`, `data_vencimento`, `data_pagamento`, `forma_pagamento`, `pix_copia_cola`, `codigo_barras`, `desconto_motivo`, `created_at`, `updated_at`) VALUES ('2', 'Beatriz Carvalho Rocha', '602.345.678-90', '11/2026', '420', '0', '420', 'pendente', '2026-12-02 00:00:00', NULL, NULL, '00020126580014br.gov.bcb.pix0136financeiro@visionidiomas.com.br520400005303986540420.005802BR5921ESCOLA IDIOMAS VISION6009SAO PAULO62070503PIX654326304', '34191.54321 54321.123456 54321.123456 1 98760000042000', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50');
INSERT INTO `mensalidades` (`id`, `aluno_nome`, `aluno_cpf`, `mes_referencia`, `valor_original`, `desconto`, `valor_final`, `status`, `data_vencimento`, `data_pagamento`, `forma_pagamento`, `pix_copia_cola`, `codigo_barras`, `desconto_motivo`, `created_at`, `updated_at`) VALUES ('3', 'Gabriel Henrique Duarte', '703.456.789-01', '10/2026', '390', '0', '390', 'atrasado', '2026-11-07 00:00:00', NULL, NULL, '00020126580014br.gov.bcb.pix0136financeiro@visionidiomas.com.br520400005303986540390.005802BR5921ESCOLA IDIOMAS VISION6009SAO PAULO62070503PIX999996304', '34191.99999 99999.111111 99999.111111 1 98760000039000', NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50');

DROP TABLE IF EXISTS `avaliacoes`;
CREATE TABLE `avaliacoes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(255) NOT NULL,
  `tipo` VARCHAR(255) NOT NULL,
  `turma_id` BIGINT UNSIGNED NOT NULL,
  `criterios_correcao` TEXT NULL,
  `data_aplicacao` DATE NOT NULL,
  `peso` DECIMAL(10,2) NOT NULL DEFAULT '1',
  `banco_questoes` TEXT NULL,
  `gabarito` TEXT NULL,
  `prazo_final` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_avaliacoes_turma_id_0` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `avaliacoes` (`id`, `titulo`, `tipo`, `turma_id`, `criterios_correcao`, `data_aplicacao`, `peso`, `banco_questoes`, `gabarito`, `prazo_final`, `created_at`, `updated_at`) VALUES ('1', 'Simulado Oficial de Proficiência TOEFL / Cambridge (C1)', 'simulado', '3', 'Matriz CEFR C1: Reading Comprehension, Listening, Use of English e Academic Writing.', '2026-12-04 00:00:00', '3', '1) Choose the option that best completes the sentence: ''Had I known about the conference, I ___ attended.''\n2) According to the audio lecture, what is the primary factor behind urban multilingualism?', '1-B, 2-C, 3-A, 4-D, 5-E', '2026-12-04 18:00:00', '2026-11-27 15:52:50', '2026-11-27 15:52:50');
INSERT INTO `avaliacoes` (`id`, `titulo`, `tipo`, `turma_id`, `criterios_correcao`, `data_aplicacao`, `peso`, `banco_questoes`, `gabarito`, `prazo_final`, `created_at`, `updated_at`) VALUES ('2', 'Avaliação Oral (Speaking) & Listening - Módulo C1', 'prova', '3', 'Pronúncia, fluência comunicativa, repertório lexical e precisão gramatical (CEFR).', '2026-11-22 00:00:00', '7', NULL, NULL, NULL, '2026-11-27 15:52:50', '2026-11-27 15:52:50');

DROP TABLE IF EXISTS `notas`;
CREATE TABLE `notas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `avaliacao_id` BIGINT UNSIGNED NOT NULL,
  `aluno_id` BIGINT UNSIGNED NOT NULL,
  `nota` DECIMAL(10,2) NOT NULL,
  `observacao` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notas_avaliacao_id_aluno_id_unique` (`avaliacao_id`, `aluno_id`),
  CONSTRAINT `fk_notas_aluno_id_0` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notas_avaliacao_id_1` FOREIGN KEY (`avaliacao_id`) REFERENCES `avaliacoes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notas` (`id`, `avaliacao_id`, `aluno_id`, `nota`, `observacao`, `created_at`, `updated_at`) VALUES ('1', '2', '1', '9.2', 'Excelente fluência oral, pronúncia natural e ótimo uso de conectivos acadêmicos.', '2026-11-27 15:52:50', '2026-11-27 15:52:50');

DROP TABLE IF EXISTS `frequencias`;
CREATE TABLE `frequencias` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `turma_id` BIGINT UNSIGNED NOT NULL,
  `aluno_id` BIGINT UNSIGNED NOT NULL,
  `data_aula` DATE NOT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'presente',
  `disciplina` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_frequencias_aluno_id_0` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_frequencias_turma_id_1` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `frequencias` (`id`, `turma_id`, `aluno_id`, `data_aula`, `status`, `disciplina`, `created_at`, `updated_at`) VALUES ('1', '3', '1', '2026-11-26 00:00:00', 'presente', 'Inglês C1 - Speaking & Listening', '2026-11-27 15:52:50', '2026-11-27 15:52:50');
INSERT INTO `frequencias` (`id`, `turma_id`, `aluno_id`, `data_aula`, `status`, `disciplina`, `created_at`, `updated_at`) VALUES ('2', '3', '1', '2026-11-25 00:00:00', 'presente', 'Inglês C1 - Grammar & Writing', '2026-11-27 15:52:50', '2026-11-27 15:52:50');
INSERT INTO `frequencias` (`id`, `turma_id`, `aluno_id`, `data_aula`, `status`, `disciplina`, `created_at`, `updated_at`) VALUES ('3', '3', '1', '2026-11-24 00:00:00', 'presente', 'Inglês C1 - TOEFL Reading Prep', '2026-11-27 15:52:50', '2026-11-27 15:52:50');
INSERT INTO `frequencias` (`id`, `turma_id`, `aluno_id`, `data_aula`, `status`, `disciplina`, `created_at`, `updated_at`) VALUES ('4', '3', '1', '2026-11-23 00:00:00', 'falta', 'Conversation Club', '2026-11-27 15:52:50', '2026-11-27 15:52:50');

DROP TABLE IF EXISTS `aulas`;
CREATE TABLE `aulas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(255) NOT NULL,
  `descricao` TEXT NULL,
  `data_hora` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `turma_id` BIGINT UNSIGNED NULL,
  `professor_id` BIGINT UNSIGNED NULL,
  `professor_substituto_id` BIGINT UNSIGNED NULL,
  `sala` VARCHAR(255) NULL,
  `horario_inicio` TIME NULL,
  `horario_fim` TIME NULL,
  `alteracao_conteudo` TEXT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_aulas_professor_substituto_id_0` FOREIGN KEY (`professor_substituto_id`) REFERENCES `professors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_aulas_professor_id_1` FOREIGN KEY (`professor_id`) REFERENCES `professors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_aulas_turma_id_2` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `aulas` (`id`, `titulo`, `descricao`, `data_hora`, `created_at`, `updated_at`, `turma_id`, `professor_id`, `professor_substituto_id`, `sala`, `horario_inicio`, `horario_fim`, `alteracao_conteudo`) VALUES ('1', 'Inglês C1 - Business Presentations & Speaking Practice', 'Apresentações executivas em inglês, entonação e vocabulário corporativo.', '2026-11-28 00:00:00', '2026-11-27 15:52:50', '2026-11-27 15:52:50', '3', '1', NULL, 'Auditório Cambridge', '19:00:00', '20:40:00', NULL);
INSERT INTO `aulas` (`id`, `titulo`, `descricao`, `data_hora`, `created_at`, `updated_at`, `turma_id`, `professor_id`, `professor_substituto_id`, `sala`, `horario_inicio`, `horario_fim`, `alteracao_conteudo`) VALUES ('2', 'Inglês B1 - Storytelling, Past Tenses & Listening', 'Narrativas no passado simples e contínuo com áudios autênticos.', '2026-11-29 00:00:00', '2026-11-27 15:52:50', '2026-11-27 15:52:50', '2', '2', '1', 'Sala New York 102', '09:30:00', '11:10:00', 'Substituição pontual para cobertura médica da titular (RF-022).');

DROP TABLE IF EXISTS `despesas`;
CREATE TABLE `despesas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo` VARCHAR(255) NOT NULL,
  `descricao` VARCHAR(255) NOT NULL,
  `quantidade` INT NOT NULL DEFAULT '1',
  `valor` DECIMAL(10,2) NOT NULL,
  `fornecedor` VARCHAR(255) NULL,
  `data_registro` DATE NOT NULL,
  `observacoes` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `despesas` (`id`, `tipo`, `descricao`, `quantidade`, `valor`, `fornecedor`, `data_registro`, `observacoes`, `created_at`, `updated_at`) VALUES ('1', 'insumo', 'Compra de 30 headsets com microfone para laboratório de idiomas', '30', '1890', 'AudioTech Equipamentos Educacionais Ltda', '2026-11-22 00:00:00', 'NF-e 89234 para aulas de Listening e simulados TOEFL.', '2026-11-27 15:52:50', '2026-11-27 15:52:50');
INSERT INTO `despesas` (`id`, `tipo`, `descricao`, `quantidade`, `valor`, `fornecedor`, `data_registro`, `observacoes`, `created_at`, `updated_at`) VALUES ('2', 'manutencao', 'Manutenção preventiva das lousas interativas e ar-condicionado das salas', '1', '880', 'ClimaTech & Multimídia Serviços', '2026-11-15 00:00:00', 'Calibração de projetores e higienização das salas London, New York e Paris.', '2026-11-27 15:52:50', '2026-11-27 15:52:50');

DROP TABLE IF EXISTS `simulados`;
CREATE TABLE `simulados` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(255) NOT NULL,
  `descricao` TEXT NULL,
  `data_aplicacao` DATETIME NULL,
  `duracao_minutos` INT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
