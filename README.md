# EchoSpace - Rede Social

EchoSpace é uma mini rede social construída com CodeIgniter 4, permitindo que os usuários postem, curtam e excluam mensagens de forma dinâmica.

## Como Testar a Aplicação

Para rodar e testar o projeto localmente, siga os passos abaixo:

1. **Requisitos Prévios**:
   - PHP 8.2 ou superior.
   - Servidor MySQL rodando.
   - Extensões do PHP `intl` e `mbstring` habilitadas.

2. **Configuração do Banco de Dados**:
   - O projeto está configurado no arquivo `.env` para conectar ao banco de dados `academico_net` no MySQL local (usuário `root`, sem senha). Se o seu banco tiver senha, altere a variável `database.default.password` no `.env`.
   - Certifique-se de que as tabelas necessárias (`usuarios`, `postagens`, `likes`) já estão criadas no seu banco de dados.

3. **Iniciando o Servidor Local**:
   - Abra o terminal na pasta raiz do projeto.
   - Inicie o servidor embutido do CodeIgniter com o comando:
     ```bash
     php spark serve
     ```
   - Acesse no seu navegador a URL informada (geralmente `http://localhost:8080`).

4. **Testando as Funcionalidades**:
   - **Login / Cadastro**: Na tela inicial, cadastre-se ou faça login com um usuário existente.
   - **Postagem Assíncrona**: No seu Feed ou no Perfil, digite um texto na caixa de publicação e clique em "Publicar". O botão indicará "Publicando..." e o post aparecerá imediatamente na tela sem recarregá-la.
   - **Exclusão de Posts**: Para apagar um post seu (você não pode apagar os de outros usuários), clique no botão "Excluir". Confirme a ação e o post desaparecerá com uma animação suave, também sem dar reload na página. Se você estiver no Perfil, o número de publicações totais será atualizado automaticamente.
   - **Navegação (Navbar Fixa)**: Role a página de Feed para baixo e veja que a barra de navegação no topo permanece fixa e visível (efeito sticky) com estilo translúcido.

---

# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.2 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
