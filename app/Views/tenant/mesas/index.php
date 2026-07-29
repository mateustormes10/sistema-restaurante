<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
  <div>
    <h1 class="font-display text-3xl">Mesas</h1>
    <p class="text-sm text-slate-500">Planta do salão — arraste para reorganizar</p>
  </div>
  <button type="button" onclick="document.getElementById('modal-mesa').classList.remove('hidden')" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold">Nova mesa</button>
</div>

<div class="flex flex-wrap gap-3 mb-4 text-xs">
  <?php foreach (['livre'=>'Livre','ocupada'=>'Ocupada','reservada'=>'Reservada','limpando'=>'Limpando','bloqueada'=>'Bloqueada'] as $st => $lb): ?>
    <span class="px-3 py-1 rounded-full mesa-<?= $st ?>"><?= $lb ?>: <?= (int)($contagem[$st] ?? 0) ?></span>
  <?php endforeach; ?>
</div>

<div id="floor-plan" class="relative bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 h-[480px] md:h-[560px] overflow-auto bg-[linear-gradient(to_right,#e2e8f022_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f022_1px,transparent_1px)] bg-[size:24px_24px]" data-pos-base="<?= e(url('restaurante/' . $slug . '/mesas')) ?>">
  <?php foreach ($mesas as $m): ?>
    <div class="mesa-chip mesa-<?= e($m['status']) ?> <?= (int)$m['vip'] ? 'mesa-vip' : '' ?>"
         data-draggable data-id="<?= (int)$m['id'] ?>" data-slug="<?= e($slug) ?>"
         data-x="<?= (int)$m['pos_x'] ?>" data-y="<?= (int)$m['pos_y'] ?>"
         style="left:<?= (int)$m['pos_x'] ?>px;top:<?= (int)$m['pos_y'] ?>px">
      <span class="text-lg font-bold"><?= e($m['numero']) ?></span>
      <span class="text-[10px] uppercase"><?= e($m['status']) ?></span>
      <span class="text-[10px] opacity-70"><?= (int)$m['capacidade'] ?>p</span>
      <div class="flex gap-1 mt-1" onclick="event.stopPropagation()">
        <form method="post" action="<?= url('restaurante/' . $slug . '/mesas/' . $m['id'] . '/abrir') ?>"><?= csrf_field() ?>
          <button class="text-[10px] px-1.5 py-0.5 bg-black/10 rounded" title="Abrir comanda">Abrir</button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="mt-6 overflow-x-auto bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800">
  <table class="w-full text-sm">
    <thead class="text-left text-slate-500 border-b dark:border-slate-700">
      <tr><th class="p-3">Nº</th><th>Capacidade</th><th>Área</th><th>Status</th><th>QR</th><th></th></tr>
    </thead>
    <tbody>
      <?php foreach ($mesas as $m): ?>
        <tr class="border-b border-slate-100 dark:border-slate-800">
          <td class="p-3 font-semibold"><?= e($m['numero']) ?></td>
          <td><?= (int)$m['capacidade'] ?></td>
          <td class="capitalize"><?= e($m['area']) ?></td>
          <td>
            <form method="post" action="<?= url('restaurante/' . $slug . '/mesas/' . $m['id'] . '/status') ?>" class="inline">
              <?= csrf_field() ?>
              <select name="status" onchange="this.form.submit()" class="text-xs rounded border dark:bg-slate-800 px-2 py-1">
                <?php foreach (['livre','reservada','ocupada','limpando','bloqueada'] as $st): ?>
                  <option value="<?= $st ?>" <?= $m['status']===$st?'selected':'' ?>><?= $st ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </td>
          <td><a class="text-brand-600 text-xs" target="_blank" href="<?= url('r/' . $slug . '/mesa/' . $m['qr_token']) ?>">Abrir cardápio</a></td>
          <td class="p-3 text-xs text-slate-400"><?= e(substr($m['qr_token'],0,8)) ?>…</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div id="modal-mesa" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 w-full max-w-md">
    <h3 class="font-semibold text-lg mb-4">Nova mesa</h3>
    <form method="post" action="<?= url('restaurante/' . $slug . '/mesas') ?>" class="space-y-3">
      <?= csrf_field() ?>
      <input name="numero" required placeholder="Número" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="capacidade" type="number" value="4" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <select name="area" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="interna">Área interna</option>
        <option value="externa">Área externa</option>
        <option value="vip">VIP</option>
      </select>
      <div class="flex gap-2 justify-end">
        <button type="button" onclick="document.getElementById('modal-mesa').classList.add('hidden')" class="px-4 py-2 rounded-lg border">Cancelar</button>
        <button class="px-4 py-2 rounded-lg bg-brand-600 text-white">Salvar</button>
      </div>
    </form>
  </div>
</div>
