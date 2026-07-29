-- SaaS Restaurantes - Schema completo MySQL 8
-- Charset: utf8mb4

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS restaurante_saas
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurante_saas;

-- ===================== PLANOS SAAS =====================
CREATE TABLE IF NOT EXISTS planos_saas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  descricao TEXT NULL,
  preco_mensal DECIMAL(10,2) NOT NULL DEFAULT 0,
  preco_anual DECIMAL(10,2) NOT NULL DEFAULT 0,
  max_usuarios INT UNSIGNED NULL,
  max_mesas INT UNSIGNED NULL,
  max_pedidos_mes INT UNSIGNED NULL,
  recursos JSON NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ===================== RESTAURANTES =====================
CREATE TABLE IF NOT EXISTS restaurantes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  plano_id INT UNSIGNED NULL,
  nome VARCHAR(150) NOT NULL,
  nome_fantasia VARCHAR(150) NULL,
  razao_social VARCHAR(200) NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  cpf_cnpj VARCHAR(20) NULL,
  telefone VARCHAR(20) NULL,
  whatsapp VARCHAR(20) NULL,
  email VARCHAR(150) NOT NULL,
  cep VARCHAR(10) NULL,
  cidade VARCHAR(100) NULL,
  estado CHAR(2) NULL,
  endereco VARCHAR(200) NULL,
  numero VARCHAR(20) NULL,
  complemento VARCHAR(100) NULL,
  logo VARCHAR(255) NULL,
  foto_fachada VARCHAR(255) NULL,
  tema VARCHAR(30) NOT NULL DEFAULT 'light',
  cor_primaria VARCHAR(20) NULL DEFAULT '#0d9488',
  horario_abertura TIME NULL,
  horario_fechamento TIME NULL,
  dias_funcionamento JSON NULL,
  taxa_servico DECIMAL(5,2) NOT NULL DEFAULT 10.00,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  bloqueado TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_rest_plano FOREIGN KEY (plano_id) REFERENCES planos_saas(id) ON DELETE SET NULL,
  INDEX idx_rest_slug (slug),
  INDEX idx_rest_ativo (ativo)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS assinaturas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  plano_id INT UNSIGNED NOT NULL,
  status ENUM('trial','ativa','atrasada','cancelada','expirada') NOT NULL DEFAULT 'trial',
  inicia_em DATE NOT NULL,
  termina_em DATE NULL,
  valor DECIMAL(10,2) NOT NULL DEFAULT 0,
  ciclo ENUM('mensal','anual') NOT NULL DEFAULT 'mensal',
  gateway VARCHAR(50) NULL,
  gateway_ref VARCHAR(100) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_ass_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_ass_plano FOREIGN KEY (plano_id) REFERENCES planos_saas(id),
  INDEX idx_ass_rest (restaurante_id),
  INDEX idx_ass_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS configuracoes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  chave VARCHAR(100) NOT NULL,
  valor TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uk_config (restaurante_id, chave),
  CONSTRAINT fk_cfg_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===================== USUARIOS E PERMISSOES =====================
CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NULL,
  nome VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  senha VARCHAR(255) NOT NULL,
  telefone VARCHAR(20) NULL,
  foto VARCHAR(255) NULL,
  papel ENUM('super_admin','administrador','gerente','caixa','garcom','cozinha','entregador','financeiro','cliente') NOT NULL DEFAULT 'garcom',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  dois_fatores TINYINT(1) NOT NULL DEFAULT 0,
  dois_fatores_secret VARCHAR(100) NULL,
  reset_token VARCHAR(100) NULL,
  reset_expira DATETIME NULL,
  ultimo_acesso DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uk_user_email_rest (email, restaurante_id),
  CONSTRAINT fk_user_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  INDEX idx_user_papel (papel),
  INDEX idx_user_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS permissoes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL UNIQUE,
  slug VARCHAR(100) NOT NULL UNIQUE,
  modulo VARCHAR(50) NOT NULL,
  descricao VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS usuario_permissoes (
  usuario_id INT UNSIGNED NOT NULL,
  permissao_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (usuario_id, permissao_id),
  CONSTRAINT fk_up_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_up_perm FOREIGN KEY (permissao_id) REFERENCES permissoes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS funcionarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NULL,
  nome VARCHAR(150) NOT NULL,
  cpf VARCHAR(14) NULL,
  cargo VARCHAR(80) NULL,
  telefone VARCHAR(20) NULL,
  email VARCHAR(150) NULL,
  data_admissao DATE NULL,
  salario DECIMAL(10,2) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_func_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_func_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_func_rest (restaurante_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS escalas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  funcionario_id INT UNSIGNED NOT NULL,
  data DATE NOT NULL,
  turno ENUM('manha','tarde','noite','integral') NOT NULL DEFAULT 'integral',
  hora_entrada TIME NULL,
  hora_saida TIME NULL,
  tipo ENUM('trabalho','folga','ferias','extra') NOT NULL DEFAULT 'trabalho',
  observacoes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_esc_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_esc_func FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id) ON DELETE CASCADE,
  INDEX idx_esc_data (restaurante_id, data)
) ENGINE=InnoDB;

