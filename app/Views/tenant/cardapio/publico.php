<div class="max-w-lg mx-auto py-8 px-4">
  <div class="text-center mb-8">
    <p class="font-display text-3xl"><?= e($restaurante['nome']) ?></p>
    <p class="text-slate-500">Mesa <?= e($mesa['numero']) ?> · Peça pelo celular</p>
  </div>

  <?php if ($msg = flash('success')): ?>
    <div class="mb-4 bg-teal-600 text-white px-4 py-3 rounded-lg text-sm"><?= e($msg) ?></div>
  <?php endif; ?>
  <?php if ($msg = flash('error')): ?>
    <div class="mb-4 bg-rose-600 text-white px-4 py-3 rounded-lg text-sm"><?= e($msg) ?></div>
  <?php endif; ?>

  <form method="post" action="<?= url('r/' . $slug . '/mesa/' . $mesa['qr_token']) ?>" class="space-y-8">
    <?= csrf_field() ?>
    <?php foreach ($categorias as $cat): ?>
      <?php $items = $porCat[$cat['id']] ?? []; if (!$items) continue; ?>
      <section>
        <h2 class="font-display text-xl mb-3 border-b pb-2"><?= e($cat['nome']) ?></h2>
        <div class="space-y-3">
          <?php foreach ($items as $p): ?>
            <label class="flex gap-3 items-start bg-white rounded-xl p-3 border border-slate-200 shadow-sm">
              <div class="flex-1">
                <p class="font-semibold"><?= e($p['nome']) ?></p>
                <p class="text-xs text-slate-500"><?= e($p['descricao'] ?? '') ?></p>
                <p class="text-brand-600 font-bold mt-1"><?= money($p['preco_venda']) ?></p>
              </div>
              <input type="hidden" name="produto_id[]" value="<?= (int)$p['id'] ?>">
              <input type="number" name="quantidade[]" value="0" min="0" class="w-16 rounded-lg border px-2 py-1 text-center">
            </label>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
    <textarea name="observacoes" rows="2" placeholder="Observações" class="w-full rounded-lg border px-3 py-2"></textarea>
    <button class="w-full py-3 rounded-xl bg-brand-600 text-white font-bold sticky bottom-4 shadow-lg">Enviar pedido</button>
  </form>
</div>
