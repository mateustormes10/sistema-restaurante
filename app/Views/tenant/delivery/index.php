<div class="mb-6">
  <h1 class="font-display text-3xl">Delivery</h1>
  <p class="text-sm text-slate-500">Entregadores, bairros, rotas e status</p>
</div>

<div class="grid xl:grid-cols-3 gap-6">
  <div class="xl:col-span-2 space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
      <h2 class="font-semibold mb-4">Entregas ativas</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="text-left text-slate-500 border-b dark:border-slate-700">
            <tr><th class="pb-2">Pedido</th><th>Entregador</th><th>Endereço</th><th>Taxa</th><th>Status</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($entregas as $e): ?>
              <tr class="border-b border-slate-100 dark:border-slate-800 align-top">
                <td class="py-2 font-medium"><?= e($e['pedido_codigo']) ?><div class="text-xs text-slate-400"><?= money($e['pedido_total']) ?></div></td>
                <td><?= e($e['entregador_nome'] ?? '—') ?></td>
                <td class="max-w-[180px] text-xs"><?= e($e['endereco']) ?></td>
                <td><?= money($e['taxa']) ?></td>
                <td class="capitalize text-xs"><?= e($e['status']) ?></td>
                <td>
                  <form method="post" action="<?= url('restaurante/' . $slug . '/delivery/entregas/' . $e['id'] . '/status') ?>" class="flex gap-1">
                    <?= csrf_field() ?>
                    <select name="status" class="text-xs rounded border dark:bg-slate-800">
                      <?php foreach (['pendente','a_caminho','entregue','cancelada'] as $st): ?>
                        <option value="<?= $st ?>" <?= $e['status']===$st?'selected':'' ?>><?= $st ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button class="text-xs px-2 py-1 bg-brand-600 text-white rounded">OK</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$entregas): ?><tr><td colspan="6" class="py-6 text-center text-slate-400">Nenhuma entrega ativa</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="mt-4 p-3 rounded-lg bg-slate-50 dark:bg-slate-800 text-xs text-slate-500">
        Mapa / rotas: integração Google Maps preparada (stub). Coordenadas podem ser gravadas em latitude/longitude da entrega.
      </div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
      <h2 class="font-semibold mb-4">Pedidos delivery na fila</h2>
      <ul class="space-y-2 text-sm">
        <?php foreach ($pedidos as $p): ?>
          <li class="flex flex-wrap justify-between gap-2 border-b border-slate-100 dark:border-slate-800 py-2">
            <span><?= e($p['codigo']) ?> · <?= e($p['status']) ?> · <?= money($p['total']) ?></span>
            <form method="post" action="<?= url('restaurante/' . $slug . '/delivery/entregas') ?>" class="flex gap-1 items-center">
              <?= csrf_field() ?>
              <input type="hidden" name="pedido_id" value="<?= (int)$p['id'] ?>">
              <input type="hidden" name="endereco" value="<?= e($p['endereco_entrega'] ?? '') ?>">
              <input type="hidden" name="taxa" value="<?= e($p['taxa_entrega']) ?>">
              <select name="entregador_id" class="text-xs rounded border dark:bg-slate-800">
                <option value="">Entregador</option>
                <?php foreach ($entregadores as $d): ?><option value="<?= (int)$d['id'] ?>"><?= e($d['nome']) ?></option><?php endforeach; ?>
              </select>
              <button class="text-xs px-2 py-1 bg-slate-900 text-white rounded">Despachar</button>
            </form>
          </li>
        <?php endforeach; ?>
        <?php if (!$pedidos): ?><li class="text-slate-400">Sem pedidos delivery abertos</li><?php endif; ?>
      </ul>
    </div>
  </div>

  <div class="space-y-6">
    <form method="post" action="<?= url('restaurante/' . $slug . '/delivery/entregadores') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Novo entregador</h2>
      <input name="nome" required placeholder="Nome" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="telefone" placeholder="Telefone" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="veiculo" placeholder="Veículo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="placa" placeholder="Placa" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <button class="w-full py-2 rounded-lg bg-brand-600 text-white font-semibold">Salvar</button>
    </form>
    <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
      <h2 class="font-semibold mb-3">Entregadores</h2>
      <ul class="text-sm space-y-1">
        <?php foreach ($entregadores as $d): ?>
          <li><?= e($d['nome']) ?> · <?= e($d['telefone'] ?? '') ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <form method="post" action="<?= url('restaurante/' . $slug . '/delivery/bairros') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Bairro atendido</h2>
      <input name="nome" required placeholder="Bairro" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="number" step="0.01" name="taxa" value="8" placeholder="Taxa" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="number" name="tempo_estimado_min" value="40" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <button class="w-full py-2 rounded-lg bg-slate-900 text-white font-semibold">Adicionar</button>
    </form>
    <ul class="text-sm space-y-1 px-1">
      <?php foreach ($bairros as $b): ?>
        <li class="flex justify-between"><span><?= e($b['nome']) ?></span><span><?= money($b['taxa']) ?> · <?= (int)$b['tempo_estimado_min'] ?>min</span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
