# API REST v1

Base URL: `{APP_URL}/api/v1`

Autenticação: `Authorization: Bearer {token}` (exceto login).

## POST /auth/login

```json
{
  "email": "admin@demo.com",
  "password": "admin123",
  "slug": "demo"
}
```

Resposta: `{ "token", "user", "restaurante" }`

## GET /mesas

Lista mesas do restaurante autenticado.

## GET /pedidos

Lista pedidos com itens.

## POST /pedidos

```json
{
  "tipo": "salao",
  "mesa_id": 1,
  "comanda_id": null,
  "observacoes": "",
  "itens": [
    { "produto_id": 1, "quantidade": 2, "observacoes": "sem cebola" }
  ]
}
```

## PATCH /pedidos/{id}/status

```json
{ "status": "preparando" }
```

Status: `recebido | aceito | preparando | pronto | saiu_entrega | entregue | cancelado`

## GET /cardapio

Retorna `{ categorias, produtos }` disponíveis.

## POST /webhooks/{gateway}

Gateways: `asaas` | `mercadopago` | `stripe` | `pagseguro`

Recebe payload JSON e grava log (stub de integração).
