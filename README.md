# Sistema Empresarial — Gestão de Funcionários e Dependentes

Sistema web desenvolvido para gerenciamento de funcionários e seus dependentes em ambiente empresarial. O projeto permite cadastrar funcionários, registrar dependentes vinculados e consultar informações cadastradas.

O sistema foi construído utilizando PHP, MySQL e mysqli, aplicando relacionamento entre tabelas e operações de cadastro e consulta.

---

## Demonstração

Funcionalidades disponíveis:

- Cadastro de funcionários
- Cadastro de dependentes
- Vinculação de dependentes ao funcionário
- Consulta de funcionários
- Exibição dos dependentes relacionados
- Sistema de usuários
- Interface web responsiva
- Integração com banco de dados MySQL

---

## Tecnologias Utilizadas

- HTML5
- CSS3
- PHP
- MySQL
- mysqli
- XAMPP

---

## Estrutura do Projeto

```txt
Projeto/
│
├── index.php              # Tela inicial
├── funcionario.php        # Cadastro de funcionários
├── dependente.php         # Cadastro de dependentes
├── consulta.php           # Consulta de funcionários
├── conexao.php            # Conexão com banco
├── style.css              # Estilização
└── README.md
```

---

## Modelagem do Banco de Dados

Banco utilizado:

```sql
Empresa
```

### Tabela: Funcionario

| Campo | Tipo |
|---|---|
| Cod_funcionario | INT |
| Nome_funcionario | VARCHAR(80) |
| Telefone | CHAR(10) |
| Endereco | VARCHAR(40) |

---

### Tabela: Dependente

| Campo | Tipo |
|---|---|
| Cod_dependente | INT |
| Nome_dependente | VARCHAR(80) |
| Data_nascimento | DATE |
| Cod_funcionario | INT |

---

### Tabela: Usuario

| Campo | Tipo |
|---|---|
| Nome | VARCHAR(100) |
| Senha | VARCHAR(30) |

---

## Relacionamento

O sistema utiliza o relacionamento:

**Funcionário (1) → (N) Dependentes**

Um funcionário pode possuir vários dependentes vinculados.

---

## Script SQL

Criação inicial do banco:

```sql
CREATE DATABASE Empresa;
USE Empresa;
```

Após isso execute as tabelas e inserts do projeto.

---

## Instalação e execução

### 1. Clonar o repositório

```bash
git clone https://github.com/MeirelesDiogo/SistemaEmpresa.git
```

---

### 2. Mover para o XAMPP

Coloque a pasta do projeto em:

```txt
C:\xampp\htdocs
```

---

### 3. Iniciar serviços

No XAMPP:

- Apache
- MySQL

---

### 4. Configurar banco

Abra:

```txt
http://localhost/phpmyadmin
```

Crie:

```sql
Empresa
```

Importe o script SQL.

---

### 5. Configurar conexão

Arquivo:

```php
conexao.php
```

```php
<?php

$conexao = mysqli_connect(
    "localhost",
    "root",
    "",
    "Empresa"
);

?>
```

---

### 6. Executar sistema

Abra:

```txt
http://localhost/NOME-DA-PASTA
```

---

## Funcionalidades Implementadas

- Cadastro de funcionários
- Cadastro de dependentes
- Associação entre entidades
- Consulta de funcionários
- Consultas SQL com JOIN
- Integração com mysqli_query()
- Sistema de usuários

---

## Melhorias Futuras

- Sistema de login com sessões
- Edição de funcionários
- Exclusão de registros
- Dashboard administrativo
- Pesquisa dinâmica
- Controle de permissões
- Página de perfil do funcionário

---

## Autor

Desenvolvido por Diogo Meireles

GitHub: [github.com/MeirelesDiogo]