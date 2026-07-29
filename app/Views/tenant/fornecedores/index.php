<div class="flex flex-wrap justify-between gap-4 mb-6">
  <h1 class="font-display text-3xl">Fornecedores</h1>
</div>
<div class="grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="text-left text-slate-500 border-b dark:border-slate-700">
        <tr><th class="p-3">Nome</th><th>Empresa</th><th>Contato</th><th>Cidade</th></tr>
      </thead>
      <tbody>
        <?php foreach ($fornecedores as $f): ?>
          <tr class="border-b border-slate-100 dark:border-slate-800">
            <td class="p-3 font-medium"><?= e($f['nome']) ?></td>
            <td><?= e($f['empresa'] ?? '—') ?></td>
            <td><?= e($f['telefone'] ?? $f['whatsapp'] ?? $f['email'] ?? '—') ?></td>
            <td><?= e(trim(($f['cidade'] ?? '') . '/' . ($f['estado'] ?? ''), '/')) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$fornecedores): ?><tr><td colspan="4" class="p-8 text-center text-slate-400">Nenhum fornecedor</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <form method="post" action="<?= url('restaurante/' . $slug . '/fornecedores') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3 h-fit">
    <?= csrf_field() ?>
    <h2 class="font-semibold">Novo fornecedor</h2>
    <input name="nome" required placeholder="Nome *" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="empresa" placeholder="Empresa" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="telefone" placeholder="Telefone" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="whatsapp" placeholder="WhatsApp" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input type="email" name="email" placeholder="E-mail" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="site" placeholder="Site" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="endereco" placeholder="Endereço" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <div class="grid grid-cols-2 gap-2">
      <input name="cidade" placeholder="Cidade" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="estado" maxlength="2" placeholder="UF" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
    </div>
    <button class="w-full py-2.5 rounded-lg bg-brand-600 text-white font-semibold">Salvar</button>
  </form>
</div>
