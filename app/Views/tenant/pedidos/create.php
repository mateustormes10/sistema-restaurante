<h1 class="font-display text-3xl mb-6">Novo pedido</h1>
<form method="post" action="<?= url('restaurante/' . $slug . '/pedidos') ?>" class="grid lg:grid-cols-3 gap-6" id="form-pedido">
  <?= csrf_field() ?>
  <div class="lg:col-span-2 space-y-4 bg-white dark:bg-slate-900 rounded-2xl border p-5">
    <div class="grid sm:grid-cols-3 gap-3">
      <div>
        <label class="text-sm">Tipo</label>
        <select name="tipo" class="w-full mt-1 rounded-lg border px-3 py-2 dark:bg-slate-800">
          <option value="salao">Salão</option>
          <option value="balcao">Balcão</option>
          <option value="retirada">Retirada</option>
          <option value="delivery">Delivery</option>
        </select>
      </div>
      <div>
        <label class="text-sm">Mesa</label>
        <select name="mesa_id" class="w-full mt-1 rounded-lg border px-3 py-2 dark:bg-slate-800">
          <option value="">—</option>
          <?php foreach ($mesas as $m): ?>
            <option value="<?= (int)$m['id'] ?>">Mesa <?= e($m['numero']) ?> (<?= e($m['status']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="text-sm">Comanda</label>
        <select name="comanda_id" class="w-full mt-1 rounded-lg border px-3 py-2 dark:bg-slate-800">
          <option value="">—</option>
          <?php foreach ($comandas as $c): ?>
            <option value="<?= (int)$c['id'] ?>"><?= e($c['codigo']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div>
      <label class="text-sm font-medium mb-2 block">Itens</label>
      <div id="itens" class="space-y-2">
        <div class="flex gap-2 item-row">
          <select name="produto_id[]" class="flex-1 rounded-lg border px-3 py-2 dark:bg-slate-800">
            <option value="">Produto</option>
            <?php foreach ($produtos as $p): ?>
              <option value="<?= (int)$p['id'] ?>" data-preco="<?= (float)$p['preco_venda'] ?>"><?= e($p['nome']) ?> — <?= money($p['preco_venda']) ?></option>
            <?php endforeach; ?>
          </select>
          <input type="number" name="quantidade[]" value="1" min="1" step="1" class="w-20 rounded-lg border px-2 py-2 dark:bg-slate-800">
          <input type="text" name="item_obs[]" placeholder="Obs" class="w-28 rounded-lg border px-2 py-2 dark:bg-slate-800">
        </div>
      </div>
      <button type="button" id="add-item" class="mt-2 text-sm text-brand-600 font-medium">+ Adicionar item</button>
    </div>
    <textarea name="observacoes" rows="2" placeholder="Observações do pedido" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
  </div>
  <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5 h-fit space-y-3">
    <div><label class="text-sm">Desconto</label><input type="number" step="0.01" name="desconto" value="0" class="w-full mt-1 rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <div><label class="text-sm">Taxa serviço</label><input type="number" step="0.01" name="taxa_servico" value="0" class="w-full mt-1 rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <div><label class="text-sm">Taxa entrega</label><input type="number" step="0.01" name="taxa_entrega" value="0" class="w-full mt-1 rounded-lg border px-3 py-2 dark:bg-slate-800"></div>
    <input type="text" name="endereco_entrega" placeholder="Endereço (delivery)" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <button class="w-full py-2.5 rounded-lg bg-brand-600 text-white font-semibold">Enviar para cozinha</button>
  </div>
</form>
<script>
document.getElementById('add-item')?.addEventListener('click', () => {
  const row = document.querySelector('.item-row').cloneNode(true);
  row.querySelectorAll('input').forEach(i => { if (i.name.includes('quantidade')) i.value = 1; else i.value = ''; });
  document.getElementById('itens').appendChild(row);
});
</script>
