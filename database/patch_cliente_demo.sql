-- Adiciona usuário cliente demo (senha: admin123) se ainda não existir
USE restaurante_saas;

INSERT INTO usuarios (restaurante_id, nome, email, senha, telefone, papel, ativo)
SELECT 1, 'Cliente Demo', 'cliente@demo.com', '$2y$10$2lGHayS8tPeboyByDChw.uzE9xH/EpCAX9kF0gB5g.wsOjXLr0FxG', '(11) 98888-0005', 'cliente', 1
WHERE NOT EXISTS (SELECT 1 FROM usuarios WHERE email = 'cliente@demo.com');

INSERT INTO clientes (restaurante_id, nome, telefone, whatsapp, email, cidade, estado, pontos_fidelidade)
SELECT 1, 'Cliente Demo', '(11) 98888-0005', '5511988880005', 'cliente@demo.com', 'São Paulo', 'SP', 0
WHERE NOT EXISTS (SELECT 1 FROM clientes WHERE email = 'cliente@demo.com' AND restaurante_id = 1);
