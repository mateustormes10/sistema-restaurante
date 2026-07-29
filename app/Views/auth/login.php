<section class="pt-24 pb-16 px-4">
  <div class="max-w-md mx-auto">
    <div class="mb-8 text-center">
      <p class="text-sm font-semibold text-brand-600 uppercase tracking-wide mb-2">Acesso à plataforma</p>
      <h1 class="font-display text-3xl text-ink-900">
        <?php if (!empty($restaurante)): ?>
          Entrar em <?= e($restaurante['nome_fantasia'] ?? $restaurante['nome']) ?>
        <?php else: ?>
          Login
        <?php endif; ?>
      </h1>
      <p class="text-slate-500 text-sm mt-2">Use o e-mail e a senha do seu restaurante.</p>
      <?php if (($slug ?? '') === 'demo'): ?>
        <div class="mt-4 text-left text-xs bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-1.5 text-slate-600">
          <p class="font-semibold text-slate-800">Contas demo (senha: <code>admin123</code>)</p>
          <p><strong>Admin:</strong> admin@demo.com</p>
          <p><strong>Garçom:</strong> garcom@demo.com</p>
          <p><strong>Cozinha:</strong> cozinha@demo.com</p>
          <p><strong>Caixa:</strong> caixa@demo.com</p>
          <p><strong>Cliente:</strong> cliente@demo.com</p>
        </div>
      <?php endif; ?>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">
      <form method="post" action="<?= url(!empty($slug) ? 'restaurante/' . $slug . '/login' : 'login') ?>" class="space-y-4">
        <?= csrf_field() ?>
        <div>
          <label class="block text-sm font-medium mb-1">E-mail</label>
          <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-brand-500 outline-none" value="<?= e(old('email')) ?>">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Senha</label>
          <input type="password" name="senha" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-brand-500 outline-none">
        </div>
        <button class="w-full py-2.5 rounded-lg bg-brand-600 text-white font-semibold hover:bg-brand-700">Entrar</button>
      </form>
      <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row gap-2 sm:justify-between text-sm text-slate-500">
        <a href="<?= url('recuperar-senha') ?>" class="hover:text-brand-600">Recuperar senha</a>
        <a href="<?= url('criar-restaurante') ?>" class="hover:text-brand-600 font-medium">Criar restaurante</a>
      </div>
    </div>
  </div>
</section>
