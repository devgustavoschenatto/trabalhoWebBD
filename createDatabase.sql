CREATE DATABASE gestao_estoque
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE gestao_estoque;

CREATE TABLE funcionario (
  codigo VARCHAR(20) PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  cargo VARCHAR(50) NOT NULL
);

CREATE TABLE item (
  codigo VARCHAR(20) PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  referencia VARCHAR(100) NOT NULL,
  quantidade INT NOT NULL DEFAULT 0,
  preco DECIMAL(10,2) NOT NULL
);

CREATE TABLE fornecedor (
  cnpj VARCHAR(14) PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  telefone VARCHAR(20)
);

CREATE TABLE recebimento (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nota_fiscal VARCHAR(20) NOT NULL,
  cnpj_fornecedor VARCHAR(14) NOT NULL,
  codigo_item VARCHAR(20) NOT NULL,
  codigo_funcionario VARCHAR(20) NOT NULL,
  quantidade INT NOT NULL,
  data_recebimento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cnpj_fornecedor) REFERENCES fornecedor(cnpj),
  FOREIGN KEY (codigo_item) REFERENCES item(codigo),
  FOREIGN KEY (codigo_funcionario) REFERENCES funcionario(codigo)
);

CREATE TABLE pedido (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente VARCHAR(100) NOT NULL,
  codigo_item VARCHAR(20) NOT NULL,
  quantidade INT NOT NULL,
  codigo_funcionario VARCHAR(20) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pendente',
  data_pedido DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (codigo_item) REFERENCES item(codigo),
  FOREIGN KEY (codigo_funcionario) REFERENCES funcionario(codigo)
);
