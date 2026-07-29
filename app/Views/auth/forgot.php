<section class="pt-24 pb-16 px-4">
  <div class="max-w-md mx-auto">
    <div class="mb-8 text-center">
      <p class="text-sm font-semibold text-brand-600 uppercase tracking-wide mb-2">Segurança</p>
      <h1 class="font-display text-3xl text-ink-900">Recuperar senha</h1>
      <p class="text-slate-500 text-sm mt-2">Informe seu e-mail. Enviaremos um link de redefinição.</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">
      <form method="post" action="<?= url('recuperar-senha') ?>" class="space-y-4">
        <?= csrf_field() ?>
        <input type="email" name="email" required placeholder="seu@email.com" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-brand-500 outline-none">
        <button class="w-full py-2.5 rounded-lg bg-brand-600 text-white font-semibold hover:bg-brand-700">Enviar</button>
      </form>
      <a href="<?= url('login') ?>" class="block text-center text-sm mt-5 text-slate-500 hover:text-brand-600">Voltar ao login</a>
    </div>
  </div>
</section>
