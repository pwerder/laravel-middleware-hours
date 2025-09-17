# Laravel Middleware Hours

Seguindo o conceito de aprendizagem por Katas, este projeto implementa um middleware que permite o acesso a determinadas rotas apenas em um horário específico (por exemplo, das 8h às 18h).

## Installation

Instale as dependências do projeto:

```bash
composer install
```

Copie o .env.example para criar o .env

```bash
cp .env.example .env
```

Gere a chave da aplicação

```bash
php artisan key:generate
```

Execute o projeto usando o Artisan:

```bash
php artisan serve
```
