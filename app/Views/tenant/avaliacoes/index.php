<div class="mb-6">
  <h1 class="font-display text-3xl">Avaliações</h1>
  <p class="text-sm text-slate-500">Atendimento, comida, ambiente, tempo e limpeza</p>
</div>

<div class="grid sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
  <?php
  $cards = [
    ['Geral', $media['geral'] ?? 0],
    ['Atendimento', $media['atendimento'] ?? 0],
    ['Comida', $media['comida'] ?? 0],
    ['Ambiente', $media['ambiente'] ?? 0],
    ['Tempo', $media['tempo'] ?? 0],
    ['Limpeza', $media['limpeza'] ?? 0],
  ];
  foreach ($cards as [$label, $val]): ?>
    <div class="rounded-xl bg-white dark:bg-slate-900 border p-4 text-center">
      <p class="text-xs text-slate-500"><?= e($label) ?></p>
      <p class="text-2xl font-bold"><?= number_format((float)$val, 1, ',', '.') ?></p>
    </div>
  <?php endforeach; ?>
</div>

<div class="grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 space-y-4">
    <?php foreach ($avaliacoes as $a): ?>
      <article class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
        <div class="flex justify-between gap-3 mb-2">
          <div>
            <p class="font-semibold"><?= e($a['cliente_nome'] ?? 'Anônimo') ?></p>
            <p class="text-xs text-slate-500"><?= e($a['pedido_codigo'] ?? '') ?> · <?= e($a['created_at']) ?></p>
          </div>
          <p class="text-xl font-bold text-brand-600"><?= number_format((float)$a['nota_geral'], 1) ?></p>
        </div>
        <p class="text-xs text-slate-500 mb-2">
          Atend. <?= (int)$a['nota_atendimento'] ?> · Comida <?= (int)$a['nota_comida'] ?> · Amb. <?= (int)$a['nota_ambiente'] ?>
          · Tempo <?= (int)$a['nota_tempo'] ?> · Limp. <?= (int)$a['nota_limpeza'] ?>
        </p>
        <?php if ($a['comentario']): ?><p class="text-sm mb-3"><?= e($a['comentario']) ?></p><?php endif; ?>
        <?php if ($a['resposta']): ?>
          <div class="rounded-lg bg-slate-50 dark:bg-slate-800 p-3 text-sm"><strong>Resposta:</strong> <?= e($a['resposta']) ?></div>
        <?php else: ?>
          <form method="post" action="<?= url('restaurante/' . $slug . '/avaliacoes/' . $a['id'] . '/responder') ?>" class="flex gap-2 mt-2">
            <?= csrf_field() ?>
            <input name="resposta" required placeholder="Responder..." class="flex-1 rounded-lg border px-3 py-2 text-sm dark:bg-slate-800">
            <button class="px-3 py-2 rounded-lg bg-brand-600 text-white text-sm">Enviar</button>
          </form>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
    <?php if (!$avaliacoes): ?><p class="text-slate-400">Nenhuma avaliação ainda.</p><?php endif; ?>
  </div>

  <form method="post" action="<?= url('restaurante/' . $slug . '/avaliacoes') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3 h-fit">
    <?= csrf_field() ?>
    <h2 class="font-semibold">Registrar avaliação</h2>
    <select name="cliente_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <option value="">Cliente</option>
      <?php foreach ($clientes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nome']) ?></option><?php endforeach; ?>
    </select>
    <select name="pedido_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <option value="">Pedido</option>
      <?php foreach ($pedidos as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['codigo']) ?></option><?php endforeach; ?>
    </select>
    <?php foreach (['nota_atendimento'=>'Atendimento','nota_comida'=>'Comida','nota_ambiente'=>'Ambiente','nota_tempo'=>'Tempo','nota_limpeza'=>'Limpeza'] as $name => $label): ?>
      <label class="text-sm flex justify-between items-center gap-2"><?= e($label) ?>
        <input type="number" name="<?= $name ?>" min="1" max="5" value="5" class="w-20 rounded border px-2 py-1 dark:bg-slate-800">
      </label>
    <?php endforeach; ?>
    <textarea name="comentario" rows="3" placeholder="Comentário" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
    <button class="w-full py-2 rounded-lg bg-brand-600 text-white font-semibold">Salvar</button>
  </form>
</div>