-- ===================== CLIENTES =====================
CREATE TABLE IF NOT EXISTS clientes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NULL,
  foto VARCHAR(255) NULL,
  nome VARCHAR(150) NOT NULL,
  cpf VARCHAR(14) NULL,
  nascimento DATE NULL,
  telefone VARCHAR(20) NULL,
  whatsapp VARCHAR(20) NULL,
  email VARCHAR(150) NULL,
  endereco VARCHAR(200) NULL,
  cidade VARCHAR(100) NULL,
  estado CHAR(2) NULL,
  cep VARCHAR(10) NULL,
  observacoes TEXT NULL,
  alergias TEXT NULL,
  preferencias TEXT NULL,
  pontos_fidelidade INT NOT NULL DEFAULT 0,
  total_gasto DECIMAL(12,2) NOT NULL DEFAULT 0,
  ultima_visita DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_cli_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_cli_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_cli_rest (restaurante_id),
  INDEX idx_cli_nome (nome),
  INDEX idx_cli_telefone (telefone)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cliente_fotos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT UNSIGNED NOT NULL,
  arquivo VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cf_cli FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cliente_documentos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT UNSIGNED NOT NULL,
  nome VARCHAR(150) NOT NULL,
  arquivo VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cd_cli FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===================== MESAS =====================
CREATE TABLE IF NOT EXISTS mesas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  numero VARCHAR(20) NOT NULL,
  capacidade INT UNSIGNED NOT NULL DEFAULT 4,
  area ENUM('interna','externa','vip') NOT NULL DEFAULT 'interna',
  status ENUM('livre','reservada','ocupada','limpando','bloqueada') NOT NULL DEFAULT 'livre',
  vip TINYINT(1) NOT NULL DEFAULT 0,
  pos_x INT NOT NULL DEFAULT 0,
  pos_y INT NOT NULL DEFAULT 0,
  qr_token VARCHAR(64) NOT NULL,
  garcom_id INT UNSIGNED NULL,
  observacoes TEXT NULL,
  grupo_uniao VARCHAR(50) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uk_mesa_num (restaurante_id, numero),
  UNIQUE KEY uk_mesa_qr (qr_token),
  CONSTRAINT fk_mesa_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_mesa_garcom FOREIGN KEY (garcom_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_mesa_status (restaurante_id, status)
) ENGINE=InnoDB;

