-- ========================================
-- BIBLIOTECA DIGITAL - Schema MySQL
-- ========================================

-- CREATE DATABASE IF NOT EXISTS biblioteca_digital
--   CHARACTER SET utf8mb4
--   COLLATE utf8mb4_unicode_ci;

-- USE biblioteca_digital;

-- ----------------------------------------
-- Tabela de Planos
-- ----------------------------------------
CREATE TABLE plans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50) NOT NULL,
  slug VARCHAR(50) NOT NULL UNIQUE,
  limite_livros INT NOT NULL DEFAULT 0 COMMENT '0 = ilimitado',
  download_permitido TINYINT(1) NOT NULL DEFAULT 0,
  prioridade TINYINT(1) NOT NULL DEFAULT 0,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO plans (nome, slug, limite_livros, download_permitido, prioridade, preco) VALUES
('Normal', 'normal', 5, 0, 0, 0.00),
('PRO', 'pro', 50, 1, 0, 19.90),
('PRO MAX', 'pro_max', 0, 1, 1, 39.90);

-- ----------------------------------------
-- Tabela de Usuários
-- ----------------------------------------
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  tipo ENUM('admin','user') NOT NULL DEFAULT 'user',
  plan_id INT NOT NULL DEFAULT 1,
  avatar VARCHAR(255) DEFAULT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (plan_id) REFERENCES plans(id)
) ENGINE=InnoDB;

-- Admin padrão (senha: admin123)
INSERT INTO users (nome, email, senha, tipo, plan_id) VALUES
('Administrador', 'admin@biblioteca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 3);

-- ----------------------------------------
-- Tabela de Categorias
-- ----------------------------------------
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO categories (nome, slug) VALUES
('Ficção', 'ficcao'),
('Tecnologia', 'tecnologia'),
('Ciência', 'ciencia'),
('História', 'historia'),
('Educação', 'educacao');

-- ----------------------------------------
-- Tabela de Livros
-- ----------------------------------------
CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(255) NOT NULL,
  autor VARCHAR(255) NOT NULL,
  descricao TEXT,
  capa VARCHAR(255) DEFAULT NULL,
  arquivo VARCHAR(255) NOT NULL,
  category_id INT DEFAULT NULL,
  plano_minimo ENUM('normal','pro','pro_max') NOT NULL DEFAULT 'normal',
  acessos INT NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------
-- Tabela de Documentos
-- ----------------------------------------
CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  descricao TEXT,
  arquivo VARCHAR(255) NOT NULL,
  tipo_arquivo VARCHAR(50) DEFAULT NULL,
  tamanho BIGINT DEFAULT 0,
  plano_minimo ENUM('normal','pro','pro_max') NOT NULL DEFAULT 'pro',
  downloads INT NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------
-- Tabela de Visualizações
-- ----------------------------------------
CREATE TABLE views (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------
-- Tabela de Downloads
-- ----------------------------------------
CREATE TABLE downloads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  document_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Índices para performance
CREATE INDEX idx_views_user ON views(user_id);
CREATE INDEX idx_views_book ON views(book_id);
CREATE INDEX idx_books_plano ON books(plano_minimo);
CREATE INDEX idx_users_email ON users(email);
