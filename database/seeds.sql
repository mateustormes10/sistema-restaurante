-- Seeds: planos + restaurante demo
USE restaurante_saas;

INSERT INTO planos_saas (nome, slug, descricao, preco_mensal, preco_anual, max_usuarios, max_mesas, max_pedidos_mes, recursos, ativo) VALUES
('Free', 'free', 'Ideal para testar o sistema', 0.00, 0.00, 3, 10, 100,
 JSON_ARRAY('dashboard','mesas','comandas','cardapio','pedidos','kds'), 1),
('Pro', 'pro', 'Para restaurantes em crescimento', 149.90, 1499.00, 20, 50, 5000,
 JSON_ARRAY('dashboard','mesas','comandas','cardapio','pedidos','kds','estoque','financeiro','delivery','relatorios'), 1),
('Enterprise', 'enterprise', 'Operações grandes e redes', 399.90, 3999.00, NULL, NULL, NULL,
 JSON_ARRAY('tudo','api','multi-unidades','suporte-prioritario','white-label'), 1);

INSERT INTO restaurantes (
  plano_id, nome, nome_fantasia, razao_social, slug, cpf_cnpj, telefone, whatsapp, email,
  cep, cidade, estado, endereco, numero, complemento, tema, cor_primaria,
  horario_abertura, horario_fechamento, dias_funcionamento, taxa_servico, ativo
) VALUES (
  2, 'Restaurante Demo', 'Sabor Demo', 'Demo Alimentos LTDA', 'demo', '12.345.678/0001-90',
  '(11) 3000-0000', '5511999999999', 'demo@meunegocio.com.br',
  '01310-100', 'São Paulo', 'SP', 'Av. Paulista', '1000', 'Sala 1',
  'light', '#0d9488', '11:00:00', '23:00:00',
  JSON_ARRAY('seg','ter','qua','qui','sex','sab','dom'), 10.00, 1
);

INSERT INTO assinaturas (restaurante_id, plano_id, status, inicia_em, termina_em, valor, ciclo)
VALUES (1, 2, 'trial', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 0, 'mensal');

-- Senha padrão de todos os usuários seed: admin123
INSERT INTO usuarios (restaurante_id, nome, email, senha, telefone, papel, ativo) VALUES
(NULL, 'Super Admin', 'admin@meunegocio.com.br', '$2y$10$2lGHayS8tPeboyByDChw.uzE9xH/EpCAX9kF0gB5g.wsOjXLr0FxG', NULL, 'super_admin', 1),
(1, 'Admin Demo', 'admin@demo.com', '$2y$10$2lGHayS8tPeboyByDChw.uzE9xH/EpCAX9kF0gB5g.wsOjXLr0FxG', '(11) 98888-0001', 'administrador', 1),
(1, 'Garçom Demo', 'garcom@demo.com', '$2y$10$2lGHayS8tPeboyByDChw.uzE9xH/EpCAX9kF0gB5g.wsOjXLr0FxG', '(11) 98888-0002', 'garcom', 1),
(1, 'Cozinha Demo', 'cozinha@demo.com', '$2y$10$2lGHayS8tPeboyByDChw.uzE9xH/EpCAX9kF0gB5g.wsOjXLr0FxG', '(11) 98888-0003', 'cozinha', 1),
(1, 'Caixa Demo', 'caixa@demo.com', '$2y$10$2lGHayS8tPeboyByDChw.uzE9xH/EpCAX9kF0gB5g.wsOjXLr0FxG', '(11) 98888-0004', 'caixa', 1),
(1, 'Cliente Demo', 'cliente@demo.com', '$2y$10$2lGHayS8tPeboyByDChw.uzE9xH/EpCAX9kF0gB5g.wsOjXLr0FxG', '(11) 98888-0005', 'cliente', 1);

INSERT INTO configuracoes (restaurante_id, chave, valor) VALUES
(1, 'moeda', 'BRL'),
(1, 'timezone', 'America/Sao_Paulo'),
(1, 'imprimir_cozinha', '1');

INSERT INTO cardapios (restaurante_id, nome, ativo) VALUES (1, 'Cardápio Principal', 1);

