<div class="flex flex-wrap justify-between gap-4 mb-6">
  <h1 class="font-display text-3xl">Cardápio</h1>
  <button type="button" onclick="document.getElementById('modal-prod').classList.remove('hidden')" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold">Novo produto</button>
</div>

<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
  <?php
  $catMap = [];
  foreach ($categorias as $c) { $catMap[$c['id']] = $c['nome']; }
  foreach ($produtos as $p):
  ?>
    <article class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-4 flex gap-3">
      <div class="w-16 h-16 rounded-lg bg-slate-100 dark:bg-slate-800 shrink-0 overflow-hidden">
        <?php if ($p['imagem']): ?><img src="<?= url($p['imagem']) ?>" alt="" class="w-full h-full object-cover"><?php endif; ?>
      </div>
      <div class="min-w-0 flex-1">
        <p class="font-semibold truncate"><?= e($p['nome']) ?></p>
        <p class="text-xs text-slate-500"><?= e($catMap[$p['categoria_id']] ?? 'Sem categoria') ?></p>
        <p class="text-brand-600 font-bold mt-1"><?= money($p['preco_venda']) ?></p>
        <form method="post" action="<?= url('restaurante/' . $slug . '/cardapio/produtos/' . $p['id'] . '/toggle') ?>" class="mt-2">
          <?= csrf_field() ?>
          <button class="text-xs <?= (int)$p['esgotado'] ? 'text-rose-600' : 'text-slate-500' ?>">
            <?= (int)$p['esgotado'] ? 'Esgotado — marcar disponível' : 'Marcar esgotado' ?>
          </button>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<div id="modal-prod" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
    <h3 class="font-semibold text-lg mb-4">Novo produto</h3>
    <form method="post" action="<?= url('restaurante/' . $slug . '/cardapio/produtos') ?>" enctype="multipart/form-data" class="space-y-3">
      <?= csrf_field() ?>
      <input name="nome" required placeholder="Nome" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <select name="categoria_id" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <?php foreach ($categorias as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= e($c['nome']) ?></option>
        <?php endforeach; ?>
      </select>
      <textarea name="descricao" rows="2" placeholder="Descrição" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
      <div class="grid grid-cols-2 gap-2">
        <input type="number" step="0.01" name="preco_custo" placeholder="Custo" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
        <input type="number" step="0.01" name="preco_venda" required placeholder="Venda" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      </div>
      <input type="number" name="tempo_preparo_min" value="15" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="file" name="imagem" accept="image/*" class="w-full text-sm">
      <div class="flex justify-end gap-2">
        <button type="button" onclick="document.getElementById('modal-prod').classList.add('hidden')" class="px-4 py-2 border rounded-lg">Cancelar</button>
        <button class="px-4 py-2 bg-brand-600 text-white rounded-lg">Salvar</button>
      </div>
    </form>
  </div>
</div>
