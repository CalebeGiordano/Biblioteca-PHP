-- ============================================================
-- Sistema de Gerenciamento de Biblioteca
-- Script SQL completo para criação do banco de dados
-- ============================================================

-- Cria o banco de dados (se não existir)
CREATE DATABASE IF NOT EXISTS biblioteca
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE biblioteca;

-- ============================================================
-- Tabela: usuarios
-- Armazena os usuários do sistema
-- ============================================================
DROP TABLE IF EXISTS livros;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: livros
-- Armazena o acervo da biblioteca
-- ============================================================
CREATE TABLE livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    ano_publicacao INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_titulo (titulo),
    INDEX idx_autor (autor),
    INDEX idx_categoria (categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Usuários de exemplo
-- Senha padrão para todos: admin123
-- Hash gerado com password_hash('admin123', PASSWORD_DEFAULT)
-- ============================================================
INSERT INTO usuarios (nome, email, senha) VALUES
('Administrador', 'admin@biblioteca.com', '$2y$10$k13rB1cFKRLFg2l56/3PH.xMlh6i0Gc7gaGQo4I9BLyGnFYS6t17m'),
('Maria Silva', 'maria@email.com', '$2y$10$k13rB1cFKRLFg2l56/3PH.xMlh6i0Gc7gaGQo4I9BLyGnFYS6t17m'),
('João Santos', 'joao@email.com', '$2y$10$k13rB1cFKRLFg2l56/3PH.xMlh6i0Gc7gaGQo4I9BLyGnFYS6t17m');

-- ============================================================
-- Livros de exemplo (15 registros)
-- ============================================================
INSERT INTO livros (titulo, autor, categoria, ano_publicacao, quantidade) VALUES
('Dom Casmurro', 'Machado de Assis', 'Literatura Brasileira', 1899, 5),
('O Cortiço', 'Aluísio Azevedo', 'Literatura Brasileira', 1890, 3),
('1984', 'George Orwell', 'Ficção Científica', 1949, 8),
('O Senhor dos Anéis', 'J.R.R. Tolkien', 'Fantasia', 1954, 6),
('Clean Code', 'Robert C. Martin', 'Tecnologia', 2008, 4),
('Introdução à Programação com Python', 'Nilo Ney Coutinho', 'Tecnologia', 2019, 10),
('A Revolução dos Bichos', 'George Orwell', 'Ficção', 1945, 7),
('Memórias Póstumas de Brás Cubas', 'Machado de Assis', 'Literatura Brasileira', 1881, 4),
('O Pequeno Príncipe', 'Antoine de Saint-Exupéry', 'Infantil', 1943, 12),
('Código Limpo', 'Robert C. Martin', 'Tecnologia', 2009, 3),
('Harry Potter e a Pedra Filosofal', 'J.K. Rowling', 'Fantasia', 1997, 9),
('A Metamorfose', 'Franz Kafka', 'Literatura Estrangeira', 1915, 2),
('Sapiens', 'Yuval Noah Harari', 'História', 2011, 5),
('O Alquimista', 'Paulo Coelho', 'Literatura Brasileira', 1988, 6),
('Fundamentos de PHP', 'Autor Acadêmico', 'Tecnologia', 2020, 8),
('Design Patterns', 'Erich Gamma', 'Tecnologia', 1994, 3),
('Grande Sertão: Veredas', 'João Guimarães Rosa', 'Literatura Brasileira', 1956, 2);
