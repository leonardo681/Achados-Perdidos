
-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS fmp_login;
USE fmp_login;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('aluno', 'professor', 'admin') NOT NULL DEFAULT 'aluno',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de categorias
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

-- Tabela de objetos achados/perdidos
CREATE TABLE IF NOT EXISTS itens_achados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_item VARCHAR(100) NOT NULL,
    tipo_item VARCHAR(50) NOT NULL,
    descricao TEXT,
    imagem VARCHAR(255),
    data_hora DATETIME,
    local_sala VARCHAR(100),
    observacao TEXT,
    sala VARCHAR(100),
    periodo VARCHAR(100),
    disciplina VARCHAR(100),
    modelo VARCHAR(100),
    data_hora_detalhe VARCHAR(100),
    status ENUM('Perdido', 'Achado') DEFAULT 'Perdido',
    categoria_id INT DEFAULT NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

-- Inserir usuários de teste
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Aluno Teste', 'aluno@fmp.com', SHA2('aluno123', 256), 'aluno'),
('Funcionario Teste', 'func@fmp.com', SHA2('func123', 256), 'professor'),
('Admin Teste', 'admin@fmp.com', SHA2('admin123', 256), 'admin');
