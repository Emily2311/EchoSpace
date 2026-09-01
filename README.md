# EchoSpace - Rede Social

O **EchoSpace** é uma aplicação web desenvolvida com **CodeIgniter 4** que simula uma rede social simples.

O sistema permite cadastro e login de usuários, criação de publicações, curtidas e visualização de perfis, utilizando sessões para controle de autenticação.

## Funcionalidades

1. **Cadastro de usuários**: criação de conta com nome, e-mail e senha protegida por hash.
2. **Login e logout**: autenticação de usuários utilizando sessões.
3. **Feed de publicações**: exibição das postagens realizadas pelos usuários.
4. **Criação de posts**: usuários autenticados podem publicar novos conteúdos.
5. **Exclusão de posts**: cada usuário pode excluir suas próprias publicações.
6. **Curtidas**: possibilidade de curtir e remover a curtida de uma publicação.
7. **Perfil de usuário**: visualização das publicações e informações do usuário.
8. **Foto de perfil**: possibilidade de adicionar uma imagem ao perfil.
9. **Interface responsiva**: layout adaptado para diferentes tamanhos de tela.

## Como Executar

### 1. Clone o repositório

```bash
git clone https://github.com/Emily2311/EchoSpace.git
```

Entre na pasta do projeto:

```bash
cd EchoSpace
```

### 2. Instale as dependências

```bash
composer install
```

### 3. Configure o banco de dados

Configure a conexão com o **MySQL** no arquivo `.env` e crie o banco utilizado pelo projeto.

Depois, execute as migrations:

```bash
php spark migrate
```

### 4. Inicie o servidor

Na pasta raiz do projeto, execute:

```bash
php spark serve
```

Acesse no navegador:

```text
http://localhost:8080
```

## Tecnologias Utilizadas

* CodeIgniter 4
* PHP 8.2+
* MySQL
* HTML5
* CSS3
* JavaScript
* Bootstrap 5
