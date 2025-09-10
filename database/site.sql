CREATE DATABASE IF NOT EXISTS `tcc_topografia`
USE `tcc_topografia`;

-- Tabela de serviços
CREATE TABLE IF NOT EXISTS `servicos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(150) NOT NULL,
  `descricao` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
)

-- Tabela de FAQs
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `pergunta` VARCHAR(255) NOT NULL,
  `resposta` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
)

-- Tabela de feedbacks
CREATE TABLE IF NOT EXISTS `feedbacks` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(120) NOT NULL,
  `email` VARCHAR(180) NULL,
  `mensagem` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
)

-- Dados iniciais (opcionais)
INSERT INTO `servicos` (titulo, descricao, preco) VALUES
('Levantamento Planialtimétrico', 'Levantamento detalhado com curvas de nível.', 1500.00),
('Georreferenciamento', 'Georreferenciamento conforme normas.', 2500.00);

INSERT INTO `faqs` (pergunta, resposta) VALUES
('Qual o prazo médio para um levantamento?', 'Depende da área e complexidade; em média 3 a 7 dias.'),
('Vocês atendem fora da cidade?', 'Sim, mediante orçamento e logística.');
