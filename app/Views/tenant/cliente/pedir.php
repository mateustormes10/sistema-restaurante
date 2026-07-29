<h1 class="font-display text-2xl sm:text-3xl mb-4 sm:mb-6">Fazer pedido</h1>

<form method="post" action="<?= url('restaurante/' . $slug . '/pedir') ?>" class="space-y-6">
  <?= csrf_field() ?>

  <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4">
    <?php foreach ($produtos as $p): ?>
      <label class="flex gap-3 items-start bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 cursor-pointer hover:border-teal-400 transition">
        <input type="checkbox" class="mt-1 produto-check rounded border-slate-300" data-id="<?= (int)$p['id'] ?>">
        <span class="min-w-0 flex-1">
          <span class="block font-medium text-slate-900 dark:text-slate-100"><?= e($p['nome']) ?></span>
          <?php if (!empty($p['descricao'])): ?>
            <span class="block text-xs text-slate-500 mt-0.5 line-clamp-2"><?= e($p['descricao']) ?></span>
          <?php endif; ?>
          <span class="block text-sm font-semibold text-teal-700 dark:text-teal-400 mt-2"><?= money($p['preco_venda']) ?></span>
          <span class="mt-2 flex items-center gap-2 opacity-50 pointer-events-none qty-wrap">
            <span class="text-xs text-slate-500">Qtd</span>
            <input type="number" min="1" value="1" class="w-16 rounded-lg border px-2 py-1 text-sm dark:bg-slate-800 qty-input" disabled>
          </span>
        </span>
      </label>
    <?php endforeach; ?>
  </div>

  <div id="hidden-itens"></div>

  <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5 space-y-3">
    <label class="block text-sm font-medium">Observações</label>
    <textarea name="observacoes" rows="2" placeholder="Ex.: sem cebola, ponto da carne..." class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-lg bg-brand-600 text-white font-semibold hover:bg-brand-700">
      Enviar pedido
    </button>
  </div>
</form>

<script>
(() => {
  const form = document.currentScript.previousElementSibling?.tagName === 'FORM'
    ? document.currentScript.previousElementSibling
    : document.querySelector('form[action*="/pedir"]');
  const hidden = document.getElementById('hidden-itens');

  document.querySelectorAll('.produto-check').forEach((cb) => {
    const wrap = cb.closest('label').querySelector('.qty-wrap');
    const qty = wrap.querySelector('.qty-input');
    const sync = () => {
      wrap.classList.toggle('opacity-50', !cb.checked);
      wrap.classList.toggle('pointer-events-none', !cb.checked);
      qty.disabled = !cb.checked;
    };
    cb.addEventListener('change', sync);
    sync();
  });

  form?.addEventListener('submit', () => {
    hidden.innerHTML = '';
    document.querySelectorAll('.produto-check:checked').forEach((cb) => {
      const qty = cb.closest('label').querySelector('.qty-input').value || 1;
      const id = document.createElement('input');
      id.type = 'hidden';
      id.name = 'produto_id[]';
      id.value = cb.dataset.id;
      const q = document.createElement('input');
      q.type = 'hidden';
      q.name = 'quantidade[]';
      q.value = qty;
      hidden.appendChild(id);
      hidden.appendChild(q);
    });
  });
})();
</script>
