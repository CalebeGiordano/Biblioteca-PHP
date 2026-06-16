# Sistema de Gerenciamento de Biblioteca

Projeto acadêmico desenvolvido em **PHP puro**, **HTML5**, **CSS3** e **MySQL**, com conexão via **PDO**. O sistema permite o cadastro de usuários, autenticação por sessão e gerenciamento completo do acervo de livros.

---

## Funcionalidades

### Usuários
- Cadastro de novos usuários
- Login e logout com sessões PHP
- Controle de acesso às páginas protegidas
- Senhas criptografadas com `password_hash()` e `password_verify()`

### Livros
- Cadastrar, listar, editar e excluir livros
- Pesquisa por título, autor ou categoria
- Campos: título, autor, categoria, ano de publicação e quantidade

### Dashboard
- Total de livros cadastrados
- Total de usuários
- Total de exemplares disponíveis
- Últimos livros adicionados

---

## Estrutura do Projeto

```
biblioteca/
│
├── index.php
├── login.php
├── logout.php
├── cadastro_usuario.php
├── dashboard.php
├── livros.php
├── cadastrar_livro.php
├── editar_livro.php
├── excluir_livro.php
│
├── includes/
│   ├── conexao.php
│   ├── header.php
│   ├── footer.php
│   └── autenticacao.php
│
├── css/
│   └── style.css
│
├── banco/
│   └── biblioteca.sql
│
└── README.md
```

---

## Requisitos

- PHP 7.4 ou superior (recomendado PHP 8+)
- MySQL 5.7 ou MariaDB 10+
- Servidor web (Apache, Nginx) ou XAMPP/WAMP/Laragon

---

## Instalação

### 1. Copiar os arquivos

Coloque a pasta `biblioteca` dentro do diretório do seu servidor web:

- **XAMPP:** `C:\xampp\htdocs\biblioteca`
- **WAMP:** `C:\wamp64\www\biblioteca`
- **Laragon:** `C:\laragon\www\biblioteca`

### 2. Criar o banco de dados

Abra o **phpMyAdmin** ou o terminal MySQL e execute o script SQL:

```sql
SOURCE caminho/para/biblioteca/banco/biblioteca.sql;
```

Ou importe o arquivo `banco/biblioteca.sql` pelo phpMyAdmin.

### 3. Configurar a conexão

Edite o arquivo `includes/conexao.php` e ajuste as credenciais, se necessário:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'biblioteca');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Acessar o sistema

Abra no navegador:

```
http://localhost/biblioteca/
```

---

## Usuários de Teste

Após importar o banco, utilize um dos usuários abaixo:

| E-mail                  | Senha     |
|-------------------------|-----------|
| admin@biblioteca.com    | admin123  |
| maria@email.com         | admin123  |
| joao@email.com          | admin123  |

Também é possível criar uma nova conta em **Cadastre-se aqui** na tela de login.

---

## Segurança Implementada

| Recurso                    | Descrição                                      |
|----------------------------|------------------------------------------------|
| `password_hash()`          | Criptografia de senhas no cadastro             |
| `password_verify()`        | Validação segura no login                      |
| PDO                        | Conexão segura com o banco de dados            |
| Prepared Statements        | Proteção contra SQL Injection                  |
| `htmlspecialchars()`       | Proteção contra XSS na saída de dados          |
| `filter_input()`           | Sanitização de entradas                        |
| `session_regenerate_id()`  | Proteção contra fixação de sessão              |
| Controle de acesso         | Páginas protegidas exigem login                |

---

## Tecnologias Utilizadas

- PHP (puro, sem frameworks)
- HTML5
- CSS3
- MySQL
- PDO (PHP Data Objects)

---

## Autor

Projeto acadêmico — Sistema de Gerenciamento de Biblioteca.
