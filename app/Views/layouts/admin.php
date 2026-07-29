<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin SaaS') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="font-sans bg-slate-100 text-slate-900">
  <?php if ($msg = flash('success')): ?><div class="fixed top-4 right-4 bg-teal-600 text-white px-4 py-2 rounded toast"><?= e($msg) ?></div><?php endif; ?>
  <header class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center">
    <div>
      <p class="text-xs uppercase tracking-widest text-teal-300">Painel SaaS</p>
      <h1 class="text-xl font-bold"><?= e(config('app.name')) ?></h1>
    </div>
    <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?>
      <button class="text-sm text-slate-300 hover:text-white">Sair</button>
    </form>
  </header>
  <main class="max-w-6xl mx-auto p-6"><?= $content ?></main>
</body>
</html>
