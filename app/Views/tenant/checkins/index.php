<div class="mb-6">
  <h1 class="font-display text-3xl">Check-in & Fila</h1>
  <p class="text-sm text-slate-500">Confirme presença e gerencie a espera com previsão de tempo</p>
</div>

<div class="grid xl:grid-cols-3 gap-6">
  <div class="xl:col-span-2 space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
      <h2 class="font-semibold mb-4">Check-ins de hoje</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="text-left text-slate-500 border-b dark:border-slate-700">
            <tr><th class="pb-2">Horário</th><th>Cliente/Mesa</th><th>Pessoas</th><th>Garçom</th><th>Espera</th></tr>
          </thead>
          <tbody>
            <?php foreach ($checkins as $ch): ?>
              <tr class="border-b border-slate-100 dark:border-slate-800">
                <td class="py-2"><?= e(date('H:i', strtotime($ch['horario_chegada']))) ?></td>
                <td><?= e($ch['cliente_nome'] ?? 'Avulso') ?> · Mesa <?= e($ch['mesa_numero'] ?? '—') ?></td>
                <td><?= (int)$ch['quantidade_pessoas'] ?></td>
                <td><?= e($ch['garcom_nome'] ?? '—') ?></td>
                <td><?= (int)($ch['minutos_espera'] ?? 0) ?> min</td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$checkins): ?><tr><td colspan="5" class="py-6 text-slate-400 text-center">Nenhum check-in</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
      <h2 class="font-semibold mb-4">Fila de espera</h2>
      <ul class="space-y-3">
        <?php foreach ($fila as $f): ?>
          <li class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-slate-800 pb-3">
            <div>
              <p class="font-medium"><?= e($f['nome']) ?> · <?= (int)$f['quantidade_pessoas'] ?>p</p>
              <p class="text-xs text-slate-500">Previsão ~<?= (int)($f['previsao_calc'] ?? $f['previsao_min'] ?? 0) ?> min · <?= e($f['status']) ?></p>
            </div>
            <form method="post" action="<?= url('restaurante/' . $slug . '/checkins/fila/' . $f['id'] . '/status') ?>" class="flex gap-1">
              <?= csrf_field() ?>
              <select name="status" class="text-xs rounded border dark:bg-slate-800">
                <?php foreach (['aguardando','chamado','atendido','cancelado'] as $st): ?>
                  <option value="<?= $st ?>" <?= $f['status']===$st?'selected':'' ?>><?= $st ?></option>
                <?php endforeach; ?>
              </select>
              <button class="text-xs px-2 py-1 bg-brand-600 text-white rounded">OK</button>
            </form>
          </li>
        <?php endforeach; ?>
        <?php if (!$fila): ?><li class="text-slate-400 text-sm">Fila vazia</li><?php endif; ?>
      </ul>
    </div>
  </div>

  <div class="space-y-6">
    <form method="post" action="<?= url('restaurante/' . $slug . '/checkins') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Confirmar presença</h2>
      <select name="reserva_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="">Reserva (opc.)</option>
        <?php foreach ($reservas as $r): ?>
          <option value="<?= (int)$r['id'] ?>"><?= e(substr($r['hora_reserva'],0,5)) ?> — <?= e($r['nome_cliente']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="cliente_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="">Cliente</option>
        <?php foreach ($clientes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nome']) ?></option><?php endforeach; ?>
      </select>
      <select name="mesa_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="">Mesa</option>
        <?php foreach ($mesas as $m): ?><option value="<?= (int)$m['id'] ?>">Mesa <?= e($m['numero']) ?></option><?php endforeach; ?>
      </select>
      <select name="garcom_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="">Garçom</option>
        <?php foreach ($garcons as $g): ?><option value="<?= (int)$g['id'] ?>"><?= e($g['nome']) ?></option><?php endforeach; ?>
      </select>
      <input type="number" name="quantidade_pessoas" value="2" min="1" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <button class="w-full py-2.5 rounded-lg bg-brand-600 text-white font-semibold">Check-in</button>
    </form>

    <form method="post" action="<?= url('restaurante/' . $slug . '/checkins/fila') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Entrar na fila</h2>
      <input name="nome" required placeholder="Nome" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="telefone" placeholder="Telefone" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="number" name="quantidade_pessoas" value="2" min="1" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <button class="w-full py-2.5 rounded-lg bg-slate-900 text-white font-semibold">Adicionar</button>
    </form>
  </div>
</div>
