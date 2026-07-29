<?php
use App\Core\Auth;
use App\Core\RoleGate;

$papel = $user['papel'] ?? Auth::user()['papel'] ?? '';
$allowed = RoleGate::allowedMenus();

$allNav = [
  'dashboard' => ['Dashboard', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4'],
  'mesas' => ['Mesas', 'M4 5a1 1 0 011-1h4a1 1 0 011 1v4H4V5zm0 10h6v4H5a1 1 0 01-1-1v-3zm10-10h5a1 1 0 011 1v3h-6V5zm0 10h6v3a1 1 0 01-1 1h-5v-4z'],
  'pedidos' => ['Pedidos', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2'],
  'pedir' => ['Fazer pedido', 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 2.3c-.4.4-.1 1.1.4 1.1H17'],
  'meus-pedidos' => ['Meus pedidos', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2'],
  'cardapio' => ['Cardápio', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13'],
  'kds' => ['Cozinha', 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343'],
  'clientes' => ['Clientes', 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z'],
  'reservas' => ['Reservas', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
  'checkins' => ['Check-in', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
  'delivery' => ['Delivery', 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9'],
  'estoque' => ['Estoque', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10'],
  'fornecedores' => ['Fornecedores', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16'],
  'financeiro' => ['Financeiro', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2'],
  'caixa' => ['Caixa', 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6'],
  'funcionarios' => ['Funcionários', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857'],
  'fidelidade' => ['Fidelidade', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364'],
  'avaliacoes' => ['Avaliações', 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915'],
  'marketing' => ['Marketing', 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6'],
  'relatorios' => ['Relatórios', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2z'],
  'configuracoes' => ['Config', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066'],
];

$roleNames = [
  'administrador' => 'Administrador',
  'gerente' => 'Gerente',
  'garcom' => 'Garçom',
  'cozinha' => 'Cozinha',
  'caixa' => 'Caixa',
  'financeiro' => 'Financeiro',
  'entregador' => 'Entregador',
  'cliente' => 'Cliente',
];

$currentModule = RoleGate::moduleFromPath($_SERVER['REQUEST_URI'] ?? '') ?? '';
?>
<aside id="sidebar" class="sidebar-panel fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] bg-slate-900 text-slate-200 transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:shrink-0 lg:w-64 lg:max-w-none transition-transform duration-300 h-screen overflow-y-auto">
  <div class="p-5 border-b border-slate-800">
    <div class="flex items-start justify-between gap-2">
      <a href="<?= url(RoleGate::homePath($slug)) ?>" class="block min-w-0">
        <p class="font-display text-xl text-white leading-tight truncate"><?= e($restaurante['nome_fantasia'] ?? $restaurante['nome']) ?></p>
        <p class="text-xs text-teal-400 mt-1">/<?= e($slug) ?></p>
      </a>
      <button type="button" id="btn-sidebar-close" class="lg:hidden p-1.5 rounded-lg hover:bg-slate-800" aria-label="Fechar menu">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <p class="mt-3 text-[11px] uppercase tracking-wider text-slate-500"><?= e($roleNames[$papel] ?? $papel) ?></p>
  </div>
  <nav class="p-3 space-y-1 pb-8">
    <?php foreach ($allowed as $path): ?>
      <?php if (!isset($allNav[$path])) continue; [$label, $icon] = $allNav[$path]; ?>
      <?php $active = $currentModule === $path || ($path === 'dashboard' && ($currentModule === '' || $currentModule === 'dashboard')); ?>
      <a href="<?= url('restaurante/' . $slug . '/' . $path) ?>"
         class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition <?= $active ? 'bg-teal-600 text-white' : 'hover:bg-slate-800 text-slate-300' ?>">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="<?= $icon ?>"/></svg>
        <span class="sidebar-label"><?= e($label) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
</aside>
<div id="sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>
