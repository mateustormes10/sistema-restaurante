<h1 class="font-display text-2xl sm:text-3xl mb-4 sm:mb-6">Meus pedidos</h1>

<?php if (empty($pedidos)): ?>
  <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 text-center">
    <p class="text-slate-600 dark:text-slate-300">Você ainda não tem pedidos neste restaurante.</p>
    <a href="<?= url('restaurante/' . $slug . '/pedir') ?>" class="inline-block mt-4 text-brand-600 font-semibold hover:underline">Fazer meu primeiro pedido</a>
  </div>
<?php else: ?>
  <div class="space-y-3">
    <?php foreach ($pedidos as $p): ?>
      <article class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-6">
        <div class="flex-1 min-w-0">
          <p class="font-semibold text-slate-900 dark:text-slate-100"><?= e($p['codigo']) ?></p>
          <p class="text-xs text-slate-500 mt-1"><?= e(date('d/m/Y H:i', strtotime($p['created_at']))) ?></p>
        </div>
        <div class="flex items-center justify-between sm:justify-end gap-4">
          <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 dark:bg-slate-800 capitalize"><?= e($p['status']) ?></span>
          <span class="font-semibold text-teal-700 dark:text-teal-400"><?= money($p['total']) ?></span>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
