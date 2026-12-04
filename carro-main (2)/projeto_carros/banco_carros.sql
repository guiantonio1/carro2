-- Script de criação da base de dados do projeto Carros
CREATE DATABASE IF NOT EXISTS banco_carros
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE banco_carros;

CREATE TABLE IF NOT EXISTS carros (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    marca  VARCHAR(50)   NOT NULL,
    modelo VARCHAR(50)   NOT NULL,
    ano    INT           NOT NULL,
    cor    VARCHAR(30)   NOT NULL,
    placa  VARCHAR(10)   NOT NULL UNIQUE,
    preco  DECIMAL(12,2) NOT NULL
);
