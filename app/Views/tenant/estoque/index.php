<div class="mb-6">
  <h1 class="font-display text-3xl">Estoque</h1>
  <p class="text-sm text-slate-500">Entradas, saídas, lotes, alertas e fichas técnicas</p>
</div>

<?php if ($alertas): ?>
  <div class="mb-4 rounded-xl border border-orange-200 bg-orange-50 text-orange-900 px-4 py-3 text-sm">
    <strong><?= count($alertas) ?></strong> produto(s) em falta ou abaixo do mínimo.
  </div>
<?php endif; ?>
<?php if ($vencendo): ?>
  <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-900 px-4 py-3 text-sm">
    <strong><?= count($vencendo) ?></strong> lote(s) vencendo em até 7 dias.
  </div>
<?php endif; ?>

<div class="grid xl:grid-cols-3 gap-6">
  <div class="xl:col-span-2 space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-left text-slate-500 border-b dark:border-slate-700">
          <tr><th class="p-3">Produto</th><th>Estoque</th><th>Mínimo</th><th>Custo</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($produtos as $p): ?>
            <tr class="border-b border-slate-100 dark:border-slate-800">
              <td class="p-3 font-medium"><?= e($p['nome']) ?></td>
              <td><?= e($p['estoque_atual']) ?> <?= e($p['unidade']) ?></td>
              <td><?= e($p['estoque_minimo']) ?></td>
              <td><?= money($p['preco_custo']) ?></td>
              <td><?= (int)$p['esgotado'] ? '<span class="text-rose-600">Esgotado</span>' : 'OK' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
      <h2 class="font-semibold mb-3">Últimas movimentações</h2>
      <ul class="text-sm space-y-2">
        <?php foreach ($movs as $m): ?>
          <li class="flex justify-between border-b border-slate-100 dark:border-slate-800 py-1">
            <span class="capitalize"><?= e($m['tipo']) ?> · <?= e($m['produto_nome'] ?? '') ?> · <?= e($m['quantidade']) ?></span>
            <span class="text-xs text-slate-400"><?= e($m['created_at']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <div class="space-y-6">
    <form method="post" action="<?= url('restaurante/' . $slug . '/estoque/movimentar') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Movimentar</h2>
      <select name="produto_id" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <?php foreach ($produtos as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['nome']) ?></option><?php endforeach; ?>
      </select>
      <select name="tipo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="entrada">Entrada</option>
        <option value="saida">Saída</option>
        <option value="ajuste">Ajuste (define saldo)</option>
        <option value="inventario">Inventário</option>
      </select>
      <input type="number" step="0.001" name="quantidade" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="Quantidade">
      <input name="lote" placeholder="Lote (entrada)" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="date" name="validade" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <textarea name="observacoes" rows="2" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="Obs"></textarea>
      <button class="w-full py-2 rounded-lg bg-brand-600 text-white font-semibold">Registrar</button>
    </form>

    <form method="post" action="<?= url('restaurante/' . $slug . '/estoque/ficha') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Ficha técnica</h2>
      <select name="produto_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <?php foreach ($produtos as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['nome']) ?></option><?php endforeach; ?>
      </select>
      <input type="number" step="0.01" name="custo_total" placeholder="Custo total" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="number" name="tempo_preparo_min" value="15" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="rendimento" placeholder="Rendimento" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <textarea name="modo_preparo" rows="3" placeholder="Modo de preparo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
      <button class="w-full py-2 rounded-lg bg-slate-900 text-white font-semibold">Salvar ficha</button>
    </form>

    <?php if ($fichas): ?>
      <div class="text-sm space-y-2">
        <?php foreach ($fichas as $f): ?>
          <div class="rounded-lg border p-3 dark:border-slate-700">
            <p class="font-medium"><?= e($f['produto_nome']) ?></p>
            <p class="text-xs text-slate-500">Custo <?= money($f['custo_total']) ?> · Lucro <?= money($f['lucro']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
