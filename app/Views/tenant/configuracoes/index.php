<div class="mb-6">
  <h1 class="font-display text-3xl">Configurações</h1>
</div>

<form method="post" action="<?= url('restaurante/' . $slug . '/configuracoes') ?>" enctype="multipart/form-data" class="max-w-2xl bg-white dark:bg-slate-900 rounded-2xl border p-6 space-y-4">
  <?= csrf_field() ?>
  <div class="grid sm:grid-cols-2 gap-3">
    <div><label class="text-sm">Nome</label><input name="nome" value="<?= e($restaurante['nome']) ?>" class="mt-1 w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <div><label class="text-sm">Nome fantasia</label><input name="nome_fantasia" value="<?= e($restaurante['nome_fantasia'] ?? '') ?>" class="mt-1 w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <div><label class="text-sm">Telefone</label><input name="telefone" value="<?= e($restaurante['telefone'] ?? '') ?>" class="mt-1 w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <div><label class="text-sm">WhatsApp</label><input name="whatsapp" value="<?= e($restaurante['whatsapp'] ?? '') ?>" class="mt-1 w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <div><label class="text-sm">Tema</label>
      <select name="tema" class="mt-1 w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="light" <?= ($restaurante['tema'] ?? '')==='light'?'selected':'' ?>>Claro</option>
        <option value="dark" <?= ($restaurante['tema'] ?? '')==='dark'?'selected':'' ?>>Escuro</option>
      </select>
    </div>
    <div><label class="text-sm">Cor primária</label><input type="color" name="cor_primaria" value="<?= e($restaurante['cor_primaria'] ?? '#0d9488') ?>" class="mt-1 w-full h-10 rounded-lg border"></div>
    <div><label class="text-sm">Abertura</label><input type="time" name="horario_abertura" value="<?= e(substr($restaurante['horario_abertura'] ?? '11:00',0,5)) ?>" class="mt-1 w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <div><label class="text-sm">Fechamento</label><input type="time" name="horario_fechamento" value="<?= e(substr($restaurante['horario_fechamento'] ?? '23:00',0,5)) ?>" class="mt-1 w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <div><label class="text-sm">Taxa serviço %</label><input type="number" step="0.01" name="taxa_servico" value="<?= e($restaurante['taxa_servico'] ?? 10) ?>" class="mt-1 w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <div><label class="text-sm">Logo</label><input type="file" name="logo" accept="image/*" class="mt-1 w-full text-sm"></div>
  </div>
  <fieldset class="border rounded-lg p-3 space-y-2">
    <legend class="text-sm font-medium px-1">Impressoras (stub)</legend>
    <label class="flex gap-2 text-sm"><input type="checkbox" name="imprimir_cozinha" value="1" <?= ($configs['imprimir_cozinha'] ?? '1')==='1'?'checked':'' ?>> Cozinha</label>
    <label class="flex gap-2 text-sm"><input type="checkbox" name="imprimir_bar" value="1" <?= ($configs['imprimir_bar'] ?? '0')==='1'?'checked':'' ?>> Bar</label>
    <label class="flex gap-2 text-sm"><input type="checkbox" name="imprimir_caixa" value="1" <?= ($configs['imprimir_caixa'] ?? '0')==='1'?'checked':'' ?>> Caixa</label>
  </fieldset>
  <div>
    <label class="text-sm">Raio delivery (km)</label>
    <input name="raio_entrega_km" value="<?= e($configs['raio_entrega_km'] ?? '5') ?>" class="mt-1 w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
  </div>
  <button class="px-6 py-2.5 rounded-lg bg-brand-600 text-white font-semibold">Salvar</button>
</form>
