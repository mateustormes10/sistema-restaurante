<div class="flex flex-wrap justify-between gap-4 mb-6">
  <h1 class="font-display text-3xl">Financeiro</h1>
  <form method="get"><input type="month" name="mes" value="<?= e($mes) ?>" class="rounded-lg border px-3 py-2 text-sm dark:bg-slate-800" onchange="this.form.submit()"></form>
</div>

<div class="grid sm:grid-cols-3 gap-4 mb-6">
  <div class="rounded-xl bg-emerald-50 p-4"><p class="text-xs text-emerald-700">Receitas</p><p class="text-2xl font-bold"><?= money($resumo['receitas'] ?? 0) ?></p></div>
  <div class="rounded-xl bg-rose-50 p-4"><p class="text-xs text-rose-700">Despesas</p><p class="text-2xl font-bold"><?= money($resumo['despesas'] ?? 0) ?></p></div>
  <div class="rounded-xl bg-teal-50 p-4"><p class="text-xs text-teal-700">Lucro</p><p class="text-2xl font-bold"><?= money($lucro) ?></p></div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-left text-slate-500 border-b dark:border-slate-700"><tr><th class="p-3">Data</th><th>Tipo</th><th>Descrição</th><th>Valor</th><th>Forma</th></tr></thead>
        <tbody>
          <?php foreach ($fluxo as $f): ?>
            <tr class="border-b border-slate-100 dark:border-slate-800">
              <td class="p-3 text-xs"><?= e($f['data_movimento']) ?></td>
              <td class="capitalize"><?= e($f['tipo']) ?></td>
              <td><?= e($f['descricao']) ?></td>
              <td><?= money($f['valor']) ?></td>
              <td class="text-xs"><?= e($f['forma_pagamento'] ?? '—') ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$fluxo): ?><tr><td colspan="5" class="p-6 text-center text-slate-400">Sem lançamentos</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="grid md:grid-cols-2 gap-4">
      <div class="bg-white dark:bg-slate-900 rounded-2xl border p-4">
        <h3 class="font-semibold mb-2 text-sm">Contas a pagar</h3>
        <?php foreach ($pagar as $c): ?>
          <div class="flex justify-between text-sm py-1 border-b border-slate-100 dark:border-slate-800"><span><?= e($c['descricao']) ?></span><span><?= money($c['valor']) ?></span></div>
        <?php endforeach; ?>
        <?php if (!$pagar): ?><p class="text-xs text-slate-400">Vazio</p><?php endif; ?>
      </div>
      <div class="bg-white dark:bg-slate-900 rounded-2xl border p-4">
        <h3 class="font-semibold mb-2 text-sm">Contas a receber</h3>
        <?php foreach ($receber as $c): ?>
          <div class="flex justify-between text-sm py-1 border-b border-slate-100 dark:border-slate-800"><span><?= e($c['descricao']) ?></span><span><?= money($c['valor']) ?></span></div>
        <?php endforeach; ?>
        <?php if (!$receber): ?><p class="text-xs text-slate-400">Vazio</p><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="space-y-6">
    <form method="post" action="<?= url('restaurante/' . $slug . '/financeiro/fluxo') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Novo lançamento</h2>
      <select name="tipo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="receita">Receita</option>
        <option value="despesa">Despesa</option>
      </select>
      <input name="descricao" required placeholder="Descrição" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="number" step="0.01" name="valor" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <select name="forma_pagamento" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <?php foreach (['dinheiro','pix','cartao_credito','cartao_debito','voucher','vale_refeicao','vale_alimentacao','transferencia','boleto'] as $fp): ?>
          <option value="<?= $fp ?>"><?= $fp ?></option>
        <?php endforeach; ?>
      </select>
      <input name="categoria" placeholder="Categoria" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <button class="w-full py-2 rounded-lg bg-brand-600 text-white font-semibold">Lançar</button>
    </form>
    <form method="post" action="<?= url('restaurante/' . $slug . '/financeiro/conta') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Conta</h2>
      <select name="conta_tipo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="pagar">A pagar</option>
        <option value="receber">A receber</option>
      </select>
      <input name="descricao" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="number" step="0.01" name="valor" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="date" name="vencimento" value="<?= date('Y-m-d') ?>" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <button class="w-full py-2 rounded-lg bg-slate-900 text-white font-semibold">Salvar conta</button>
    </form>
  </div>
</div>
