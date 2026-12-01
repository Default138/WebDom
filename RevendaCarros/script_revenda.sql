/*
  Revenda de Carros - script de criação do banco de dados
  Pode ser executado inteiro pela aba "Importar" ou "SQL" do phpMyAdmin.
*/
CREATE DATABASE IF NOT EXISTS db_revenda CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_revenda;

/* TABELA usuarios (login do sistema) */
CREATE TABLE usuarios (
  id int AUTO_INCREMENT,
  nome varchar(70) NOT NULL,
  login varchar(15) NOT NULL,
  senha varchar(15) NOT NULL,
  img_perfil varchar(100),
  PRIMARY KEY (id)
);
ALTER TABLE usuarios ADD CONSTRAINT uk_usuarios UNIQUE KEY (login);

INSERT INTO usuarios (nome, login, senha) VALUES ('Sr. Administrador', 'admin', 'admin');
INSERT INTO usuarios (nome, login, senha) VALUES ('Sr. Root', 'root', 'root');

/* TABELA marcas */
CREATE TABLE marcas (
  id int AUTO_INCREMENT NOT NULL,
  nome varchar(40) NOT NULL,
  pais varchar(40) NOT NULL,
  CONSTRAINT pk_marcas PRIMARY KEY (id)
);

INSERT INTO marcas (nome, pais) VALUES ('Fiat', 'Itália');           /* 1 */
INSERT INTO marcas (nome, pais) VALUES ('Volkswagen', 'Alemanha');   /* 2 */
INSERT INTO marcas (nome, pais) VALUES ('Chevrolet', 'Estados Unidos'); /* 3 */
INSERT INTO marcas (nome, pais) VALUES ('Toyota', 'Japão');          /* 4 */
INSERT INTO marcas (nome, pais) VALUES ('Honda', 'Japão');           /* 5 */
INSERT INTO marcas (nome, pais) VALUES ('Ford', 'Estados Unidos');   /* 6 */
INSERT INTO marcas (nome, pais) VALUES ('Hyundai', 'Coreia do Sul'); /* 7 */
INSERT INTO marcas (nome, pais) VALUES ('BMW', 'Alemanha');          /* 8 */

/* TABELA modelos */
CREATE TABLE modelos (
  id int AUTO_INCREMENT NOT NULL,
  nome varchar(50) NOT NULL,
  categoria varchar(15) NOT NULL, /* Hatch, Sedan, SUV, Picape, Esportivo */
  id_marca int NOT NULL,
  CONSTRAINT pk_modelos PRIMARY KEY (id)
);
ALTER TABLE modelos ADD CONSTRAINT fk_modelo_marca FOREIGN KEY (id_marca) REFERENCES marcas (id);

INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Mobi', 'Hatch', 1);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Argo', 'Hatch', 1);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Toro', 'Picape', 1);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Gol', 'Hatch', 2);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Polo', 'Hatch', 2);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('T-Cross', 'SUV', 2);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Onix', 'Hatch', 3);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Tracker', 'SUV', 3);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('S10', 'Picape', 3);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Corolla', 'Sedan', 4);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Hilux', 'Picape', 4);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Yaris', 'Hatch', 4);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Civic', 'Sedan', 5);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('HR-V', 'SUV', 5);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Ranger', 'Picape', 6);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Mustang', 'Esportivo', 6);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('HB20', 'Hatch', 7);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('Creta', 'SUV', 7);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('320i', 'Sedan', 8);
INSERT INTO modelos (nome, categoria, id_marca) VALUES ('M2', 'Esportivo', 8);

/* TABELA veiculos */
CREATE TABLE veiculos (
  id int AUTO_INCREMENT NOT NULL,
  placa varchar(7) NOT NULL,
  ano int NOT NULL,
  cor varchar(20) NOT NULL,
  km int NOT NULL,
  preco decimal(12,2) NOT NULL,
  id_modelo int NOT NULL,
  imagem varchar(255), /* nome do arquivo enviado (pasta arquivos) ou link http(s) da imagem */
  CONSTRAINT pk_veiculos PRIMARY KEY (id)
);
ALTER TABLE veiculos ADD CONSTRAINT uk_veiculos_placa UNIQUE KEY (placa);
ALTER TABLE veiculos ADD CONSTRAINT fk_veiculo_modelo FOREIGN KEY (id_modelo) REFERENCES modelos (id);

INSERT INTO veiculos (placa, ano, cor, km, preco, id_modelo) VALUES ('ABC1D23', 2022, 'Vermelho', 28400, 89900.00, 7);
INSERT INTO veiculos (placa, ano, cor, km, preco, id_modelo) VALUES ('BRA2E19', 2021, 'Preto', 41200, 142500.00, 10);
INSERT INTO veiculos (placa, ano, cor, km, preco, id_modelo) VALUES ('FOZ3I45', 2023, 'Branco', 9800, 168900.00, 6);
INSERT INTO veiculos (placa, ano, cor, km, preco, id_modelo) VALUES ('XYZ4A56', 2020, 'Prata', 67300, 74500.00, 17);
INSERT INTO veiculos (placa, ano, cor, km, preco, id_modelo) VALUES ('KLM5B67', 2024, 'Azul', 3200, 289900.00, 11);
INSERT INTO veiculos (placa, ano, cor, km, preco, id_modelo) VALUES ('PRN6C78', 2019, 'Cinza', 88100, 119900.00, 13);
INSERT INTO veiculos (placa, ano, cor, km, preco, id_modelo) VALUES ('IFP7D89', 2023, 'Amarelo', 12500, 699000.00, 16);
INSERT INTO veiculos (placa, ano, cor, km, preco, id_modelo) VALUES ('GTR8F90', 2022, 'Verde', 19700, 485000.00, 20);