INSERT INTO categorias (restaurante_id, cardapio_id, nome, slug, ordem, ativo) VALUES
(1, 1, 'Entradas', 'entradas', 1, 1),
(1, 1, 'Pratos', 'pratos', 2, 1),
(1, 1, 'Massas', 'massas', 3, 1),
(1, 1, 'Lanches', 'lanches', 4, 1),
(1, 1, 'Bebidas', 'bebidas', 5, 1),
(1, 1, 'Sobremesas', 'sobremesas', 6, 1),
(1, 1, 'Combos', 'combos', 7, 1);

INSERT INTO produtos (restaurante_id, categoria_id, nome, descricao, preco_custo, preco_venda, tempo_preparo_min, disponivel, tipo) VALUES
(1, 1, 'Bruschetta', 'Pão italiano com tomate e manjericão', 4.00, 18.90, 10, 1, 'prato'),
(1, 2, 'Filé ao Molho Madeira', 'Filé mignon com molho madeira e arroz', 28.00, 69.90, 25, 1, 'prato'),
(1, 3, 'Espaguete à Bolonhesa', 'Massa fresca com molho de carne', 12.00, 42.90, 20, 1, 'prato'),
(1, 4, 'X-Burger Artesanal', 'Blend 180g, queijo, bacon e molho da casa', 15.00, 34.90, 15, 1, 'prato'),
(1, 5, 'Suco Natural 500ml', 'Laranja, limão ou abacaxi', 3.00, 12.90, 5, 1, 'bebida'),
(1, 5, 'Refrigerante Lata', 'Diversos sabores', 2.50, 7.90, 1, 1, 'bebida'),
(1, 6, 'Petit Gateau', 'Chocolate com sorvete de creme', 8.00, 28.90, 12, 1, 'prato'),
(1, 7, 'Combo Burger + Bebida', 'X-Burger + refrigerante', 17.00, 39.90, 15, 1, 'combo');

INSERT INTO mesas (restaurante_id, numero, capacidade, area, status, vip, pos_x, pos_y, qr_token) VALUES
(1, '1', 2, 'interna', 'livre', 0, 40, 40, REPLACE(UUID(), '-', '')),
(1, '2', 4, 'interna', 'livre', 0, 160, 40, REPLACE(UUID(), '-', '')),
(1, '3', 4, 'interna', 'livre', 0, 280, 40, REPLACE(UUID(), '-', '')),
(1, '4', 6, 'interna', 'livre', 0, 40, 160, REPLACE(UUID(), '-', '')),
(1, '5', 4, 'externa', 'livre', 0, 160, 160, REPLACE(UUID(), '-', '')),
(1, '6', 8, 'vip', 'livre', 1, 280, 160, REPLACE(UUID(), '-', '')),
(1, '7', 2, 'interna', 'livre', 0, 40, 280, REPLACE(UUID(), '-', '')),
(1, '8', 4, 'interna', 'livre', 0, 160, 280, REPLACE(UUID(), '-', ''));

INSERT INTO clientes (restaurante_id, nome, telefone, whatsapp, email, cidade, estado, pontos_fidelidade) VALUES
(1, 'Maria Silva', '(11) 97777-1111', '5511977771111', 'maria@email.com', 'São Paulo', 'SP', 120),
(1, 'João Santos', '(11) 97777-2222', '5511977772222', 'joao@email.com', 'São Paulo', 'SP', 45),
(1, 'Cliente Demo', '(11) 98888-0005', '5511988880005', 'cliente@demo.com', 'São Paulo', 'SP', 0);

INSERT INTO permissoes (nome, slug, modulo, descricao) VALUES
('Ver Dashboard', 'dashboard.ver', 'dashboard', 'Acessar dashboard'),
('Gerenciar Mesas', 'mesas.gerenciar', 'mesas', 'CRUD de mesas'),
('Gerenciar Pedidos', 'pedidos.gerenciar', 'pedidos', 'Criar e alterar pedidos'),
('Gerenciar Cardápio', 'cardapio.gerenciar', 'cardapio', 'Categorias e produtos'),
('Acessar KDS', 'kds.acessar', 'cozinha', 'Painel da cozinha'),
('Gerenciar Financeiro', 'financeiro.gerenciar', 'financeiro', 'Caixa e fluxo'),
('Gerenciar Estoque', 'estoque.gerenciar', 'estoque', 'Estoque e fichas'),
('Gerenciar Clientes', 'clientes.gerenciar', 'clientes', 'Cadastro de clientes'),
('Gerenciar Relatórios', 'relatorios.ver', 'relatorios', 'Ver e exportar relatórios'),
('Configurações', 'config.gerenciar', 'config', 'Configurações do restaurante');
