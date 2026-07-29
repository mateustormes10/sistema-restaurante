<?php
$cards = [
  ['Pedidos hoje', $metricas['pedidos_hoje'], 'bg-teal-50 text-teal-800'],
  ['Em preparo', $metricas['em_preparo'], 'bg-amber-50 text-amber-800'],
  ['Entregues', $metricas['entregues'], 'bg-emerald-50 text-emerald-800'],
  ['Reservas', $reservas_hoje, 'bg-sky-50 text-sky-800'],
  ['Check-ins', $checkins, 'bg-indigo-50 text-indigo-800'],
  ['Mesas ocupadas', $mesas['ocupada'], 'bg-rose-50 text-rose-800'],
  ['Mesas livres', $mesas['livre'], 'bg-green-50 text-green-800'],
  ['Ticket médio', money($metricas['ticket_medio']), 'bg-violet-50 text-violet-800'],
  ['Receita diária', money($metricas['receita_diaria']), 'bg-teal-50 text-teal-900'],
  ['Receita mensal', money($metricas['receita_mensal']), 'bg-slate-100 text-slate-800'],
  ['Produtos em falta', $produtos_falta, 'bg-orange-50 text-orange-800'],
  ['Funcionários ativos', $funcionarios, 'bg-cyan-50 text-cyan-800'],
];
?>
<div class="mb-6">
  <h1 class="font-display text-3xl">Olá, <?= e(explode(' ', $user['nome'])[0]) ?></h1>
  <p class="text-slate-500 text-sm mt-1">Visão geral de <?= e($restaurante['nome_fantasia'] ?? $restaurante['nome']) ?></p>
</div>

<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4 mb-8">
  <?php foreach ($cards as [$label, $value, $cls]): ?>
    <div class="rounded-xl p-4 <?= $cls ?> border border-black/5">
      <p class="text-xs font-medium opacity-70 mb-1"><?= e($label) ?></p>
      <p class="text-2xl font-bold tracking-tight"><?= is_numeric($value) ? e((string)$value) : $value ?></p>
    </div>
  <?php endforeach; ?>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-8">
  <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
    <h2 class="font-semibold mb-4">Pedidos por canal (hoje)</h2>
    <canvas id="chartTipos" height="120"></canvas>
  </div>
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
    <h2 class="font-semibold mb-4">Canais</h2>
    <ul class="space-y-3 text-sm">
      <li class="flex justify-between"><span>Delivery</span><strong><?= (int)$metricas['por_tipo']['delivery'] ?></strong></li>
      <li class="flex justify-between"><span>Balcão</span><strong><?= (int)$metricas['por_tipo']['balcao'] ?></strong></li>
      <li class="flex justify-between"><span>Retirada</span><strong><?= (int)$metricas['por_tipo']['retirada'] ?></strong></li>
      <li class="flex justify-between"><span>Salão</span><strong><?= (int)$metricas['por_tipo']['salao'] ?></strong></li>
    </ul>
    <a href="<?= url('restaurante/' . $slug . '/pedidos/novo') ?>" class="mt-6 block text-center py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold">Novo pedido</a>
  </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
    <div class="flex justify-between items-center mb-4">
      <h2 class="font-semibold">Pedidos recentes</h2>
      <a href="<?= url('restaurante/' . $slug . '/pedidos') ?>" class="text-sm text-brand-600">Ver todos</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="text-left text-slate-500 border-b dark:border-slate-700"><th class="pb-2">Código</th><th>Tipo</th><th>Status</th><th>Total</th></tr></thead>
        <tbody>
          <?php foreach ($pedidos_recentes as $p): ?>
            <tr class="border-b border-slate-100 dark:border-slate-800">
              <td class="py-2 font-medium"><?= e($p['codigo']) ?></td>
              <td><?= e($p['tipo']) ?><?= $p['mesa_numero'] ? ' · M'.$p['mesa_numero'] : '' ?></td>
              <td><span class="capitalize text-xs px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800"><?= e($p['status']) ?></span></td>
              <td><?= money($p['total']) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$pedidos_recentes): ?><tr><td colspan="4" class="py-6 text-center text-slate-400">Nenhum pedido ainda</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
    <h2 class="font-semibold mb-4">Notificações</h2>
    <ul class="space-y-3">
      <?php foreach ($notificacoes as $n): ?>
        <li class="text-sm border-l-2 border-brand-500 pl-3">
          <p class="font-medium"><?= e($n['titulo']) ?></p>
          <p class="text-slate-500"><?= e($n['mensagem']) ?></p>
        </li>
      <?php endforeach; ?>
      <?php if (!$notificacoes): ?><li class="text-slate-400 text-sm">Sem notificações</li><?php endif; ?>
    </ul>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const ctx = document.getElementById('chartTipos');
  if (!ctx || typeof Chart === 'undefined') return;
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Delivery', 'Balcão', 'Retirada', 'Salão'],
      datasets: [{
        data: [<?= (int)$metricas['por_tipo']['delivery'] ?>, <?= (int)$metricas['por_tipo']['balcao'] ?>, <?= (int)$metricas['por_tipo']['retirada'] ?>, <?= (int)$metricas['por_tipo']['salao'] ?>],
        backgroundColor: ['#0d9488', '#f59e0b', '#6366f1', '#64748b'],
        borderRadius: 8,
      }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
  });
});
</script>
