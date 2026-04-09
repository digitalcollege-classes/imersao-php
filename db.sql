USE db_name;

CREATE TABLE tb_users (
    id    INT PRIMARY KEY AUTO_INCREMENT,
    nome  VARCHAR(50)  NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- Senhas armazenadas com bcrypt (cost=12) via password_hash() do PHP.
-- Valor original dos seeds: '123'
INSERT INTO tb_users (nome, email, senha)
VALUES ('Chiquim', 'chiquim@email.com', '$2y$12$I9j2G5yk9Sm7FxcG3GNKeOAdQTxNBT4S7pPfxPcLTrRx3EUt/kE8S');

INSERT INTO tb_users (nome, email, senha)
VALUES ('Maria', 'maria@email.com', '$2y$12$SL37UivVw8xjsEyXvOZCTOEXaYnoIaX.Nh3cVHls/8QS7ckhHe9ry');
