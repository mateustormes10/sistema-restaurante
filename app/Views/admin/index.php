<div class="grid sm:grid-cols-4 gap-4 mb-8">
  <div class="bg-white rounded-xl p-5 border"><p class="text-xs text-slate-500">Restaurantes</p><p class="text-3xl font-bold"><?= (int)$totais['restaurantes'] ?></p></div>
  <div class="bg-white rounded-xl p-5 border"><p class="text-xs text-slate-500">Ativos</p><p class="text-3xl font-bold"><?= (int)$totais['ativos'] ?></p></div>
  <div class="bg-white rounded-xl p-5 border"><p class="text-xs text-slate-500">Planos</p><p class="text-3xl font-bold"><?= (int)$totais['planos'] ?></p></div>
  <div class="bg-white rounded-xl p-5 border"><p class="text-xs text-slate-500">Assinaturas ativas</p><p class="text-3xl font-bold"><?= (int)$totais['assinaturas_ativas'] ?></p></div>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-8">
  <form method="post" action="<?= url('admin/notificacao-global') ?>" class="bg-white rounded-2xl border p-5 space-y-3 lg:col-span-1">
    <?= csrf_field() ?>
    <h2 class="font-semibold">Notificação global</h2>
    <input name="titulo" required placeholder="Título" class="w-full rounded-lg border px-3 py-2">
    <textarea name="mensagem" required rows="3" placeholder="Mensagem" class="w-full rounded-lg border px-3 py-2"></textarea>
    <button class="w-full py-2 rounded-lg bg-teal-600 text-white font-semibold">Enviar a todos</button>
  </form>

  <form method="post" action="<?= url('admin/cupons') ?>" class="bg-white rounded-2xl border p-5 space-y-3">
    <?= csrf_field() ?>
    <h2 class="font-semibold">Cupom SaaS global</h2>
    <input name="codigo" required placeholder="CODIGO" class="w-full rounded-lg border px-3 py-2 uppercase">
    <select name="tipo" class="w-full rounded-lg border px-3 py-2">
      <option value="percentual">Percentual</option>
      <option value="fixo">Fixo</option>
    </select>
    <input type="number" step="0.01" name="valor" required class="w-full rounded-lg border px-3 py-2">
    <button class="w-full py-2 rounded-lg bg-slate-900 text-white font-semibold">Criar</button>
  </form>

  <div class="bg-white rounded-2xl border p-5">
    <h2 class="font-semibold mb-3">Cupons globais</h2>
    <ul class="text-sm space-y-1">
      <?php foreach ($cupons as $c): ?>
        <li><code><?= e($c['codigo']) ?></code> — <?= e($c['tipo']) ?> <?= e($c['valor']) ?></li>
      <?php endforeach; ?>
      <?php if (!$cupons): ?><li class="text-slate-400">Nenhum</li><?php endif; ?>
    </ul>
  </div>
</div>

<div class="bg-white rounded-2xl border overflow-x-auto mb-8">
  <h2 class="font-semibold p-4 border-b">Restaurantes</h2>
  <table class="w-full text-sm">
    <thead class="text-left text-slate-500 border-b">
      <tr><th class="p-3">Restaurante</th><th>Slug</th><th>Plano</th><th>Assinatura</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      <?php foreach ($restaurantes as $r): ?>
        <tr class="border-b">
          <td class="p-3 font-medium"><?= e($r['nome']) ?></td>
          <td><a class="text-teal-700" href="<?= url('restaurante/' . $r['slug'] . '/login') ?>">/<?= e($r['slug']) ?></a></td>
          <td><?= e($r['plano_nome'] ?? '—') ?></td>
          <td><?= e($r['assinatura_status'] ?? '—') ?></td>
          <td><?= (int)$r['ativo'] ? 'Ativo' : 'Bloqueado' ?></td>
          <td class="p-3 flex gap-2">
            <form method="post" action="<?= url('admin/restaurantes/' . $r['id'] . '/toggle') ?>"><?= csrf_field() ?>
              <button class="text-xs px-2 py-1 rounded border"><?= (int)$r['ativo'] ? 'Bloquear' : 'Ativar' ?></button>
            </form>
            <form method="post" action="<?= url('admin/restaurantes/' . $r['id'] . '/delete') ?>" onsubmit="return confirm('Excluir (soft) este restaurante?')"><?= csrf_field() ?>
              <button class="text-xs px-2 py-1 rounded border text-rose-600">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
  <div class="bg-white rounded-2xl border p-5">
    <h2 class="font-semibold mb-3">Planos</h2>
    <?php foreach ($planos as $p): ?>
      <form method="post" action="<?= url('admin/planos/' . $p['id']) ?>" class="flex flex-wrap gap-2 items-end border-b py-3 text-sm">
        <?= csrf_field() ?>
        <div class="font-medium w-28"><?= e($p['nome']) ?></div>
        <input type="number" step="0.01" name="preco_mensal" value="<?= e($p['preco_mensal']) ?>" class="w-28 rounded border px-2 py-1">
        <input type="number" step="0.01" name="preco_anual" value="<?= e($p['preco_anual']) ?>" class="w-28 rounded border px-2 py-1">
        <label class="flex items-center gap-1"><input type="checkbox" name="ativo" value="1" <?= (int)$p['ativo']?'checked':'' ?>> Ativo</label>
        <button class="text-xs px-2 py-1 bg-slate-900 text-white rounded">Salvar</button>
      </form>
    <?php endforeach; ?>
  </div>
  <div class="bg-white rounded-2xl border p-5">
    <h2 class="font-semibold mb-3">Assinaturas recentes</h2>
    <ul class="text-sm space-y-2 max-h-64 overflow-y-auto">
      <?php foreach ($assinaturas as $a): ?>
        <li class="flex justify-between border-b pb-1">
          <span><?= e($a['restaurante_nome']) ?> · <?= e($a['plano_nome']) ?></span>
          <span class="capitalize text-xs"><?= e($a['status']) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<div class="bg-white rounded-2xl border p-5">
  <h2 class="font-semibold mb-3">Logs recentes</h2>
  <ul class="text-xs space-y-1 max-h-48 overflow-y-auto font-mono text-slate-600">
    <?php foreach ($logs as $l): ?>
      <li>[<?= e($l['created_at']) ?>] <?= e($l['nivel']) ?>/<?= e($l['canal']) ?> — <?= e($l['mensagem']) ?></li>
    <?php endforeach; ?>
    <?php if (!$logs): ?><li>Sem logs</li><?php endif; ?>
  </ul>
</div>
