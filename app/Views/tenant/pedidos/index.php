<div class="flex flex-wrap justify-between gap-4 mb-6">
  <h1 class="font-display text-3xl">Pedidos</h1>
  <a href="<?= url('restaurante/' . $slug . '/pedidos/novo') ?>" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold">Novo pedido</a>
</div>

<form class="flex flex-wrap gap-2 mb-4" method="get">
  <select name="status" class="rounded-lg border px-3 py-2 text-sm dark:bg-slate-800" onchange="this.form.submit()">
    <option value="">Todos status</option>
    <?php foreach (['recebido','aceito','preparando','pronto','saiu_entrega','entregue','cancelado'] as $st): ?>
      <option value="<?= $st ?>" <?= ($filtro_status??'')===$st?'selected':'' ?>><?= $st ?></option>
    <?php endforeach; ?>
  </select>
  <select name="tipo" class="rounded-lg border px-3 py-2 text-sm dark:bg-slate-800" onchange="this.form.submit()">
    <option value="">Todos tipos</option>
    <?php foreach (['salao','delivery','retirada','balcao'] as $tp): ?>
      <option value="<?= $tp ?>" <?= ($filtro_tipo??'')===$tp?'selected':'' ?>><?= $tp ?></option>
    <?php endforeach; ?>
  </select>
</form>

<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="text-left text-slate-500 border-b dark:border-slate-700">
      <tr>
        <th class="p-3">Código</th><th>Mesa</th><th>Tipo</th><th>Status</th><th>Itens</th><th>Total</th><th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($pedidos as $p): ?>
        <tr class="border-b border-slate-100 dark:border-slate-800 align-top">
          <td class="p-3 font-semibold"><?= e($p['codigo']) ?></td>
          <td><?= e($p['mesa_numero'] ?? '—') ?></td>
          <td class="capitalize"><?= e($p['tipo']) ?></td>
          <td><span class="text-xs px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 capitalize"><?= e($p['status']) ?></span></td>
          <td class="text-xs text-slate-500"><?= count($p['itens'] ?? []) ?> itens</td>
          <td><?= money($p['total']) ?></td>
          <td class="p-3">
            <form method="post" action="<?= url('restaurante/' . $slug . '/pedidos/' . $p['id'] . '/status') ?>" class="flex gap-1">
              <?= csrf_field() ?>
              <select name="status" class="text-xs rounded border dark:bg-slate-800">
                <?php foreach (['recebido','aceito','preparando','pronto','saiu_entrega','entregue','cancelado'] as $st): ?>
                  <option value="<?= $st ?>" <?= $p['status']===$st?'selected':'' ?>><?= $st ?></option>
                <?php endforeach; ?>
              </select>
              <button class="text-xs px-2 py-1 bg-brand-600 text-white rounded">OK</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$pedidos): ?><tr><td colspan="7" class="p-8 text-center text-slate-400">Nenhum pedido</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
