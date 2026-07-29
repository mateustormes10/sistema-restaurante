<div class="mb-6 flex flex-wrap justify-between gap-4">
  <div>
    <h1 class="font-display text-3xl">Relatórios</h1>
    <p class="text-sm text-slate-500">Indicadores e exportação CSV / Excel / PDF</p>
  </div>
  <form method="get" class="flex flex-wrap gap-2 items-end">
    <div><label class="text-xs">De</label><input type="date" name="de" value="<?= e($de) ?>" class="block rounded-lg border px-3 py-2 text-sm dark:bg-slate-800"></div>
    <div><label class="text-xs">Até</label><input type="date" name="ate" value="<?= e($ate) ?>" class="block rounded-lg border px-3 py-2 text-sm dark:bg-slate-800"></div>
    <button class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold">Filtrar</button>
  </form>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
  <div class="rounded-xl bg-teal-50 p-4"><p class="text-xs text-teal-700">Pedidos</p><p class="text-2xl font-bold"><?= (int)$resumo['pedidos'] ?></p></div>
  <div class="rounded-xl bg-emerald-50 p-4"><p class="text-xs text-emerald-700">Receita</p><p class="text-2xl font-bold"><?= money($resumo['receita']) ?></p></div>
  <div class="rounded-xl bg-violet-50 p-4"><p class="text-xs text-violet-700">Ticket médio</p><p class="text-2xl font-bold"><?= money($resumo['ticket']) ?></p></div>
  <div class="rounded-xl bg-sky-50 p-4"><p class="text-xs text-sky-700">Ocupação mesas</p><p class="text-2xl font-bold"><?= e($resumo['ocupacao_pct']) ?>%</p></div>
  <div class="rounded-xl bg-amber-50 p-4"><p class="text-xs text-amber-800">Reservas</p><p class="text-2xl font-bold"><?= (int)$resumo['reservas'] ?></p></div>
  <div class="rounded-xl bg-rose-50 p-4"><p class="text-xs text-rose-700">Despesas</p><p class="text-2xl font-bold"><?= money($resumo['despesas_fluxo']) ?></p></div>
  <div class="rounded-xl bg-slate-100 dark:bg-slate-800 p-4"><p class="text-xs">Lucro (fluxo)</p><p class="text-2xl font-bold"><?= money($resumo['lucro']) ?></p></div>
  <div class="rounded-xl bg-orange-50 p-4"><p class="text-xs text-orange-800">Nota média</p><p class="text-2xl font-bold"><?= number_format($resumo['nota_media'], 1, ',', '.') ?></p></div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
  <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
    <h2 class="font-semibold mb-4">Pratos mais vendidos</h2>
    <canvas id="chartPratos" height="180"></canvas>
    <ul class="mt-4 text-sm space-y-1">
      <?php foreach ($topPratos as $p): ?>
        <li class="flex justify-between"><span><?= e($p['nome_produto']) ?></span><span><?= e($p['qtd']) ?> · <?= money($p['receita']) ?></span></li>
      <?php endforeach; ?>
      <?php if (!$topPratos): ?><li class="text-slate-400">Sem vendas no período</li><?php endif; ?>
    </ul>
  </div>

  <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
    <h2 class="font-semibold mb-4">Exportar</h2>
    <div class="space-y-3">
      <?php foreach (['pedidos'=>'Pedidos','reservas'=>'Reservas','financeiro'=>'Financeiro','produtos'=>'Produtos/Pratos'] as $tipo => $label): ?>
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-slate-800 pb-3">
          <span class="font-medium text-sm"><?= e($label) ?></span>
          <div class="flex gap-1">
            <?php foreach (['csv'=>'CSV','xlsx'=>'Excel','pdf'=>'PDF'] as $fmt => $flabel): ?>
              <a class="text-xs px-2 py-1 rounded border hover:bg-slate-50 dark:hover:bg-slate-800"
                 href="<?= url('restaurante/' . $slug . '/relatorios/export/' . $tipo . '?formato=' . $fmt . '&de=' . urlencode($de) . '&ate=' . urlencode($ate)) ?>"
                 <?= $fmt==='pdf' ? 'target="_blank"' : '' ?>><?= $flabel ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const ctx = document.getElementById('chartPratos');
  if (!ctx || typeof Chart === 'undefined') return;
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: <?= json_encode(array_column($topPratos, 'nome_produto'), JSON_UNESCAPED_UNICODE) ?>,
      datasets: [{
        data: <?= json_encode(array_map('floatval', array_column($topPratos, 'qtd'))) ?>,
        backgroundColor: ['#0d9488','#f59e0b','#6366f1','#f43f5e','#64748b','#14b8a6','#eab308','#8b5cf6','#06b6d4','#84cc16']
      }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
  });
});
</script>
