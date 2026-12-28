# CRUD de Usuários em PHP

Aplicação CRUD de gerenciamento de usuários desenvolvida como exercício prático de PHP Orientado a Objetos. O projeto integra PHP e MySQL para praticar organização de código, acesso a dados com PDO, autenticação e tratamento de exceções.

## Funcionalidades

- Cadastro de usuários.
- Autenticação com e-mail e senha.
- Listagem de usuários cadastrados.
- Atualização dos dados da conta.
- Exclusão da conta.
- Encerramento de sessão.

## Tecnologias e recursos

- PHP e PHP Orientado a Objetos.
- MySQL.
- PDO e prepared statements.
- HTML.
- Git e GitHub.

## Organização do projeto

```text
.
├── controllers/
│   └── UsuarioControllers.php
├── database/
│   └── crud_poo.sql
├── exceptions/
│   └── UsuarioExceptions.php
├── includes/
│   ├── db.php
│   └── header.php
├── models/
│   └── Usuario.php
├── pages/
│   ├── atualiza.php
│   ├── cadastra.php
│   ├── deleta.php
│   └── login.php
├── index.php
└── README.md
```

- **`models/`** contém a classe `Usuario`, responsável pelas operações de consulta e alteração dos dados.
- **`controllers/`** contém `UsuarioController`, que recebe os dados dos formulários, aplica validações e coordena as operações com o Model.
- **`exceptions/`** contém as classes de exceção personalizadas da aplicação.
- **`includes/`** contém a conexão com o banco e o cabeçalho compartilhado.
- **`pages/`** contém os formulários de cadastro, login, atualização e exclusão.
- **`database/`** contém o script SQL de criação do banco e da tabela.
- **`index.php`** apresenta a listagem de usuários.

## Model e acesso ao banco

A classe `Usuario` centraliza o acesso aos dados de usuários: cadastro, edição, exclusão, listagem e busca por ID ou e-mail.

A comunicação com o MySQL é feita por PDO. As consultas usam `prepare()` e `execute()` com parâmetros, e os resultados são obtidos com `fetch()` ou `fetchAll()` no formato `PDO::FETCH_ASSOC`.

O Model captura `PDOException` nas operações de persistência e registra a mensagem técnica com `error_log()`. Algumas operações também exibem uma mensagem genérica ao usuário.

## Controller

O `UsuarioController` atua entre as páginas e o Model. Ele processa os dados recebidos dos formulários, valida informações como nome e e-mail e coordena os fluxos de cadastro, login, edição, exclusão e logout.

A lógica de apresentação fica nas páginas, enquanto as consultas e operações no banco ficam concentradas no Model.

## Exceções

O arquivo `exceptions/UsuarioExceptions.php` declara uma classe base, `UsuarioException`, e três classes específicas:

- **`DadosUsuarioInvalidosException`**: usada pelo Controller quando os dados de cadastro ou edição não passam pelas validações, como nome vazio ou e-mail inválido.
- **`AutenticacaoException`**: usada pelo Controller quando os dados de login estão ausentes ou as credenciais não são válidas.
- **`UsuarioNaoEncontradoException`**: usada no fluxo de exclusão quando não é encontrado um usuário correspondente à sessão.

As exceções próprias são lançadas no Controller. No estado atual, o arquivo não contém blocos `try/catch` para capturá-las; por isso, o tratamento da resposta para esses casos ainda pode ser desenvolvido.

As exceções do PDO são capturadas no Model durante operações com o banco. A conexão configura `PDO::ATTR_ERRMODE` como `PDO::ERRMODE_EXCEPTION`.

## Segurança e sessões

- As senhas são armazenadas como hash, usando `password_hash()`.
- A autenticação verifica a senha com `password_verify()`.
- As consultas usam parâmetros preparados do PDO.
- A autenticação e o logout usam sessões PHP.

## Banco de dados e configuração

O script `database/crud_poo.sql` cria o banco `crud_poo` e a tabela `usuarios`, com campos para ID, nome, e-mail e hash da senha.

A conexão está configurada em `includes/db.php`. Para executar o projeto em outro ambiente, ajuste host, usuário e senha do banco nesse arquivo. **Não publique credenciais reais em repositórios.**

## Como executar

1. Tenha PHP e MySQL instalados e disponíveis no ambiente local.
2. Execute `database/crud_poo.sql` no MySQL para criar o banco e a tabela.
3. Configure host, usuário e senha do banco em `includes/db.php`.
4. Disponibilize a pasta do projeto em um servidor PHP local e abra `pages/cadastra.php` para criar uma conta.

Os comandos para iniciar um servidor local podem variar conforme a configuração do ambiente.

## Aprendizados

Este projeto permitiu praticar PHP Orientado a Objetos em uma aplicação integrada a banco de dados, incluindo separação entre Model e Controller, consultas com PDO, autenticação por sessão, hash de senhas, validação de dados e criação de exceções personalizadas.
