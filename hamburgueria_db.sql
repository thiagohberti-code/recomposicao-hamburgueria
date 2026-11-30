-- =========================================================
-- Brasa & Pão Hamburgueria - criação e população do banco
-- =========================================================

DROP DATABASE IF EXISTS hamburgueria_db;
CREATE DATABASE hamburgueria_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE hamburgueria_db;

-- ---------- usuario ----------
-- senha VARCHAR(255): guarda o HASH gerado pelo password_hash(), não a senha digitada
CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    senha      VARCHAR(255) NOT NULL
);

-- ---------- cliente ----------
CREATE TABLE cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    telefone   VARCHAR(20)  NOT NULL,
    endereco   VARCHAR(150) NOT NULL
);

-- ---------- lanche ----------
CREATE TABLE lanche (
    id_lanche INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(60)  NOT NULL,
    categoria VARCHAR(30)  NOT NULL,
    preco     DECIMAL(6,2) NOT NULL
);

-- ---------- pedido ----------
-- Relação 1:N -> um cliente tem vários pedidos e um lanche aparece em vários pedidos.
-- Por isso as FKs ficam no lado N (pedido).
-- ON DELETE RESTRICT: o banco não deixa excluir cliente/lanche que tem pedido.
CREATE TABLE pedido (
    id_pedido  INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_lanche  INT NOT NULL,
    quantidade INT NOT NULL,
    data_hora  DATETIME NOT NULL,
    status     VARCHAR(20) NOT NULL DEFAULT 'Recebido',
    CONSTRAINT fk_pedido_cliente FOREIGN KEY (id_cliente)
        REFERENCES cliente (id_cliente) ON DELETE RESTRICT,
    CONSTRAINT fk_pedido_lanche FOREIGN KEY (id_lanche)
        REFERENCES lanche (id_lanche) ON DELETE RESTRICT
);

-- =========================================================
-- Dados iniciais (mínimo 3 por tabela)
-- Senhas já criptografadas com password_hash():
--   admin@brasaepao.com  -> admin123
--   maria@brasaepao.com  -> maria123
--   joao@brasaepao.com   -> joao123
-- =========================================================
INSERT INTO usuario (nome, email, senha) VALUES
('Administrador', 'admin@brasaepao.com', '$2y$10$luKMdMWVd6t7hprrnWZQDecnhDGVNWhM05mgEO9JLlzAY9pur0LZa'),
('Maria Atendente', 'maria@brasaepao.com', '$2y$10$tHjkvGrzLY3OzM5vX0.U7eZQt08KzGvvWHR0.uhYnpaHH9DvSbREm'),
('João Caixa', 'joao@brasaepao.com', '$2y$10$1wRtYKEfkrg7eUH5MniHQ.lXgpnENKg0dAum6uy2K/E6S8pk2PAha');

INSERT INTO cliente (nome, telefone, endereco) VALUES
('Ana Souza',     '(51) 99999-1111', 'Rua das Flores, 120 - Centro'),
('Bruno Lima',    '(51) 98888-2222', 'Av. Brasil, 450 - Bairro Novo'),
('Carla Mendes',  '(51) 97777-3333', 'Rua XV de Novembro, 78 - Vila Rica');

INSERT INTO lanche (nome, categoria, preco) VALUES
('X-Brasa',          'Hambúrguer', 32.90),
('Cheddar Bacon',    'Hambúrguer', 36.50),
('Veggie da Casa',   'Vegetariano', 29.90),
('Batata Rústica',   'Acompanhamento', 18.00);

INSERT INTO pedido (id_cliente, id_lanche, quantidade, data_hora, status) VALUES
(1, 1, 2, '2026-11-28 19:10:00', 'Entregue'),
(2, 2, 1, '2026-11-29 20:05:00', 'Saiu para entrega'),
(3, 3, 3, '2026-11-30 12:30:00', 'Em preparo'),
(1, 4, 1, '2026-11-30 12:45:00', 'Recebido');
