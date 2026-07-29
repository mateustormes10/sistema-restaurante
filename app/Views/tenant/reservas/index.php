<div class="flex flex-wrap justify-between gap-4 mb-6">
  <h1 class="font-display text-3xl">Reservas</h1>
  <form method="get" class="flex gap-2 items-center">
    <input type="date" name="data" value="<?= e($dataFiltro) ?>" class="rounded-lg border px-3 py-2 text-sm dark:bg-slate-800" onchange="this.form.submit()">
  </form>
</div>

<div class="grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="text-left text-slate-500 border-b dark:border-slate-700">
        <tr><th class="p-3">Horário</th><th>Cliente</th><th>Pessoas</th><th>Mesa</th><th>Status</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($reservas as $r): ?>
          <tr class="border-b border-slate-100 dark:border-slate-800">
            <td class="p-3 font-medium"><?= e(substr($r['hora_reserva'], 0, 5)) ?></td>
            <td>
              <?= e($r['nome_cliente']) ?>
              <?php if ((int)$r['aniversario']): ?><span class="text-xs text-amber-600">🎂</span><?php endif; ?>
              <div class="text-xs text-slate-400"><?= e($r['telefone'] ?? '') ?></div>
            </td>
            <td><?= (int)$r['quantidade_pessoas'] ?></td>
            <td><?= e($r['mesa_numero'] ?? '—') ?></td>
            <td><span class="text-xs capitalize px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800"><?= e($r['status']) ?></span></td>
            <td class="p-3">
              <form method="post" action="<?= url('restaurante/' . $slug . '/reservas/' . $r['id'] . '/status') ?>" class="flex gap-1">
                <?= csrf_field() ?>
                <select name="status" class="text-xs rounded border dark:bg-slate-800">
                  <?php foreach (['agendada','confirmada','em_espera','cancelada','finalizada'] as $st): ?>
                    <option value="<?= $st ?>" <?= $r['status']===$st?'selected':'' ?>><?= $st ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="text-xs px-2 py-1 bg-brand-600 text-white rounded">OK</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$reservas): ?><tr><td colspan="6" class="p-8 text-center text-slate-400">Nenhuma reserva neste dia</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <form method="post" action="<?= url('restaurante/' . $slug . '/reservas') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3 h-fit">
    <?= csrf_field() ?>
    <h2 class="font-semibold">Nova reserva</h2>
    <input name="nome_cliente" required placeholder="Nome *" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="telefone" placeholder="Telefone" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <select name="cliente_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <option value="">Cliente cadastrado (opc.)</option>
      <?php foreach ($clientes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nome']) ?></option><?php endforeach; ?>
    </select>
    <input type="number" name="quantidade_pessoas" value="2" min="1" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <select name="mesa_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <option value="">Mesa</option>
      <?php foreach ($mesas as $m): ?><option value="<?= (int)$m['id'] ?>">Mesa <?= e($m['numero']) ?></option><?php endforeach; ?>
    </select>
    <input type="date" name="data_reserva" value="<?= e($dataFiltro) ?>" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input type="time" name="hora_reserva" value="19:00" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <select name="area" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <option value="interna">Área interna</option>
      <option value="externa">Área externa</option>
      <option value="vip">VIP</option>
    </select>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="aniversario" value="1"> Aniversário</label>
    <textarea name="observacoes" rows="2" placeholder="Observações" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
    <button class="w-full py-2.5 rounded-lg bg-brand-600 text-white font-semibold">Agendar</button>
  </form>
</div>
