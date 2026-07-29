# MeuNegocio — SaaS Restaurantes

Sistema multiempresa (MVC PHP 8 + MySQL 8 + Tailwind) para gestão de restaurantes.

## Requisitos

- XAMPP (Apache + MySQL + PHP 8+)
- Composer (incluso `composer.phar` na raiz)

## Instalação

1. Importe o banco:

```bash
C:\xampp\mysql\bin\mysql.exe -u root < database/schema.sql
C:\xampp\mysql\bin\mysql.exe -u root < database/seeds.sql
```

2. Autoload:

```bash
C:\xampp\php\php.exe composer.phar dump-autoload -o
```

3. Configure `.env` (já existe um local apontando para `restaurante_saas`).

4. Acesse:

- Landing: http://localhost/restaurante/
- Demo: http://localhost/restaurante/restaurante/demo/login
- Admin SaaS: login com `admin@meunegocio.com.br`

**Senha de todos os usuários seed:** `admin123`

| Usuário | Papel |
|---------|--------|
| admin@demo.com | administrador |
| garcom@demo.com | garçom |
| cozinha@demo.com | cozinha |
| caixa@demo.com | caixa |

## URLs tenant

`/restaurante/{slug}/dashboard` — isolamento por `restaurante_id`

Slug inválido → página “Restaurante não encontrado”.

Cardápio QR: `/r/{slug}/mesa/{qr_token}`

## API REST v1

Documentação: [docs/API.md](docs/API.md)

Base: `/api/v1`

## Fases

- **Fase 1:** landing, cadastro, auth, dashboard, mesas, comandas, pedidos, cardápio, KDS, API
- **Fase 2:** clientes, reservas, check-in/fila, delivery, divisão de contas, impressão stub, área do cliente
- **Fase 3:** estoque/fichas, fornecedores, financeiro, caixa, funcionários/escalas, configurações
- **Fase 4:** fidelidade, avaliações, marketing, relatórios (CSV/Excel/PDF), PWA, painel admin SaaS ampliado

## PWA

O app registra Service Worker (`public/sw.js`) com cache parcial e página offline.  
Instalável via Chrome/Edge (ícone na barra de endereço).
