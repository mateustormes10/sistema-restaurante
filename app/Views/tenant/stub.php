<div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center">
  <p class="text-xs uppercase tracking-widest text-brand-600 mb-2">Fase <?= (int)$fase ?></p>
  <h1 class="font-display text-3xl mb-3"><?= e($pageTitle) ?></h1>
  <p class="text-slate-500 max-w-md mx-auto mb-6">
    Módulo <strong><?= e($modulo) ?></strong> reservado no mapa do sistema.
    A estrutura de banco e rotas já existem — implementação completa na Fase <?= (int)$fase ?>.
  </p>
  <a href="<?= url('restaurante/' . $slug . '/dashboard') ?>" class="inline-flex px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-semibold">Voltar ao dashboard</a>
</div>
