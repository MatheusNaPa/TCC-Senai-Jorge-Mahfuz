-- BirlaCar - estrutura e dados ficticios de demonstracao
-- ATENCAO: este script apaga e recria o banco birlaCar. Use apenas em ambiente local/de testes.
-- Os usuarios, documentos e senhas abaixo sao exemplos academicos, nao dados reais.

DROP DATABASE IF EXISTS birlaCar;
CREATE DATABASE birlaCar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE birlaCar;
 
-- Tabela: tipo_usuario (para armazenar os tipos de usuário)
CREATE TABLE tipo_usuario (
    id_tipo_usuario INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(50) NOT NULL UNIQUE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
-- Inserir tipos de usuários
INSERT INTO tipo_usuario (tipo) VALUES ('cliente');
INSERT INTO tipo_usuario (tipo) VALUES ('prestador');
INSERT INTO tipo_usuario (tipo) VALUES ('empresa');
INSERT INTO tipo_usuario (tipo) VALUES ('administrador');

-- Tabela: genero (para armazenar os gêneros)
CREATE TABLE genero (
    id_genero INT AUTO_INCREMENT PRIMARY KEY,
    genero VARCHAR(50) NOT NULL UNIQUE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
-- Inserir gêneros
INSERT INTO genero (genero) VALUES ('Masculino');
INSERT INTO genero (genero) VALUES ('Feminino');
INSERT INTO genero (genero) VALUES ('Outro');
 
-- Tabela: usuario
CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    data_nasc DATE,
    id_genero INT,
    id_tipo_usuario INT NOT NULL,
    status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_genero) REFERENCES genero(id_genero),
    FOREIGN KEY (id_tipo_usuario) REFERENCES tipo_usuario(id_tipo_usuario)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
-- Tabela: endereco
CREATE TABLE endereco (
    id_endereco INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    rua VARCHAR(100),
    numero VARCHAR(10),
    complemento VARCHAR(50),
    bairro VARCHAR(50),
    cidade VARCHAR(50),
    estado CHAR(2),
    cep VARCHAR(10),
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
-- Tabela: administrador
CREATE TABLE administrador (
    id_administrador INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    status_acao ENUM('sem acesso', 'autorizado', 'inativo') DEFAULT 'sem acesso',
    data_autorizacao DATETIME,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
-- Tabela: cliente
CREATE TABLE cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    cpf VARCHAR(18) NOT NULL UNIQUE,
    id_usuario INT NOT NULL UNIQUE,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
);
 
-- Tabela: veiculo
CREATE TABLE veiculo (
    id_veiculo INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    marca VARCHAR(50),
    modelo VARCHAR(50),
    ano YEAR,
    placa VARCHAR(10) UNIQUE,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
-- Tabela: tipo_servico
CREATE TABLE tipo_servico (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL UNIQUE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
-- Tabela: prestador
CREATE TABLE prestador (
    id_prestador INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    cnpj VARCHAR(18) NOT NULL UNIQUE,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
 -- Tabela de relacionamento para serviços do prestador
CREATE TABLE prestador_servico (
    id_prestador_servico INT AUTO_INCREMENT PRIMARY KEY,
    id_prestador INT NOT NULL,
    id_tipo INT NOT NULL,
    descricao_servico TEXT NOT NULL,
    valor_servico DECIMAL(10,2) NOT NULL,
    tempo_estimado INT NOT NULL,
    CONSTRAINT uc_prestador_tipo UNIQUE (id_prestador, id_tipo), 
    FOREIGN KEY (id_prestador) REFERENCES prestador(id_prestador),
    FOREIGN KEY (id_tipo) REFERENCES tipo_servico(id_tipo)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

 CREATE TABLE avaliacao_usuario (
    id_avaliacao INT AUTO_INCREMENT PRIMARY KEY,
    id_avaliador INT NOT NULL,  -- usuário que fez a avaliação
    id_avaliado INT NOT NULL,   -- usuário que foi avaliado
    nota INT NOT NULL CHECK (nota BETWEEN 1 AND 5),
    comentario TEXT,
    data_avaliacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_avaliador) REFERENCES usuario(id_usuario),
    FOREIGN KEY (id_avaliado) REFERENCES usuario(id_usuario),
    CONSTRAINT uc_avaliador_avaliado UNIQUE (id_avaliador, id_avaliado)  -- impede avaliações duplicadas do mesmo usuário
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

/*
SELECT 
    u.nome_completo AS usuario_avaliado,
    AVG(a.nota) AS media_nota,
    COUNT(a.id_avaliacao) AS total_avaliacoes
FROM 
    avaliacao_usuario a
JOIN 
    usuario u ON a.id_avaliado = u.id_usuario
GROUP BY 
    a.id_avaliado;
*/

-- Inserir administradores
INSERT INTO usuario (nome_completo, email, senha, telefone, id_tipo_usuario, status, data_nasc, id_genero)
VALUES
('Heitor Adm', 'heitoradm@birla.com', 'adm123', '(11) 98765-4321', 4, 'ativo', '2000-02-02', 1),
('Ryan Adm', 'ryanadm@birla.com', 'adm123', '(11) 98765-4321', 4, 'ativo', '2000-02-02', 1),
('José Adm', 'joseadm@birla.com', 'adm123', '(11) 98765-4321', 4, 'ativo', '2000-02-02', 1),
('André Adm', 'andreadm@birla.com', 'adm123', '(11) 98765-4321', 4, 'ativo', '2000-02-02', 1),
('Matheus Adm', 'matheusadm@birla.com', 'adm123', '(11) 98765-4321', 4, 'ativo', '2000-02-02', 1);
 
UPDATE `usuario` SET `senha` = '$2y$10$pxOAR.GpjMJoAIQSiSH0hOfnWESSr0rhr9rMsbDA2/0ONbdNh.fg.' WHERE `usuario`.`id_tipo_usuario` = 4;

INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
( 1, 'Rua Central', '100', 'Apto 202', 'Centro', 'São Paulo', 'SP','01010-000'),
( 2, 'Rua Central', '100', 'Apto 202', 'Centro', 'São Paulo', 'SP','01010-000'),
( 3, 'Rua Central', '100', 'Apto 202', 'Centro', 'São Paulo', 'SP','01010-000'),
( 4, 'Rua Central', '100', 'Apto 202', 'Centro', 'São Paulo', 'SP','01010-000'),
( 5, 'Rua Central', '100', 'Apto 202', 'Centro', 'São Paulo', 'SP','01010-000');

-- Inserir administradores, com status inicial 'sem acesso'
INSERT INTO administrador (id_usuario, status_acao)
VALUES
(1, 'autorizado'),
(2, 'autorizado'),
(3, 'autorizado'),
(4, 'autorizado'),
(5, 'autorizado');
 
-- INSERINDO TIPOS DE SERVIÇO PARA PRESTADORES
INSERT INTO tipo_servico (nome) VALUES
('Troca de Pneu'),
('Guincho'),
('Pane Seca'),
('Bateria'),
('Chaveiro'),
('Lavagem');
 

/* 
================================================================================================================================
Inserção de Prestadores
================================================================================================================================
*/

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('Carlos Silva', 'carlossilva@prestador.com', 'senha123', '(11) 98765-432', '1985-07-15', 1, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '12.345.678/0001-90', 'Serviço de guincho rápido em SP', 2, 150.00, 60 );
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
( @prestador_id, 'Rua das Flores', '101', 'n/a', 'Jardim Paulista', 'São Paulo', 'SP', '01020-000');

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('Lucas Oliveira', 'lucasoliveira@prestador.com', 'senha123', '(11) 98765-4322', '1990-01-22', 1, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '12.345.678/0011-90', 'Especialista em troca de pneus e atendimento rápido', 1, 80.00, 30);
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
(@prestador_id, 'Rua dos Lírios', '102', 'n/a', 'Vila Progresso', 'São Paulo', 'SP', '01030-000');

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('Mateus Costa', 'mateuscosta@prestador.com', 'senha123', '(11) 98765-4323', '1988-03-09', 1, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '12.345.678/0001-99', 'Atendimento de pane seca e emergência', 3, 100.00, 40);
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
(@prestador_id, 'Avenida do Sol', '103', 'n/a', 'Vila Nova', 'São Paulo', 'SP', '01040-000');

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('Ricardo Almeida', 'ricardoalmeida@prestador.com', 'senha123', '(11) 98765-4324', '1992-06-25', 1, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '12.345.678/0012-33', 'Troca e recarga de baterias automotiva', 4, 180.00, 45);
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
(@prestador_id, 'Rua da Paz', '104', 'n/a', 'Centro', 'São Paulo', 'SP', '01050-000');

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('Felipe Santos', 'felipesantos@prestador.com', 'senha123', '(11) 98765-4325', '1989-11-14', 1, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '12.345.678/0012-34', 'Serviços de chaveiro para carros', 5, 120.00, 30);
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
(@prestador_id, 'Rua das Acácias', '105', 'n/a', 'Jardim das Flores', 'São Paulo', 'SP', '01060-000');

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('Gabriel Pereira', 'gabrielpereira@prestador.com', 'senha123', '(11) 98765-4326', '1995-04-20', 1, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '678.901.234/0012-55', 'Lava-rápido com lavagem ecológica e detalhamento', 6, 70.00, 35);
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
(@prestador_id, 'Rua dos Jasmins', '106', 'n/a', 'Vila Verde', 'São Paulo', 'SP', '01070-000');

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('Maria Martins', 'mariamartins@prestador.com', 'senha123', '(11) 98765-4327', '1993-08-10', 2, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '33.567.890/0001-77', 'Guincho especializado para veículos de passeio e motos', 2, 160.00, 50);
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
(@prestador_id, 'Avenida do Horizonte', '107', 'n/a', 'Vila Brasil', 'São Paulo',  'SP', '01080-000');

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('Thiago Souza', 'thiagosouza@prestador.com', 'senha123', '(11) 98765-4328', '1994-12-05', 1, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '890.123.456/0001-77', 'Recarga e troca de baterias residenciais e automotivas', 4, 200.00, 50);
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
(@prestador_id, 'Rua dos Girassóis', '108', 'n/a', 'Parque Novo', 'São Paulo', 'SP', '01090-000');

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('Juliana Lima', 'julianalima@prestador.com', 'senha123', '(11) 98765-4329', '1991-09-30', 2, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '44.678.901/0001-66', 'Especialista em abertura de veículos trancados', 5, 130.00, 30);
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
(@prestador_id, 'Rua da Liberdade', '109', 'n/a', 'Bela Vista', 'São Paulo', 'SP', '01100-000');

INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES
('André Rocha', 'andrerocha@prestador.com', 'senha123', '(11) 98765-4330', '1991-09-30', 1, 2, 'ativo');
SET @prestador_id = LAST_INSERT_ID();
INSERT INTO prestador (id_usuario, cnpj, descricao_servico, id_tipo, valor_servico, tempo_estimado)
VALUES
(@prestador_id, '012.345.678/0001-66', 'Atendimento emergencial para troca de pneus em SP', 1, 90.00, 35);
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES
(@prestador_id, 'Rua do Vento', '110', 'n/a', 'Vila Paulista', 'São Paulo', 'SP', '01110-000');

-- Atualizar senhas para versões hash
UPDATE `usuario` SET `senha` = '$2y$10$8AynkMruEEw6zQYSA8VNs.dUcX3mEwq4t29WGHY7jSriP7tps.YDC' WHERE `usuario`.`id_tipo_usuario` = 2;

-- associar prestadores a múltiplos tipos de serviço
INSERT INTO prestador_servico (id_prestador, id_tipo) 
VALUES 
(1, 2),
(2, 1),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 2),
(8, 4),
(9, 5),
(10, 1);

/* 
================================================================================================================================
Inserção de Clientes
================================================================================================================================
*/

-- Carlos Silva
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES('Carlos Silva', 'carlossilva@cliente.com', 'senha123', '(11) 98765-4321', '1985-07-15', 1, 1,'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '123.456.789-00');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES(@usuario_id,'Rua das Flores', '101', 'n/a', 'Jardim Paulista', 'São Paulo', 'SP','01020-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Toyota', 'Corolla', 2020, 'ABC-1234');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 5, 'Guincho chegou rápido e foi muito educado.'),
(@usuario_id, 7, 4, 'Troca de pneu foi boa, só achei um pouco demorado.'),
(@usuario_id, 8, 3, 'Atendimento ok, mas poderiam melhorar a comunicação.'),
(@usuario_id, 9, 4, 'Serviço confiável, mas o preço poderia ser menor.'),
(@usuario_id, 10, 5, 'Excelente, resolveram meu problema em poucos minutos.'),
(@usuario_id, 11, 2, 'Demoraram bastante para chegar até o local.'),
(@usuario_id, 12, 5, 'Muito profissional e rápido, recomendo.'),
(@usuario_id, 13, 3, 'Consegui resolver, mas a equipe parecia despreparada.'),
(@usuario_id, 14, 4, 'Bom atendimento, explicaram tudo direitinho.'),
(@usuario_id, 15, 5, 'Perfeito, serviço de primeira qualidade.');

-- Lucas Oliveira 
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES('Lucas Oliveira', 'lucasoliveira@cliente.com', 'senha123', '(11) 98765-4322', '1990-01-22', 1, 1, 'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '234.555.678-99');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado,cep)
VALUES(@usuario_id,'Rua dos Lírios', '102', 'n/a', 'Vila Progresso', 'São Paulo', 'SP','01030-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Honda', 'Civic', 2019, 'XYZ-5678');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 5, 'Atendimento excelente, super recomendo.'),
(@usuario_id, 7, 4, 'Serviço rápido, mas faltou simpatia no atendimento.'),
(@usuario_id, 8, 3, 'Chegaram, mas demoraram além do esperado.'),
(@usuario_id, 9, 5, 'Equipe atenciosa e bem preparada.'),
(@usuario_id, 10, 2, 'Não gostei do atendimento, pouca atenção ao cliente.'),
(@usuario_id, 11, 4, 'Trocaram meu pneu em pouco tempo, gostei.'),
(@usuario_id, 12, 5, 'Excelente atendimento, tudo perfeito.'),
(@usuario_id, 13, 3, 'Ok, mas poderia ter sido mais rápido.'),
(@usuario_id, 14, 4, 'Bom trabalho, mas poderia melhorar no suporte.'),
(@usuario_id, 15, 5, 'Fantástico, melhor experiência até agora.');

-- Mateus Costa
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES ('Mateus Costa', 'mateuscosta@cliente.com', 'senha123', '(11) 98765-4323', '1988-03-09', 1, 1, 'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '345.678.901-22');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES (@usuario_id, 'Avenida do Sol', '103', 'n/a', 'Vila Nova', 'São Paulo', 'SP', '01040-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Chevrolet', 'Onix', 2021, 'DEF-2345');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 5, 'Equipe eficiente e muito educada.'),
(@usuario_id, 7, 4, 'Serviço realizado conforme esperado.'),
(@usuario_id, 8, 3, 'Atendimento razoável, mas precisa melhorar.'),
(@usuario_id, 9, 5, 'Excelente suporte, recomendo.'),
(@usuario_id, 10, 2, 'Não fiquei satisfeito com a demora.'),
(@usuario_id, 11, 4, 'Bom trabalho, resolveram bem.'),
(@usuario_id, 12, 5, 'Atendimento muito bom e ágil.'),
(@usuario_id, 13, 3, 'Achei o atendimento meio frio.'),
(@usuario_id, 14, 4, 'Serviço de qualidade, gostei.'),
(@usuario_id, 15, 5, 'Rápido, confiável e eficiente.');

-- Ricardo Almeida
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES ('Ricardo Almeida', 'ricardoalmeida@cliente.com', 'senha123', '(11) 98765-4324', '1992-06-25', 1, 1, 'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '456.789.222-13');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES (@usuario_id, 'Rua da Paz', '104', 'n/a', 'Centro', 'São Paulo', 'SP', '01050-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Ford', 'Fiesta', 2020, 'GHI-3456');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 5, 'Serviço nota 10, recomendo.'),
(@usuario_id, 7, 4, 'Atendimento bom, mas poderia ser mais rápido.'),
(@usuario_id, 8, 3, 'Achei mediano, nada demais.'),
(@usuario_id, 9, 5, 'Perfeito, equipe excelente.'),
(@usuario_id, 10, 2, 'Não cumpriram o horário prometido.'),
(@usuario_id, 11, 4, 'Foi tudo certo, atendimento bom.'),
(@usuario_id, 12, 5, 'Muito atenciosos e eficientes.'),
(@usuario_id, 13, 3, 'Ok, mas poderiam ser mais simpáticos.'),
(@usuario_id, 14, 4, 'Bom atendimento, nada a reclamar.'),
(@usuario_id, 15, 5, 'Muito bom, tudo funcionou como deveria.');

-- Felipe Santos
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES ('Felipe Santos', 'felipesantos@cliente.com', 'senha123', '(11) 98765-4325', '1989-11-14', 1, 1, 'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '567.890.123-44');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES (@usuario_id, 'Rua das Acácias', '105', 'n/a', 'Jardim das Flores', 'São Paulo', 'SP', '01060-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Fiat', 'Palio', 2018, 'JKL-4567');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 5, 'Equipe muito rápida, fiquei impressionado.'),
(@usuario_id, 7, 4, 'Serviço bom, mas atendimento seco.'),
(@usuario_id, 8, 3, 'Atendimento razoável, demoraram um pouco.'),
(@usuario_id, 9, 5, 'Excelente, resolveram de imediato.'),
(@usuario_id, 10, 2, 'Demoraram demais para aparecer.'),
(@usuario_id, 11, 4, 'Gostei do resultado, recomendo.'),
(@usuario_id, 12, 5, 'Muito bom, serviço impecável.'),
(@usuario_id, 13, 3, 'Nada demais, apenas razoável.'),
(@usuario_id, 14, 4, 'Serviço correto e bem feito.'),
(@usuario_id, 15, 5, 'Melhor atendimento que já tive.');

-- Gabriel Pereira
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES ('Gabriel Pereira', 'gabrielpereira@cliente.com', 'senha123', '(11) 98765-4326', '1995-04-20', 1, 1, 'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '678.998.234-55');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES (@usuario_id, 'Rua dos Jasmins', '106', 'n/a', 'Vila Verde', 'São Paulo', 'SP', '01070-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Volkswagen', 'Gol', 2022, 'MNO-5678');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 5, 'Atendimento de primeira linha.'),
(@usuario_id, 7, 4, 'Gostei, serviço eficiente.'),
(@usuario_id, 8, 3, 'Atendimento morno, precisa melhorar.'),
(@usuario_id, 9, 5, 'Muito bom, resolveram rápido.'),
(@usuario_id, 10, 2, 'Decepcionante, não cumpriram prazo.'),
(@usuario_id, 11, 4, 'Serviço bom, recomendo.'),
(@usuario_id, 12, 5, 'Equipe fantástica, ótimo trabalho.'),
(@usuario_id, 13, 3, 'Achei o serviço apenas razoável.'),
(@usuario_id, 14, 4, 'Bom atendimento, cumpriram bem.'),
(@usuario_id, 15, 5, 'Perfeito, nota máxima.');

-- Maria Martins
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES ('Maria Martins', 'mariamartins@cliente.com', 'senha123', '(11) 98765-4327', '1993-08-10', 2, 1, 'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '789.012.345-66');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES (@usuario_id, 'Avenida do Horizonte', '107', 'n/a', 'Vila Brasil', 'São Paulo', 'SP', '01080-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Hyundai', 'HB20', 2021, 'PQR-6789');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 5, 'Rápido, prático e eficiente.'),
(@usuario_id, 7, 4, 'Serviço correto, mas caro.'),
(@usuario_id, 8, 3, 'Achei que poderiam ser mais rápidos.'),
(@usuario_id, 9, 5, 'Excelente experiência, recomendo muito.'),
(@usuario_id, 10, 2, 'Atendimento fraco, demoraram muito.'),
(@usuario_id, 11, 4, 'Bom trabalho, resolveram bem meu problema.'),
(@usuario_id, 12, 5, 'Equipe muito simpática e eficiente.'),
(@usuario_id, 13, 3, 'Serviço razoável, mas nada demais.'),
(@usuario_id, 14, 4, 'Gostei, tudo certo.'),
(@usuario_id, 15, 5, 'Excelente, recomendo sem dúvidas.');

-- Thiago Souza
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES ('Thiago Souza', 'thiagosouza@cliente.com', 'senha123', '(11) 98765-4328', '1994-12-05', 1, 1, 'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '890.122.454-76');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES (@usuario_id, 'Rua dos Girassóis', '108', 'n/a', 'Parque Novo', 'São Paulo', 'SP', '01090-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Nissan', 'Kicks', 2020, 'STU-7890');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 4, 'Atendimento correto, resolveram meu problema.'),
(@usuario_id, 7, 5, 'Muito rápido, excelente serviço.'),
(@usuario_id, 8, 3, 'Demorou, mas resolveram.'),
(@usuario_id, 9, 2, 'Equipe parecia confusa e sem organização.'),
(@usuario_id, 10, 5, 'Ótimo atendimento, recomendo muito.'),
(@usuario_id, 11, 4, 'Serviço bom, mas não excelente.'),
(@usuario_id, 12, 5, 'Muito educados, nota máxima.'),
(@usuario_id, 13, 3, 'Atrasaram bastante, mas conseguiram resolver.'),
(@usuario_id, 14, 4, 'Bom serviço, sem problemas.'),
(@usuario_id, 15, 5, 'Excelente, muito acima da média.');

-- Juliana Lima
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES ('Juliana Lima', 'julianalima@cliente.com', 'senha123', '(11) 98765-4329', '1991-09-30', 2, 1, 'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '234.567.890-12');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES (@usuario_id, 'Rua da Liberdade', '109', 'n/a', 'Bela Vista', 'São Paulo', 'SP', '01100-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Peugeot', '208', 2022, 'VWX-8901');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 5, 'Guincho chegou em tempo recorde, ótimo.'),
(@usuario_id, 7, 4, 'Serviço feito direitinho, gostei.'),
(@usuario_id, 8, 3, 'Ok, mas achei caro pelo que foi feito.'),
(@usuario_id, 9, 5, 'Super recomendo, atendimento impecável.'),
(@usuario_id, 10, 2, 'Não gostei, muita demora e pouca comunicação.'),
(@usuario_id, 11, 5, 'Equipe preparada, serviço excelente.'),
(@usuario_id, 12, 4, 'Razoável, mas cumpriram o que prometeram.'),
(@usuario_id, 13, 3, 'Atendimento deixou a desejar.'),
(@usuario_id, 14, 4, 'Bom, mas pode melhorar em agilidade.'),
(@usuario_id, 15, 5, 'Top, gostei muito do serviço.');

-- André Rocha
INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario, status)
VALUES ('André Rocha', 'andrerocha@cliente.com', 'senha123', '(11) 98765-4330', '1987-02-18', 1, 1, 'ativo');
SET @usuario_id = LAST_INSERT_ID();
INSERT INTO cliente (id_usuario, cpf)
VALUES (@usuario_id, '123.321.448-92');
SET @cliente_id = LAST_INSERT_ID();
INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep)
VALUES (@usuario_id, 'Rua do Vento', '110', 'n/a', 'Vila Paulista', 'São Paulo', 'SP', '01110-000');
INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa)
VALUES (@cliente_id, 'Renault', 'Sandero', 2019, 'XYZ-1234');
INSERT INTO avaliacao_usuario(id_avaliador, id_avaliado, nota, comentario) VALUES
(@usuario_id, 6, 5, 'Atendimento rápido e muito prestativo.'),
(@usuario_id, 7, 4, 'Gostei do serviço, mas poderiam ser mais ágeis.'),
(@usuario_id, 8, 3, 'Foi resolvido, mas achei caro pelo que fieram.'),
(@usuario_id, 9, 5, 'Equipe excelente, serviço impecável.'),
(@usuario_id, 10, 2, 'Não fiquei satisfeito, demoraram demais.'),
(@usuario_id, 11, 4, 'Serviço bom, resolveram sem complicação.'),
(@usuario_id, 12, 5, 'Ótima experiência, muito profissionais.'),
(@usuario_id, 13, 3, 'Atendimento razoável, pode melhorar.'),
(@usuario_id, 14, 4, 'Gostei bastante, recomendo o serviço.'),
(@usuario_id, 15, 5, 'Excelente atendimento, superou expectativas.');

-- Atualizar senhas para versões hash
UPDATE `usuario` SET `senha` = '$2y$10$8AynkMruEEw6zQYSA8VNs.dUcX3mEwq4t29WGHY7jSriP7tps.YDC' WHERE `usuario`.`id_tipo_usuario` = 1;


CREATE TABLE servicos (
    id_servico INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_veiculo INT NOT NULL,
    id_prestador INT,
    id_tipo INT NOT NULL,
    id_endereco INT NOT NULL,
    valor_servico_final DECIMAL(10,2),
    descricao_servico_cliente TEXT,
    imagem_solicitacao TEXT,
    descricao_servico_prestador TEXT,
    imagem_realizado TEXT,
    liberacao_servico BOOLEAN DEFAULT FALSE,
    status_servico ENUM('pendente', 'aceito', 'em andamento', 'finalizado', 'cancelado', 'recusado') DEFAULT 'pendente',
    data_solicitacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_realizacao DATETIME,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    FOREIGN KEY (id_veiculo) REFERENCES veiculo(id_veiculo),
    FOREIGN KEY (id_prestador) REFERENCES prestador(id_prestador),
    FOREIGN KEY (id_tipo) REFERENCES tipo_servico(id_tipo),
    FOREIGN KEY (id_endereco) REFERENCES endereco(id_endereco)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE imagem_servico (
    id_imagem INT AUTO_INCREMENT PRIMARY KEY,
    id_servico INT NOT NULL,
    tipo_imagem ENUM('solicitacao', 'realizado') NOT NULL,
    imagem_url TEXT NOT NULL,
    FOREIGN KEY (id_servico) REFERENCES servicos(id_servico)
);

CREATE TABLE veiculos_servico (
    id_veiculo_servico INT AUTO_INCREMENT PRIMARY KEY,
    id_servico INT NOT NULL,
    id_veiculo INT NOT NULL,
    FOREIGN KEY (id_servico) REFERENCES servicos(id_servico),
    FOREIGN KEY (id_veiculo) REFERENCES veiculo(id_veiculo)
);

CREATE TABLE pagamento_servico (
    id_pagamento INT AUTO_INCREMENT PRIMARY KEY,
    id_servico INT NOT NULL UNIQUE,
    valor_pago DECIMAL(10,2) NOT NULL,
    valor_comissao DECIMAL(10,2) NOT NULL,
    valor_repasse DECIMAL(10,2) NOT NULL,
    status_pagamento ENUM('pendente', 'pago', 'reembolsado') DEFAULT 'pendente',
    status_repasse ENUM('pendente', 'efetuado') DEFAULT 'pendente',
    metodo_pagamento VARCHAR(50),
    data_pagamento DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_repasse DATETIME,
    FOREIGN KEY (id_servico) REFERENCES servicos(id_servico)
);

/*
-- Tabela auxiliar: log_atendimento
CREATE TABLE log_atendimento (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    tipo_acao VARCHAR(100),
    descricao TEXT,
    data_acao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Tabela auxiliar: chat
CREATE TABLE chat (
    id_chat INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    id_prestador INT,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    FOREIGN KEY (id_prestador) REFERENCES prestador(id_prestador)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Tabela auxiliar: mensagem
CREATE TABLE mensagem (
    id_mensagem INT AUTO_INCREMENT PRIMARY KEY,
    id_chat INT NOT NULL,
    id_usuario INT NOT NULL,
    conteudo TEXT,
    data_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_chat) REFERENCES chat(id_chat),
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Tabela auxiliar: notificacao
CREATE TABLE notificacao (
    id_notificacao INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    titulo VARCHAR(100),
    mensagem TEXT,
    lido BOOLEAN DEFAULT FALSE,
    data_notificacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
*/