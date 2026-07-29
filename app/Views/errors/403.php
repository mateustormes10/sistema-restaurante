<div class="min-h-[60vh] flex items-center justify-center px-4">
  <div class="max-w-md text-center">
    <p class="text-6xl font-display text-slate-300">403</p>
    <h1 class="mt-4 text-2xl font-semibold text-slate-800">Acesso negado</h1>
    <p class="mt-2 text-slate-500"><?= e($message ?? 'Você não tem permissão para ver esta página.') ?></p>
    <a href="<?= url('login') ?>" class="inline-block mt-6 text-brand-600 font-semibold hover:underline">Voltar ao login</a>
  </div>
</div>
