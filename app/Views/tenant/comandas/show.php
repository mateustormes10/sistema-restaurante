<div class="flex flex-wrap justify-between gap-4 mb-6">
  <div>
    <h1 class="font-display text-3xl">Comanda <?= e($comanda['codigo']) ?></h1>
    <p class="text-sm text-slate-500 capitalize">Status: <?= e($comanda['status']) ?> · Total: <?= money($comanda['total']) ?></p>
  </div>
  <?php if ($comanda['status'] !== 'fechada'): ?>
    <form method="post" action="<?= url('restaurante/' . $slug . '/comandas/' . $comanda['id'] . '/fechar') ?>" onsubmit="return confirm('Fechar comanda?')">
      <?= csrf_field() ?>
      <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm">Fechar comanda</button>
    </form>
  <?php endif; ?>
</div>

<?php if (!empty($split)): ?>
  <div class="mb-6 rounded-xl border border-teal-200 bg-teal-50 p-4 text-sm">
    <p class="font-semibold text-teal-900 mb-2">Divisão de conta</p>
    <?php if (isset($split['valor_por_pessoa'])): ?>
      <p><?= (int)$split['pessoas'] ?> pessoas · <?= money($split['valor_por_pessoa']) ?> cada (total <?= money($split['total']) ?>)</p>
    <?php elseif (!empty($split['totais'])): ?>
      <ul class="space-y-1">
        <?php foreach ($split['totais'] as $pessoa => $valor): ?>
          <li><?= e($pessoa) ?>: <?= money($valor) ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="mt-2 font-medium">Total: <?= money($split['total_geral']) ?></p>
    <?php endif; ?>
  </div>
<?php endif; ?>

<div class="grid lg:grid-cols-3 gap-6">
  <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
    <h2 class="font-semibold mb-4">Pedidos vinculados</h2>
    <?php foreach ($pedidos as $p): ?>
      <article class="mb-4 border-b border-slate-100 dark:border-slate-800 pb-4">
        <div class="flex justify-between text-sm mb-2 gap-2">
          <strong><?= e($p['codigo']) ?></strong>
          <span class="capitalize"><?= e($p['status']) ?></span>
        </div>
        <ul class="text-sm text-slate-600 dark:text-slate-300 space-y-1 mb-2">
          <?php foreach ($p['itens'] as $i): ?>
            <li><?= e($i['quantidade']) ?>x <?= e($i['nome_produto']) ?> — <?= money($i['total']) ?><?= $i['pessoa_split'] ? ' · <em>'.e($i['pessoa_split']).'</em>' : '' ?></li>
          <?php endforeach; ?>
        </ul>
        <form method="post" action="<?= url('restaurante/' . $slug . '/pedidos/' . $p['id'] . '/imprimir') ?>" class="flex gap-1">
          <?= csrf_field() ?>
          <select name="setor" class="text-xs rounded border dark:bg-slate-800">
            <option value="cozinha">Cozinha</option>
            <option value="bar">Bar</option>
            <option value="caixa">Caixa</option>
          </select>
          <button class="text-xs px-2 py-1 border rounded">Imprimir</button>
        </form>
      </article>
    <?php endforeach; ?>
    <?php if (!$pedidos): ?><p class="text-slate-400 text-sm">Nenhum pedido nesta comanda.</p><?php endif; ?>
  </div>

  <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
    <h2 class="font-semibold mb-4">Adicionar pedido</h2>
    <form method="post" action="<?= url('restaurante/' . $slug . '/pedidos') ?>" class="space-y-3">
      <?= csrf_field() ?>
      <input type="hidden" name="comanda_id" value="<?= (int)$comanda['id'] ?>">
      <input type="hidden" name="mesa_id" value="<?= (int)($comanda['mesa_id'] ?? 0) ?>">
      <input type="hidden" name="tipo" value="salao">
      <select name="produto_id[]" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <?php foreach ($produtos as $p): ?>
          <option value="<?= (int)$p['id'] ?>"><?= e($p['nome']) ?> — <?= money($p['preco_venda']) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="number" name="quantidade[]" value="1" min="1" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <button class="w-full py-2 rounded-lg bg-brand-600 text-white font-semibold">Enviar à cozinha</button>
    </form>
  </div>

  <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-6">
    <div>
      <h2 class="font-semibold mb-3">Dividir por pessoas</h2>
      <form method="post" action="<?= url('restaurante/' . $slug . '/comandas/' . $comanda['id'] . '/dividir') ?>" class="flex gap-2">
        <?= csrf_field() ?>
        <input type="hidden" name="modo" value="pessoas">
        <input type="number" name="pessoas" value="2" min="1" class="w-24 rounded-lg border px-2 py-2 dark:bg-slate-800">
        <button class="flex-1 py-2 rounded-lg border text-sm font-semibold">Calcular</button>
      </form>
    </div>
    <?php if (!empty($todosItens)): ?>
      <div>
        <h2 class="font-semibold mb-3">Dividir por itens</h2>
        <form method="post" action="<?= url('restaurante/' . $slug . '/comandas/' . $comanda['id'] . '/dividir') ?>" class="space-y-2">
          <?= csrf_field() ?>
          <input type="hidden" name="modo" value="itens">
          <?php foreach ($todosItens as $item): ?>
            <div class="flex gap-2 items-center text-sm">
              <input type="hidden" name="item_id[]" value="<?= (int)$item['id'] ?>">
              <span class="flex-1 truncate"><?= e($item['nome_produto']) ?></span>
              <input name="pessoa[]" value="<?= e($item['pessoa_split'] ?? 'Pessoa 1') ?>" class="w-28 rounded border px-2 py-1 dark:bg-slate-800" placeholder="Pessoa">
            </div>
          <?php endforeach; ?>
          <button class="w-full py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Aplicar divisão</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</div>
