# PHP JWT Auth API

API REST em PHP com autenticação JWT.

## Tecnologias

- PHP 8.3
- Composer
- JWT
- Dotenv
- PSR-4
- Thunder Client

## Funcionalidades

- Login com JWT
- Rotas protegidas
- Validação de token
- Respostas JSON
- Variáveis de ambiente

---

## Instalação

```bash
composer install
```

---

## Configuração

Criar arquivo `.env`:

```env
JWT_SECRET=sua_chave_secreta
```

---

## Rodar projeto

```bash
php -S localhost:8000
```

---

## Endpoints

### Status

GET /status

---

### Login

POST /login

Body:

```json
{
  "email": "teste@email.com",
  "password": "123456"
}
```

---

### Usuários protegidos

GET /users

Header:

```txt
Authorization: Bearer TOKEN
```