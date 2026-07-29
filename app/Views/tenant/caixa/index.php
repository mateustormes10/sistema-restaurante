<div class="mb-6">
  <h1 class="font-display text-3xl">Caixa</h1>
  <p class="text-sm text-slate-500">Abrir, sangria, suprimento, conferência e histórico</p>
</div>

<?php if ($aberto): ?>
  <div class="rounded-2xl border border-teal-200 bg-teal-50 p-5 mb-6">
    <p class="text-sm text-teal-800">Caixa <strong>#<?= (int)$aberto['id'] ?></strong> aberto por <?= e($aberto['usuario_nome']) ?> em <?= e($aberto['aberto_em']) ?></p>
    <p class="text-lg font-bold mt-1">Abertura: <?= money($aberto['valor_abertura']) ?></p>
  </div>

  <div class="grid lg:grid-cols-3 gap-6 mb-6">
    <form method="post" action="<?= url('restaurante/' . $slug . '/caixa/movimento') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Sangria / Suprimento</h2>
      <select name="tipo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="sangria">Sangria</option>
        <option value="suprimento">Suprimento</option>
        <option value="receita">Receita</option>
      </select>
      <input type="number" step="0.01" name="valor" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="descricao" placeholder="Descrição" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <select name="forma_pagamento" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="dinheiro">Dinheiro</option>
        <option value="pix">PIX</option>
      </select>
      <button class="w-full py-2 rounded-lg bg-brand-600 text-white font-semibold">Registrar</button>
    </form>

    <form method="post" action="<?= url('restaurante/' . $slug . '/caixa/fechar') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Fechar caixa</h2>
      <input type="number" step="0.01" name="valor_fechamento" placeholder="Valor contado" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <textarea name="observacoes" rows="2" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="Observações"></textarea>
      <button class="w-full py-2 rounded-lg bg-rose-600 text-white font-semibold" onclick="return confirm('Fechar o caixa?')">Fechar</button>
    </form>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
      <h2 class="font-semibold mb-3">Movimentos do caixa</h2>
      <ul class="text-sm space-y-2 max-h-64 overflow-y-auto">
        <?php foreach ($movs as $m): ?>
          <li class="flex justify-between border-b border-slate-100 dark:border-slate-800 py-1">
            <span class="capitalize"><?= e($m['tipo']) ?> · <?= e($m['descricao']) ?></span>
            <span><?= money($m['valor']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
<?php else: ?>
  <form method="post" action="<?= url('restaurante/' . $slug . '/caixa/abrir') ?>" class="max-w-md bg-white dark:bg-slate-900 rounded-2xl border p-6 space-y-3 mb-8">
    <?= csrf_field() ?>
    <h2 class="font-semibold">Abrir caixa</h2>
    <input type="number" step="0.01" name="valor_abertura" value="100" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <button class="w-full py-2.5 rounded-lg bg-brand-600 text-white font-semibold">Abrir</button>
  </form>
<?php endif; ?>

<div class="bg-white dark:bg-slate-900 rounded-2xl border overflow-x-auto">
  <h2 class="font-semibold p-4 border-b dark:border-slate-800">Histórico</h2>
  <table class="w-full text-sm">
    <thead class="text-left text-slate-500 border-b dark:border-slate-700">
      <tr><th class="p-3">#</th><th>Operador</th><th>Status</th><th>Abertura</th><th>Fechamento</th><th>Diferença</th></tr>
    </thead>
    <tbody>
      <?php foreach ($historico as $h): ?>
        <tr class="border-b border-slate-100 dark:border-slate-800">
          <td class="p-3"><?= (int)$h['id'] ?></td>
          <td><?= e($h['usuario_nome']) ?></td>
          <td class="capitalize"><?= e($h['status']) ?></td>
          <td><?= money($h['valor_abertura']) ?></td>
          <td><?= $h['valor_fechamento'] !== null ? money($h['valor_fechamento']) : '—' ?></td>
          <td><?= $h['diferenca'] !== null ? money($h['diferenca']) : '—' ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
