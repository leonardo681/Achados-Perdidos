
CREATE DATABASE fmp_login;

USE fmp_login;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('aluno', 'professor', 'admin') NOT NULL DEFAULT 'aluno',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    foto VARCHAR(255),
    nome_item VARCHAR(100),
    sala VARCHAR(50),
    periodo VARCHAR(50),
    disciplina VARCHAR(100),
    local VARCHAR(100),
    modelo_marca VARCHAR(100),
    horario_data VARCHAR(100),
    descricao TEXT
);

INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Aluno Teste', 'aluno@fmp.com', SHA2('aluno123', 256), 'aluno'),
('Funcionario Teste', 'func@fmp.com', SHA2('func123', 256), 'professor'),
('Admin Teste', 'admin@fmp.com', SHA2('admin123', 256), 'admin');
