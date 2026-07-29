<div class="mb-6">
  <h1 class="font-display text-3xl">Funcionários</h1>
  <p class="text-sm text-slate-500">Cadastro, papéis e escalas</p>
</div>

<div class="grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-left text-slate-500 border-b dark:border-slate-700">
          <tr><th class="p-3">Nome</th><th>Cargo</th><th>Papel</th><th>Telefone</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($funcionarios as $f): ?>
            <tr class="border-b border-slate-100 dark:border-slate-800">
              <td class="p-3 font-medium"><?= e($f['nome']) ?></td>
              <td><?= e($f['cargo'] ?? '—') ?></td>
              <td class="capitalize"><?= e($f['papel'] ?? '—') ?></td>
              <td><?= e($f['telefone'] ?? '—') ?></td>
              <td><?= (int)$f['ativo'] ? 'Ativo' : 'Inativo' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5">
      <h2 class="font-semibold mb-3">Escalas próximas</h2>
      <ul class="text-sm space-y-2">
        <?php foreach ($escalas as $e): ?>
          <li class="flex justify-between border-b border-slate-100 dark:border-slate-800 py-1">
            <span><?= e($e['data']) ?> · <?= e($e['funcionario_nome']) ?> · <?= e($e['turno']) ?> / <?= e($e['tipo']) ?></span>
            <span class="text-xs text-slate-400"><?= e(($e['hora_entrada'] ?? '') . '–' . ($e['hora_saida'] ?? '')) ?></span>
          </li>
        <?php endforeach; ?>
        <?php if (!$escalas): ?><li class="text-slate-400">Sem escalas</li><?php endif; ?>
      </ul>
    </div>
  </div>

  <div class="space-y-6">
    <form method="post" action="<?= url('restaurante/' . $slug . '/funcionarios') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Novo funcionário</h2>
      <input name="nome" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="Nome">
      <input name="cpf" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="CPF">
      <input name="cargo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="Cargo">
      <input name="telefone" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="Telefone">
      <input type="email" name="email" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="E-mail">
      <input type="date" name="data_admissao" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <input type="number" step="0.01" name="salario" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800" placeholder="Salário">
      <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="criar_usuario" value="1"> Criar usuário de acesso</label>
      <select name="papel" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <?php foreach (['garcom','caixa','cozinha','entregador','financeiro','gerente','administrador'] as $papel): ?>
          <option value="<?= $papel ?>"><?= $papel ?></option>
        <?php endforeach; ?>
      </select>
      <input type="password" name="senha" placeholder="Senha (se criar usuário)" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <button class="w-full py-2 rounded-lg bg-brand-600 text-white font-semibold">Salvar</button>
    </form>

    <form method="post" action="<?= url('restaurante/' . $slug . '/funcionarios/escalas') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3">
      <?= csrf_field() ?>
      <h2 class="font-semibold">Nova escala</h2>
      <select name="funcionario_id" required class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <?php foreach ($funcionarios as $f): ?><option value="<?= (int)$f['id'] ?>"><?= e($f['nome']) ?></option><?php endforeach; ?>
      </select>
      <input type="date" name="data" value="<?= date('Y-m-d') ?>" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <select name="turno" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="manha">Manhã</option><option value="tarde">Tarde</option><option value="noite">Noite</option><option value="integral">Integral</option>
      </select>
      <select name="tipo" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
        <option value="trabalho">Trabalho</option><option value="folga">Folga</option><option value="ferias">Férias</option><option value="extra">Hora extra</option>
      </select>
      <div class="grid grid-cols-2 gap-2">
        <input type="time" name="hora_entrada" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
        <input type="time" name="hora_saida" class="rounded-lg border px-3 py-2 dark:bg-slate-800">
      </div>
      <button class="w-full py-2 rounded-lg bg-slate-900 text-white font-semibold">Adicionar</button>
    </form>
  </div>
</div>
