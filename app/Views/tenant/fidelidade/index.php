<div class="mb-6">
  <h1 class="font-display text-3xl">Fidelidade</h1>
  <p class="text-sm text-slate-500">Pontos, cashback, cupons e aniversariantes</p>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-6">
  <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border overflow-x-auto">
    <h2 class="font-semibold p-4 border-b dark:border-slate-800">Ranking de pontos</h2>
    <table class="w-full text-sm">
      <thead class="text-left text-slate-500 border-b dark:border-slate-700"><tr><th class="p-3">Cliente</th><th>Pontos</th><th>Total gasto</th></tr></thead>
      <tbody>
        <?php foreach ($top as $c): ?>
          <tr class="border-b border-slate-100 dark:border-slate-800">
            <td class="p-3"><?= e($c['nome']) ?></td>
            <td class="font-bold text-brand-600"><?= (int)$c['pontos_fidelidade'] ?></td>
            <td><?= money($c['total_gasto']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="bg-amber-50 rounded-2xl border border-amber-100 p-5">
    <h2 class="font-semibold mb-3">Aniversariantes do mês</h2>
    <ul class="text-sm space-y-2">
      <?php foreach ($aniversariantes as $a): ?>
        <li><?= e($a['nome']) ?> · <?= e(date('d/m', strtotime($a['nascimento']))) ?></li>
      <?php endforeach; ?>
      <?php if (!$aniversariantes): ?><li class="text-slate-500">Nenhum neste mês</li><?php endif; ?>
    </ul>
  </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
  <form method="post" action="<?= url('restaurante/' . $slug . '/fidelidade/pontos') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
    <?= csrf_field() ?>
    <h2 class="font-semibold">Lançar pontos / cashback</h2>
    <select name="cliente_id" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <?php foreach ($clientes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nome']) ?> (<?= (int)$c['pontos_fidelidade'] ?> pts)</option><?php endforeach; ?>
    </select>
    <select name="movimento" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <option value="credito">Crédito</option>
      <option value="debito">Débito</option>
    </select>
    <input type="number" name="pontos" value="10" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="Pontos">
    <input type="number" step="0.01" name="cashback" value="0" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="Cashback R$">
    <input name="descricao" placeholder="Descrição / indicação / promoção" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <button class="w-full py-2 rounded-lg bg-brand-600 text-white font-semibold">Salvar</button>
  </form>

  <form method="post" action="<?= url('restaurante/' . $slug . '/fidelidade/cupons') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
    <?= csrf_field() ?>
    <h2 class="font-semibold">Novo cupom</h2>
    <input name="codigo" required placeholder="CODIGO" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800 uppercase">
    <select name="tipo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <option value="percentual">Percentual</option>
      <option value="fixo">Valor fixo</option>
      <option value="frete">Frete</option>
    </select>
    <input type="number" step="0.01" name="valor" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input type="number" name="uso_maximo" placeholder="Uso máximo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input type="datetime-local" name="valido_ate" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <button class="w-full py-2 rounded-lg bg-slate-900 text-white font-semibold">Criar cupom</button>
  </form>

  <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
    <h2 class="font-semibold mb-3">Cupons</h2>
    <ul class="text-sm space-y-2">
      <?php foreach ($cupons as $c): ?>
        <li class="flex justify-between items-center gap-2 border-b border-slate-100 dark:border-slate-800 pb-2">
          <span><code><?= e($c['codigo']) ?></code> · <?= e($c['tipo']) ?> <?= e($c['valor']) ?></span>
          <?php if ($c['restaurante_id']): ?>
            <form method="post" action="<?= url('restaurante/' . $slug . '/fidelidade/cupons/' . $c['id'] . '/toggle') ?>">
              <?= csrf_field() ?>
              <button class="text-xs <?= (int)$c['ativo'] ? 'text-teal-600' : 'text-rose-600' ?>"><?= (int)$c['ativo'] ? 'Ativo' : 'Inativo' ?></button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<div class="mt-6 bg-white dark:bg-slate-900 rounded-2xl border p-5">
  <h2 class="font-semibold mb-3">Movimentações</h2>
  <ul class="text-sm space-y-2 max-h-64 overflow-y-auto">
    <?php foreach ($movs as $m): ?>
      <li class="flex justify-between border-b border-slate-100 dark:border-slate-800 py-1">
        <span><?= e($m['cliente_nome']) ?> · <?= e($m['movimento']) ?> <?= (int)$m['pontos'] ?> pts</span>
        <span class="text-xs text-slate-400"><?= e($m['created_at']) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
