<section class="pt-24 pb-16 px-4">
  <div class="max-w-3xl mx-auto">
    <div class="mb-8">
      <p class="text-sm font-semibold text-brand-600 uppercase tracking-wide mb-2">Cadastro</p>
      <h1 class="font-display text-3xl text-ink-900">Criar Restaurante</h1>
      <p class="text-slate-500 text-sm mt-2">Sua URL será: <span class="text-slate-700 font-medium">meunegocio.com.br/restaurante/<em>seu-slug</em></span></p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">
      <form method="post" action="<?= url('criar-restaurante') ?>" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4">
        <?= csrf_field() ?>
        <div><label class="text-sm font-medium">Nome *</label><input name="nome" required value="<?= e(old('nome')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-brand-500 outline-none"></div>
        <div><label class="text-sm font-medium">Nome Fantasia</label><input name="nome_fantasia" value="<?= e(old('nome_fantasia')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:ring-2 focus:ring-brand-500 outline-none"></div>
        <div><label class="text-sm font-medium">Razão Social</label><input name="razao_social" value="<?= e(old('razao_social')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">CPF/CNPJ</label><input name="cpf_cnpj" value="<?= e(old('cpf_cnpj')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">Telefone *</label><input name="telefone" required value="<?= e(old('telefone')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">WhatsApp</label><input name="whatsapp" value="<?= e(old('whatsapp')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">E-mail *</label><input type="email" name="email" required value="<?= e(old('email')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">Senha *</label><input type="password" name="senha" required minlength="6" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">CEP</label><input name="cep" value="<?= e(old('cep')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">Cidade</label><input name="cidade" value="<?= e(old('cidade')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">Estado</label><input name="estado" maxlength="2" value="<?= e(old('estado')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">Endereço</label><input name="endereco" value="<?= e(old('endereco')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">Número</label><input name="numero" value="<?= e(old('numero')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">Complemento</label><input name="complemento" value="<?= e(old('complemento')) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none"></div>
        <div><label class="text-sm font-medium">Logo</label><input type="file" name="logo" accept="image/*" class="mt-1 w-full text-sm"></div>
        <div><label class="text-sm font-medium">Foto da fachada</label><input type="file" name="foto_fachada" accept="image/*" class="mt-1 w-full text-sm"></div>
        <div class="md:col-span-2">
          <label class="text-sm font-medium">Plano</label>
          <select name="plano_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none">
            <?php foreach ($planos as $p): ?>
              <option value="<?= (int)$p['id'] ?>" <?= ((string)($_GET['plano'] ?? old('plano_id', '1')) === (string)$p['id']) ? 'selected' : '' ?>><?= e($p['nome']) ?> — <?= money($p['preco_mensal']) ?>/mês</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="md:col-span-2 flex flex-wrap gap-3 mt-2">
          <button class="px-6 py-2.5 rounded-lg bg-brand-600 text-white font-semibold hover:bg-brand-700">Criar conta</button>
          <a href="<?= url('login') ?>" class="px-6 py-2.5 rounded-lg border border-slate-300 font-medium hover:bg-slate-50">Já tenho conta</a>
        </div>
      </form>
    </div>
  </div>
</section>
