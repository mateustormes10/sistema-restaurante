<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Acesso') ?> — <?= e(config('app.name')) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: { brand: { 500:'#0d9488', 600:'#0f766e', 700:'#115e59' } },
          fontFamily: {
            display: ['"Fraunces"', 'Georgia', 'serif'],
            sans: ['"DM Sans"', 'system-ui', 'sans-serif']
          }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="font-sans min-h-screen bg-gradient-to-br from-slate-100 via-teal-50 to-slate-200 text-slate-900 antialiased">
  <?php if ($msg = flash('success')): ?>
    <div class="fixed top-4 right-4 z-50 bg-teal-600 text-white px-4 py-3 rounded-lg shadow-lg toast"><?= e($msg) ?></div>
  <?php endif; ?>
  <?php if ($msg = flash('error')): ?>
    <div class="fixed top-4 right-4 z-50 bg-rose-600 text-white px-4 py-3 rounded-lg shadow-lg toast"><?= e($msg) ?></div>
  <?php endif; ?>
  <?= $content ?>
  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