-- ===================== RESERVAS E CHECKINS =====================
CREATE TABLE IF NOT EXISTS reservas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  cliente_id INT UNSIGNED NULL,
  mesa_id INT UNSIGNED NULL,
  nome_cliente VARCHAR(150) NOT NULL,
  telefone VARCHAR(20) NULL,
  quantidade_pessoas INT UNSIGNED NOT NULL DEFAULT 2,
  data_reserva DATE NOT NULL,
  hora_reserva TIME NOT NULL,
  area ENUM('interna','externa','vip') NULL,
  aniversario TINYINT(1) NOT NULL DEFAULT 0,
  observacoes TEXT NULL,
  status ENUM('agendada','confirmada','em_espera','cancelada','finalizada') NOT NULL DEFAULT 'agendada',
  confirmacao_enviada TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_res_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_res_cli FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
  CONSTRAINT fk_res_mesa FOREIGN KEY (mesa_id) REFERENCES mesas(id) ON DELETE SET NULL,
  INDEX idx_res_data (restaurante_id, data_reserva),
  INDEX idx_res_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS checkins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  reserva_id INT UNSIGNED NULL,
  cliente_id INT UNSIGNED NULL,
  mesa_id INT UNSIGNED NULL,
  garcom_id INT UNSIGNED NULL,
  quantidade_pessoas INT UNSIGNED NOT NULL DEFAULT 2,
  horario_chegada DATETIME NOT NULL,
  tempo_espera_min INT UNSIGNED NULL,
  status ENUM('aguardando','atendido','cancelado') NOT NULL DEFAULT 'aguardando',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_chk_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_chk_res FOREIGN KEY (reserva_id) REFERENCES reservas(id) ON DELETE SET NULL,
  CONSTRAINT fk_chk_cli FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
  CONSTRAINT fk_chk_mesa FOREIGN KEY (mesa_id) REFERENCES mesas(id) ON DELETE SET NULL,
  CONSTRAINT fk_chk_garcom FOREIGN KEY (garcom_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_chk_rest (restaurante_id, status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fila_espera (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  nome VARCHAR(150) NOT NULL,
  telefone VARCHAR(20) NULL,
  quantidade_pessoas INT UNSIGNED NOT NULL DEFAULT 2,
  previsao_min INT UNSIGNED NULL,
  status ENUM('aguardando','chamado','atendido','cancelado') NOT NULL DEFAULT 'aguardando',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fila_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  INDEX idx_fila_status (restaurante_id, status)
) ENGINE=InnoDB;

-- ===================== CARDAPIO =====================
CREATE TABLE IF NOT EXISTS cardapios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  nome VARCHAR(100) NOT NULL DEFAULT 'Principal',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_card_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categorias (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  cardapio_id INT UNSIGNED NULL,
  nome VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL,
  icone VARCHAR(50) NULL,
  ordem INT NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cat_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_cat_card FOREIGN KEY (cardapio_id) REFERENCES cardapios(id) ON DELETE SET NULL,
  INDEX idx_cat_rest (restaurante_id, ordem)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fornecedores (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  nome VARCHAR(150) NOT NULL,
  empresa VARCHAR(150) NULL,
  telefone VARCHAR(20) NULL,
  whatsapp VARCHAR(20) NULL,
  email VARCHAR(150) NULL,
  site VARCHAR(200) NULL,
  endereco VARCHAR(200) NULL,
  cidade VARCHAR(100) NULL,
  estado CHAR(2) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_forn_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produtos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  categoria_id INT UNSIGNED NULL,
  fornecedor_id INT UNSIGNED NULL,
  nome VARCHAR(150) NOT NULL,
  codigo_barras VARCHAR(50) NULL,
  descricao TEXT NULL,
  ingredientes_texto TEXT NULL,
  imagem VARCHAR(255) NULL,
  preco_custo DECIMAL(10,2) NOT NULL DEFAULT 0,
  preco_venda DECIMAL(10,2) NOT NULL DEFAULT 0,
  tempo_preparo_min INT UNSIGNED NULL DEFAULT 15,
  estoque_atual DECIMAL(12,3) NOT NULL DEFAULT 0,
  estoque_minimo DECIMAL(12,3) NOT NULL DEFAULT 0,
  unidade VARCHAR(20) NOT NULL DEFAULT 'un',
  validade DATE NULL,
  disponivel TINYINT(1) NOT NULL DEFAULT 1,
  esgotado TINYINT(1) NOT NULL DEFAULT 0,
  tipo ENUM('prato','bebida','insumo','combo','outro') NOT NULL DEFAULT 'prato',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_prod_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_prod_cat FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
  CONSTRAINT fk_prod_forn FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE SET NULL,
  INDEX idx_prod_rest (restaurante_id),
  INDEX idx_prod_nome (nome),
  INDEX idx_prod_disp (disponivel, esgotado)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ingredientes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  nome VARCHAR(150) NOT NULL,
  unidade VARCHAR(20) NOT NULL DEFAULT 'g',
  custo_unitario DECIMAL(10,4) NOT NULL DEFAULT 0,
  estoque_atual DECIMAL(12,3) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ing_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fichas_tecnicas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  produto_id INT UNSIGNED NOT NULL,
  modo_preparo TEXT NULL,
  tempo_preparo_min INT UNSIGNED NULL,
  rendimento VARCHAR(50) NULL,
  custo_total DECIMAL(10,2) NOT NULL DEFAULT 0,
  lucro DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_ft_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_ft_prod FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
  UNIQUE KEY uk_ft_prod (produto_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ficha_tecnica_itens (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ficha_tecnica_id INT UNSIGNED NOT NULL,
  ingrediente_id INT UNSIGNED NOT NULL,
  quantidade DECIMAL(12,3) NOT NULL,
  custo DECIMAL(10,4) NOT NULL DEFAULT 0,
  CONSTRAINT fk_fti_ft FOREIGN KEY (ficha_tecnica_id) REFERENCES fichas_tecnicas(id) ON DELETE CASCADE,
  CONSTRAINT fk_fti_ing FOREIGN KEY (ingrediente_id) REFERENCES ingredientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS estoque (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  produto_id INT UNSIGNED NULL,
  ingrediente_id INT UNSIGNED NULL,
  lote VARCHAR(50) NULL,
  quantidade DECIMAL(12,3) NOT NULL DEFAULT 0,
  validade DATE NULL,
  localizacao VARCHAR(100) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_est_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_est_prod FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
  CONSTRAINT fk_est_ing FOREIGN KEY (ingrediente_id) REFERENCES ingredientes(id) ON DELETE CASCADE,
  INDEX idx_est_validade (validade)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movimentacoes_estoque (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  produto_id INT UNSIGNED NULL,
  ingrediente_id INT UNSIGNED NULL,
  tipo ENUM('entrada','saida','ajuste','baixa_pedido','inventario') NOT NULL,
  quantidade DECIMAL(12,3) NOT NULL,
  custo_unitario DECIMAL(10,4) NULL,
  referencia VARCHAR(100) NULL,
  observacoes TEXT NULL,
  usuario_id INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mov_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_mov_prod FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE SET NULL,
  CONSTRAINT fk_mov_ing FOREIGN KEY (ingrediente_id) REFERENCES ingredientes(id) ON DELETE SET NULL,
  CONSTRAINT fk_mov_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_mov_rest_data (restaurante_id, created_at)
) ENGINE=InnoDB;

-- ===================== COMANDAS E PEDIDOS =====================
CREATE TABLE IF NOT EXISTS comandas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  mesa_id INT UNSIGNED NULL,
  cliente_id INT UNSIGNED NULL,
  garcom_id INT UNSIGNED NULL,
  codigo VARCHAR(30) NOT NULL,
  status ENUM('aberta','em_preparo','entregue','fechada','cancelada') NOT NULL DEFAULT 'aberta',
  desconto DECIMAL(10,2) NOT NULL DEFAULT 0,
  taxa_servico DECIMAL(10,2) NOT NULL DEFAULT 0,
  subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  observacoes TEXT NULL,
  aberta_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fechada_em DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_com_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_com_mesa FOREIGN KEY (mesa_id) REFERENCES mesas(id) ON DELETE SET NULL,
  CONSTRAINT fk_com_cli FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
  CONSTRAINT fk_com_garcom FOREIGN KEY (garcom_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_com_status (restaurante_id, status),
  INDEX idx_com_codigo (codigo)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  comanda_id INT UNSIGNED NULL,
  mesa_id INT UNSIGNED NULL,
  cliente_id INT UNSIGNED NULL,
  garcom_id INT UNSIGNED NULL,
  entregador_id INT UNSIGNED NULL,
  codigo VARCHAR(30) NOT NULL,
  tipo ENUM('salao','delivery','retirada','balcao','app','site','whatsapp') NOT NULL DEFAULT 'salao',
  status ENUM('recebido','aceito','preparando','pronto','saiu_entrega','entregue','cancelado') NOT NULL DEFAULT 'recebido',
  prioridade TINYINT UNSIGNED NOT NULL DEFAULT 0,
  subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
  desconto DECIMAL(10,2) NOT NULL DEFAULT 0,
  taxa_entrega DECIMAL(10,2) NOT NULL DEFAULT 0,
  taxa_servico DECIMAL(10,2) NOT NULL DEFAULT 0,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  observacoes TEXT NULL,
  endereco_entrega TEXT NULL,
  tempo_preparo_estimado INT UNSIGNED NULL,
  iniciado_em DATETIME NULL,
  pronto_em DATETIME NULL,
  entregue_em DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_ped_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_ped_com FOREIGN KEY (comanda_id) REFERENCES comandas(id) ON DELETE SET NULL,
  CONSTRAINT fk_ped_mesa FOREIGN KEY (mesa_id) REFERENCES mesas(id) ON DELETE SET NULL,
  CONSTRAINT fk_ped_cli FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
  CONSTRAINT fk_ped_garcom FOREIGN KEY (garcom_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_ped_status (restaurante_id, status),
  INDEX idx_ped_tipo (tipo),
  INDEX idx_ped_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS itens_pedido (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT UNSIGNED NOT NULL,
  produto_id INT UNSIGNED NOT NULL,
  nome_produto VARCHAR(150) NOT NULL,
  quantidade DECIMAL(10,3) NOT NULL DEFAULT 1,
  preco_unitario DECIMAL(10,2) NOT NULL,
  desconto DECIMAL(10,2) NOT NULL DEFAULT 0,
  total DECIMAL(10,2) NOT NULL,
  observacoes VARCHAR(255) NULL,
  status ENUM('pendente','preparando','pronto','entregue','cancelado') NOT NULL DEFAULT 'pendente',
  pessoa_split VARCHAR(50) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_item_ped FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  CONSTRAINT fk_item_prod FOREIGN KEY (produto_id) REFERENCES produtos(id),
  INDEX idx_item_ped (pedido_id)
) ENGINE=InnoDB;

-- ===================== DELIVERY =====================
CREATE TABLE IF NOT EXISTS entregadores (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NULL,
  nome VARCHAR(150) NOT NULL,
  telefone VARCHAR(20) NULL,
  veiculo VARCHAR(50) NULL,
  placa VARCHAR(20) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ent_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_ent_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

ALTER TABLE pedidos
  ADD CONSTRAINT fk_ped_entregador FOREIGN KEY (entregador_id) REFERENCES entregadores(id) ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS bairros_entrega (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  nome VARCHAR(100) NOT NULL,
  taxa DECIMAL(10,2) NOT NULL DEFAULT 0,
  tempo_estimado_min INT UNSIGNED NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_bai_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS entregas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  pedido_id INT UNSIGNED NOT NULL,
  entregador_id INT UNSIGNED NULL,
  endereco TEXT NOT NULL,
  latitude DECIMAL(10,7) NULL,
  longitude DECIMAL(10,7) NULL,
  taxa DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('pendente','a_caminho','entregue','cancelada') NOT NULL DEFAULT 'pendente',
  tempo_estimado_min INT UNSIGNED NULL,
  saida_em DATETIME NULL,
  entregue_em DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_entrega_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_entrega_ped FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  CONSTRAINT fk_entrega_ent FOREIGN KEY (entregador_id) REFERENCES entregadores(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===================== FINANCEIRO =====================
CREATE TABLE IF NOT EXISTS caixa (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NOT NULL,
  status ENUM('aberto','fechado') NOT NULL DEFAULT 'aberto',
  valor_abertura DECIMAL(12,2) NOT NULL DEFAULT 0,
  valor_fechamento DECIMAL(12,2) NULL,
  valor_esperado DECIMAL(12,2) NULL,
  diferenca DECIMAL(12,2) NULL,
  aberto_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fechado_em DATETIME NULL,
  observacoes TEXT NULL,
  CONSTRAINT fk_caixa_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_caixa_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  INDEX idx_caixa_status (restaurante_id, status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fluxo_caixa (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  caixa_id INT UNSIGNED NULL,
  tipo ENUM('receita','despesa','sangria','suprimento') NOT NULL,
  categoria VARCHAR(80) NULL,
  descricao VARCHAR(255) NOT NULL,
  valor DECIMAL(12,2) NOT NULL,
  forma_pagamento ENUM('dinheiro','pix','cartao_credito','cartao_debito','voucher','vale_refeicao','vale_alimentacao','transferencia','boleto','outro') NULL,
  referencia_tipo VARCHAR(50) NULL,
  referencia_id INT UNSIGNED NULL,
  usuario_id INT UNSIGNED NULL,
  data_movimento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fluxo_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_fluxo_caixa FOREIGN KEY (caixa_id) REFERENCES caixa(id) ON DELETE SET NULL,
  CONSTRAINT fk_fluxo_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_fluxo_data (restaurante_id, data_movimento)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pagamentos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  pedido_id INT UNSIGNED NULL,
  comanda_id INT UNSIGNED NULL,
  caixa_id INT UNSIGNED NULL,
  valor DECIMAL(12,2) NOT NULL,
  forma ENUM('dinheiro','pix','cartao_credito','cartao_debito','voucher','vale_refeicao','vale_alimentacao','transferencia','boleto','outro') NOT NULL,
  status ENUM('pendente','aprovado','estornado','cancelado') NOT NULL DEFAULT 'aprovado',
  parcelas INT UNSIGNED NOT NULL DEFAULT 1,
  gateway VARCHAR(50) NULL,
  gateway_ref VARCHAR(100) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pag_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_pag_ped FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE SET NULL,
  CONSTRAINT fk_pag_com FOREIGN KEY (comanda_id) REFERENCES comandas(id) ON DELETE SET NULL,
  CONSTRAINT fk_pag_caixa FOREIGN KEY (caixa_id) REFERENCES caixa(id) ON DELETE SET NULL,
  INDEX idx_pag_rest (restaurante_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contas_pagar (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  descricao VARCHAR(255) NOT NULL,
  valor DECIMAL(12,2) NOT NULL,
  vencimento DATE NOT NULL,
  status ENUM('pendente','pago','atrasado','cancelado') NOT NULL DEFAULT 'pendente',
  fornecedor_id INT UNSIGNED NULL,
  pago_em DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cp_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_cp_forn FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contas_receber (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  descricao VARCHAR(255) NOT NULL,
  valor DECIMAL(12,2) NOT NULL,
  vencimento DATE NOT NULL,
  status ENUM('pendente','recebido','atrasado','cancelado') NOT NULL DEFAULT 'pendente',
  cliente_id INT UNSIGNED NULL,
  recebido_em DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cr_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_cr_cli FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===================== FIDELIDADE / MARKETING =====================
CREATE TABLE IF NOT EXISTS fidelidade (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  cliente_id INT UNSIGNED NOT NULL,
  pontos INT NOT NULL DEFAULT 0,
  cashback DECIMAL(10,2) NOT NULL DEFAULT 0,
  movimento ENUM('credito','debito') NOT NULL,
  descricao VARCHAR(255) NULL,
  pedido_id INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fid_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_fid_cli FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
  CONSTRAINT fk_fid_ped FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cupons (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NULL,
  codigo VARCHAR(50) NOT NULL,
  tipo ENUM('percentual','fixo','frete') NOT NULL DEFAULT 'percentual',
  valor DECIMAL(10,2) NOT NULL,
  uso_maximo INT UNSIGNED NULL,
  uso_atual INT UNSIGNED NOT NULL DEFAULT 0,
  valido_de DATETIME NULL,
  valido_ate DATETIME NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_cupom (restaurante_id, codigo),
  CONSTRAINT fk_cup_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS avaliacoes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  cliente_id INT UNSIGNED NULL,
  pedido_id INT UNSIGNED NULL,
  nota_atendimento TINYINT UNSIGNED NULL,
  nota_comida TINYINT UNSIGNED NULL,
  nota_ambiente TINYINT UNSIGNED NULL,
  nota_tempo TINYINT UNSIGNED NULL,
  nota_limpeza TINYINT UNSIGNED NULL,
  nota_geral DECIMAL(3,1) NULL,
  comentario TEXT NULL,
  resposta TEXT NULL,
  respondido_em DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_av_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_av_cli FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
  CONSTRAINT fk_av_ped FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS campanhas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  canal ENUM('whatsapp','email','sms') NOT NULL,
  mensagem TEXT NOT NULL,
  status ENUM('rascunho','enviada','agendada') NOT NULL DEFAULT 'rascunho',
  agendada_para DATETIME NULL,
  enviada_em DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_camp_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===================== SISTEMA =====================
CREATE TABLE IF NOT EXISTS notificacoes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NULL,
  usuario_id INT UNSIGNED NULL,
  titulo VARCHAR(150) NOT NULL,
  mensagem TEXT NOT NULL,
  tipo VARCHAR(50) NOT NULL DEFAULT 'info',
  lida TINYINT(1) NOT NULL DEFAULT 0,
  link VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_not_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_not_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  INDEX idx_not_lida (usuario_id, lida)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS auditoria (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NULL,
  usuario_id INT UNSIGNED NULL,
  acao VARCHAR(100) NOT NULL,
  tabela VARCHAR(80) NULL,
  registro_id INT UNSIGNED NULL,
  dados_antes JSON NULL,
  dados_depois JSON NULL,
  ip VARCHAR(45) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_aud_rest (restaurante_id, created_at),
  CONSTRAINT fk_aud_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE SET NULL,
  CONSTRAINT fk_aud_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NULL,
  nivel ENUM('debug','info','warning','error') NOT NULL DEFAULT 'info',
  canal VARCHAR(50) NOT NULL DEFAULT 'app',
  mensagem TEXT NOT NULL,
  contexto JSON NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_logs_nivel (nivel, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS backups (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  restaurante_id INT UNSIGNED NULL,
  arquivo VARCHAR(255) NOT NULL,
  tamanho BIGINT UNSIGNED NULL,
  tipo ENUM('automatico','manual') NOT NULL DEFAULT 'manual',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bkp_rest FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_resets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL,
  token VARCHAR(100) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pr_email (email)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;
