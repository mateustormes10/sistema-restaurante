<div class="min-h-screen flex items-center justify-center p-6">
  <div class="max-w-lg w-full bg-white rounded-2xl shadow-xl p-10 text-center">
    <p class="font-display text-3xl mb-2">Restaurante não encontrado</p>
    <p class="text-slate-500 mb-8">A URL <strong>/restaurante/<?= e($slug ?? '...') ?></strong> não existe ou está inativa.</p>
    <div class="flex flex-wrap justify-center gap-3">
      <a href="<?= url('criar-restaurante') ?>" class="px-5 py-2.5 rounded-lg bg-brand-600 text-white font-semibold">Criar Restaurante</a>
      <a href="<?= url() ?>" class="px-5 py-2.5 rounded-lg border">Voltar ao início</a>
    </div>
  </div>
</div>
