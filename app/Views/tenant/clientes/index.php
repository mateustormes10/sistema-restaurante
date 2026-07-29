<div class="flex flex-wrap justify-between gap-4 mb-6">
  <div>
    <h1 class="font-display text-3xl">Clientes</h1>
    <p class="text-sm text-slate-500"><?= count($clientes) ?> cadastrados</p>
  </div>
  <button type="button" onclick="document.getElementById('modal-cli').classList.remove('hidden')" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold">Novo cliente</button>
</div>

<form method="get" class="mb-4">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar nome, telefone, e-mail..." class="w-full max-w-md rounded-lg border px-3 py-2 dark:bg-slate-800">
</form>

<div class="bg-white dark:bg-slate-900 rounded-2xl border overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="text-left text-slate-500 border-b dark:border-slate-700">
      <tr><th class="p-3">Nome</th><th>Telefone</th><th>Pontos</th><th>Total gasto</th><th>Última visita</th><th></th></tr>
    </thead>
    <tbody>
      <?php foreach ($clientes as $c): ?>
        <tr class="border-b border-slate-100 dark:border-slate-800">
          <td class="p-3 font-medium"><?= e($c['nome']) ?></td>
          <td><?= e($c['telefone'] ?? '—') ?></td>
          <td><?= (int)$c['pontos_fidelidade'] ?></td>
          <td><?= money($c['total_gasto']) ?></td>
          <td class="text-xs text-slate-500"><?= e($c['ultima_visita'] ?? '—') ?></td>
          <td class="p-3"><a href="<?= url('restaurante/' . $slug . '/clientes/' . $c['id']) ?>" class="text-brand-600 text-xs font-semibold">Abrir</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$clientes): ?><tr><td colspan="6" class="p-8 text-center text-slate-400">Nenhum cliente</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<div id="modal-cli" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
    <h3 class="font-semibold text-lg mb-4">Novo cliente</h3>
    <form method="post" action="<?= url('restaurante/' . $slug . '/clientes') ?>" enctype="multipart/form-data" class="grid sm:grid-cols-2 gap-3">
      <?= csrf_field() ?>
      <input name="nome" required placeholder="Nome *" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="cpf" placeholder="CPF" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="date" name="nascimento" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="telefone" placeholder="Telefone" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="whatsapp" placeholder="WhatsApp" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="email" name="email" placeholder="E-mail" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="endereco" placeholder="Endereço" class="sm:col-span-2 rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="cidade" placeholder="Cidade" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="estado" maxlength="2" placeholder="UF" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <textarea name="alergias" placeholder="Alergias" class="rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
      <textarea name="preferencias" placeholder="Preferências" class="rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
      <textarea name="observacoes" placeholder="Observações" class="sm:col-span-2 rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
      <input type="file" name="foto" accept="image/*" class="sm:col-span-2 text-sm">
      <div class="sm:col-span-2 flex justify-end gap-2">
        <button type="button" onclick="document.getElementById('modal-cli').classList.add('hidden')" class="px-4 py-2 border rounded-lg">Cancelar</button>
        <button class="px-4 py-2 bg-brand-600 text-white rounded-lg">Salvar</button>
      </div>
    </form>
  </div>
</div>
