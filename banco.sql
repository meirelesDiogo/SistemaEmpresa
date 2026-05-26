CREATE DATABASE Empresa;
Use Empresa;

CREATE TABLE Funcionario(
			Cod_funcionario INT AUTO_INCREMENT Primary Key,
			Nome_funcionario VARCHAR(80),
			Telefone Char(10),
			Endereco VARCHAR(40)
);

CREATE TABLE Dependente(
			Cod_dependente INT AUTO_INCREMENT Primary Key,
			Nome_dependente VARCHAR(80),
			Data_nascimento DATE,	
			Cod_funcionario INT,
FOREIGN KEY (Cod_funcionario) REFERENCES Funcionario(Cod_funcionario)	
);


CREATE TABLE Usuario(
			Nome VARCHAR(100),
			Senha VARCHAR(30)
);
