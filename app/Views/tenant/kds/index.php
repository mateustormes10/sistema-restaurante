<header class="sticky top-0 z-10 bg-slate-950/90 backdrop-blur border-b border-slate-800 px-4 py-3 flex items-center justify-between">
  <div>
    <p class="text-xs uppercase tracking-widest text-teal-400">Kitchen Display</p>
    <h1 class="text-xl font-bold"><?= e($restaurante['nome_fantasia'] ?? $restaurante['nome']) ?></h1>
  </div>
  <div class="flex gap-3 items-center">
    <span class="text-xs text-slate-400">Atualiza a cada 4s</span>
    <a href="<?= url('restaurante/' . $slug . '/dashboard') ?>" class="text-sm text-slate-300 hover:text-white">Voltar</a>
  </div>
</header>
<div id="kds-grid" class="p-4 grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
  <?php foreach ($pedidos as $p): ?>
    <article class="kds-card rounded-2xl bg-slate-900 border-l-4 border-amber-400 p-4">
      <p class="text-2xl font-bold"><?= e($p['codigo']) ?></p>
      <p class="text-sm text-slate-400 mb-3"><?= $p['mesa_numero'] ? 'Mesa '.$p['mesa_numero'] : e($p['tipo']) ?></p>
      <ul class="text-sm space-y-1 mb-3">
        <?php foreach ($p['itens'] as $i): ?>
          <li><span class="text-teal-300 font-semibold"><?= e($i['quantidade']) ?>x</span> <?= e($i['nome_produto']) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>
  <?php endforeach; ?>
</div>
