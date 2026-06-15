# CRM - Sistema de Clientes e Tarefas

Sistema desenvolvido em Laravel para gerenciamento de clientes e tarefas.

## Funcionalidades

* Cadastro de Clientes
* Edição de Clientes
* Exclusão de Clientes
* Cadastro de Tarefas
* Edição de Tarefas
* Exclusão de Tarefas
* Controle de Status
* Controle de Prioridade
* Dashboard Administrativo

## Tecnologias Utilizadas

* PHP 8.2+
* Laravel 12
* MySQL
* Bootstrap 5
* Git e GitHub

## Instalação

Clone o repositório:

```bash
git clone https://github.com/Larissa-Pereira-Rodrigues/CRM.git
```

Entre na pasta:

```bash
cd CRM
```

Instale as dependências:

```bash
composer install
```

Copie o arquivo de ambiente:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Execute as migrations:

```bash
php artisan migrate
```

Inicie o servidor:

```bash
php artisan serve
```

## Desenvolvido por

Larissa Pereira Rodrigues

GitHub:
https://github.com/Larissa-Pereira-Rodrigues
