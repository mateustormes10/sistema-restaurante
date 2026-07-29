<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? config('app.name')) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            brand: { 50:'#f0fdfa', 100:'#ccfbf1', 500:'#0d9488', 600:'#0f766e', 700:'#115e59', 900:'#134e4a' },
            ink: { 900:'#0c1222', 800:'#151c2e', 700:'#1e293b' }
          },
          fontFamily: {
            display: ['"Fraunces"', 'Georgia', 'serif'],
            sans: ['"DM Sans"', 'system-ui', 'sans-serif']
          }
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
  <link rel="manifest" href="<?= url('manifest.webmanifest') ?>">
  <meta name="theme-color" content="#0d9488">
</head>
<body class="font-sans bg-slate-50 text-ink-900 antialiased min-h-screen flex flex-col">
  <?php if ($msg = flash('success')): ?>
    <div class="fixed top-20 right-4 z-[60] bg-teal-600 text-white px-4 py-3 rounded-lg shadow-lg toast"><?= e($msg) ?></div>
  <?php endif; ?>
  <?php if ($msg = flash('error')): ?>
    <div class="fixed top-20 right-4 z-[60] bg-rose-600 text-white px-4 py-3 rounded-lg shadow-lg toast"><?= e($msg) ?></div>
  <?php endif; ?>

  <?php \App\Core\View::partial('landing.partials.header'); ?>

  <main class="flex-1">
    <?= $content ?>
  </main>

  <?php \App\Core\View::partial('landing.partials.footer'); ?>

  <script src="<?= asset('js/app.js') ?>"></script>
  <script>
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('<?= url('sw.js') ?>').catch(() => {});
    }
  </script>
</body>
</html>
