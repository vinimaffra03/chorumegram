-- Remove o banco de dados se ele já existir, para evitar erros
DROP DATABASE IF EXISTS turismo_db;

-- Cria o banco de dados com o nome correto e o conjunto de caracteres recomendado
CREATE DATABASE turismo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Seleciona o banco de dados recém-criado para os próximos comandos
USE turismo_db;

-- Cria a tabela 'pontos' com a sintaxe correta para MySQL/MariaDB
CREATE TABLE pontos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    latitude DECIMAL(10, 6),
    longitude DECIMAL(10, 6)
);
