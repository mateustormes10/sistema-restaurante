<?php

/**
 * Menus e permissões por papel no tenant.
 * admin/gerente: acesso total
 */
return [
    'homes' => [
        'super_admin' => 'admin',
        'administrador' => 'dashboard',
        'gerente' => 'dashboard',
        'garcom' => 'mesas',
        'cozinha' => 'kds',
        'caixa' => 'caixa',
        'financeiro' => 'financeiro',
        'entregador' => 'delivery',
        'cliente' => 'pedir',
    ],

    'menus' => [
        'administrador' => [
            'dashboard', 'mesas', 'pedidos', 'cardapio', 'kds', 'clientes', 'reservas', 'checkins',
            'delivery', 'estoque', 'fornecedores', 'financeiro', 'caixa', 'funcionarios',
            'fidelidade', 'avaliacoes', 'marketing', 'relatorios', 'configuracoes',
        ],
        'gerente' => [
            'dashboard', 'mesas', 'pedidos', 'cardapio', 'kds', 'clientes', 'reservas', 'checkins',
            'delivery', 'estoque', 'fornecedores', 'financeiro', 'caixa', 'funcionarios',
            'fidelidade', 'avaliacoes', 'marketing', 'relatorios', 'configuracoes',
        ],
        'garcom' => [
            'mesas', 'pedidos', 'cardapio', 'reservas', 'checkins', 'clientes',
        ],
        'cozinha' => [
            'kds', 'pedidos',
        ],
        'caixa' => [
            'caixa', 'pedidos', 'financeiro', 'mesas',
        ],
        'financeiro' => [
            'financeiro', 'caixa', 'relatorios',
        ],
        'entregador' => [
            'delivery', 'pedidos',
        ],
        'cliente' => [
            'pedir', 'meus-pedidos',
        ],
    ],

    'labels' => [
        'dashboard' => ['Dashboard', 'Visão geral do dia: pedidos, mesas, receita e alertas operacionais.'],
        'mesas' => ['Mesas', 'Planta do salão. Abra comandas, mude status e organize a ocupação das mesas.'],
        'pedidos' => ['Pedidos', 'Acompanhe e atualize pedidos do salão, balcão, retirada e delivery.'],
        'cardapio' => ['Cardápio', 'Cadastre produtos, preços, categorias e marque itens esgotados.'],
        'kds' => ['Cozinha (KDS)', 'Painel da cozinha em tempo real. Avance o status dos pratos com um toque.'],
        'clientes' => ['Clientes', 'Cadastro de clientes, alergias, preferências e histórico de consumo.'],
        'reservas' => ['Reservas', 'Agende mesas por data/hora, confirme presença e gerencie o status.'],
        'checkins' => ['Check-in & Fila', 'Confirme chegada de clientes e controle a fila de espera com previsão.'],
        'delivery' => ['Delivery', 'Entregadores, bairros, taxas e status das entregas em andamento.'],
        'estoque' => ['Estoque', 'Entradas/saídas, lotes, alertas de falta e fichas técnicas dos pratos.'],
        'fornecedores' => ['Fornecedores', 'Cadastro de empresas e contatos que abastecem o restaurante.'],
        'financeiro' => ['Financeiro', 'Fluxo de caixa, receitas, despesas e contas a pagar/receber.'],
        'caixa' => ['Caixa', 'Abrir/fechar caixa, sangria, suprimento e conferência do turno.'],
        'funcionarios' => ['Funcionários', 'Equipe, papéis de acesso e escalas de trabalho.'],
        'fidelidade' => ['Fidelidade', 'Pontos, cashback, cupons e aniversariantes do mês.'],
        'avaliacoes' => ['Avaliações', 'Notas de atendimento/comida e respostas aos comentários.'],
        'marketing' => ['Marketing', 'Campanhas por WhatsApp, e-mail ou SMS para a base de clientes.'],
        'relatorios' => ['Relatórios', 'Indicadores do período e exportação em CSV, Excel ou PDF.'],
        'configuracoes' => ['Configurações', 'Dados do restaurante, tema, horários, taxa de serviço e impressoras.'],
        'pedir' => ['Fazer pedido', 'Escolha os pratos do cardápio e envie seu pedido para a cozinha.'],
        'meus-pedidos' => ['Meus pedidos', 'Acompanhe o status dos seus pedidos neste restaurante.'],
    ],
];
