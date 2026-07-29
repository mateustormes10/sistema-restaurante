<div class="flex flex-wrap justify-between gap-4 mb-6">
  <div>
    <h1 class="font-display text-3xl"><?= e($cliente['nome']) ?></h1>
    <p class="text-sm text-slate-500"><?= e($cliente['email'] ?? '') ?> · <?= e($cliente['telefone'] ?? '') ?></p>
  </div>
  <a href="<?= url('restaurante/' . $slug . '/clientes') ?>" class="text-sm text-brand-600">← Voltar</a>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-6">
  <div class="bg-teal-50 rounded-xl p-4"><p class="text-xs text-teal-700">Pontos fidelidade</p><p class="text-2xl font-bold"><?= (int)$cliente['pontos_fidelidade'] ?></p></div>
  <div class="bg-slate-100 dark:bg-slate-800 rounded-xl p-4"><p class="text-xs text-slate-500">Total gasto</p><p class="text-2xl font-bold"><?= money($cliente['total_gasto']) ?></p></div>
  <div class="bg-amber-50 rounded-xl p-4"><p class="text-xs text-amber-800">Última visita</p><p class="text-lg font-bold"><?= e($cliente['ultima_visita'] ?? '—') ?></p></div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
  <form method="post" action="<?= url('restaurante/' . $slug . '/clientes/' . $cliente['id']) ?>" enctype="multipart/form-data" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
    <?= csrf_field() ?><?= method_field('PUT') ?>
    <h2 class="font-semibold">Dados</h2>
    <input name="nome" value="<?= e($cliente['nome']) ?>" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="cpf" value="<?= e($cliente['cpf'] ?? '') ?>" placeholder="CPF" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input type="date" name="nascimento" value="<?= e($cliente['nascimento'] ?? '') ?>" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="telefone" value="<?= e($cliente['telefone'] ?? '') ?>" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="whatsapp" value="<?= e($cliente['whatsapp'] ?? '') ?>" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input type="email" name="email" value="<?= e($cliente['email'] ?? '') ?>" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <input name="endereco" value="<?= e($cliente['endereco'] ?? '') ?>" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <div class="grid grid-cols-2 gap-2">
      <input name="cidade" value="<?= e($cliente['cidade'] ?? '') ?>" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input name="estado" value="<?= e($cliente['estado'] ?? '') ?>" maxlength="2" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
    </div>
    <textarea name="alergias" placeholder="Alergias" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"><?= e($cliente['alergias'] ?? '') ?></textarea>
    <textarea name="preferencias" placeholder="Preferências" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"><?= e($cliente['preferencias'] ?? '') ?></textarea>
    <textarea name="observacoes" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"><?= e($cliente['observacoes'] ?? '') ?></textarea>
    <input type="file" name="foto" accept="image/*" class="text-sm">
    <button class="w-full py-2 rounded-lg bg-brand-600 text-white font-semibold">Salvar</button>
  </form>

  <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
    <h2 class="font-semibold mb-4">Histórico de pedidos</h2>
    <ul class="space-y-2 text-sm">
      <?php foreach ($pedidos as $p): ?>
        <li class="flex justify-between border-b border-slate-100 dark:border-slate-800 py-2">
          <span><?= e($p['codigo']) ?> · <?= e($p['tipo']) ?></span>
          <span><?= money($p['total']) ?></span>
        </li>
      <?php endforeach; ?>
      <?php if (!$pedidos): ?><li class="text-slate-400">Sem pedidos</li><?php endif; ?>
    </ul>
  </div>
</div>
