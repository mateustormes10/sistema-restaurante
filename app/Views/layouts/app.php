<!DOCTYPE html>
<html lang="pt-BR" class="<?= ($_SESSION['theme'] ?? ($restaurante['tema'] ?? 'light')) === 'dark' ? 'dark' : '' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($pageTitle ?? 'Painel') ?> — <?= e($restaurante['nome_fantasia'] ?? $restaurante['nome'] ?? '') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            brand: { 50:'#f0fdfa', 100:'#ccfbf1', 500:'#0d9488', 600:'#0f766e', 700:'#115e59' },
            surface: { DEFAULT:'#ffffff', dark:'#0f172a' }
          },
          fontFamily: {
            display: ['"Fraunces"', 'Georgia', 'serif'],
            sans: ['"DM Sans"', 'system-ui', 'sans-serif']
          }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
  <link rel="manifest" href="<?= url('manifest.webmanifest') ?>">
  <meta name="theme-color" content="#0d9488">
  <link rel="apple-touch-icon" href="<?= url('assets/icons/icon-192.png') ?>">
</head>
<body class="font-sans bg-slate-100 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased">
  <?php if ($msg = flash('success')): ?>
    <div class="fixed top-4 right-4 z-[60] max-w-sm bg-teal-600 text-white px-4 py-3 rounded-lg shadow-lg toast"><?= e($msg) ?></div>
  <?php endif; ?>
  <?php if ($msg = flash('error')): ?>
    <div class="fixed top-4 right-4 z-[60] max-w-sm bg-rose-600 text-white px-4 py-3 rounded-lg shadow-lg toast"><?= e($msg) ?></div>
  <?php endif; ?>

  <?php
    $homeHref = url(\App\Core\RoleGate::homePath($slug));
    $module = \App\Core\RoleGate::moduleFromPath($_SERVER['REQUEST_URI'] ?? '') ?? ($pageModule ?? '');
    [$metaTitle, $metaDesc] = $module ? \App\Core\RoleGate::pageMeta($module) : [null, null];
    $pageDescription = $pageDescription ?? $metaDesc;
    if (empty($pageTitle) && $metaTitle) {
        $pageTitle = $metaTitle;
    }
  ?>

  <div class="flex min-h-screen">
    <?php \App\Core\View::partial('tenant.partials.sidebar', compact('slug', 'restaurante', 'user', 'pageTitle')); ?>

    <div class="flex-1 flex flex-col min-w-0 w-full">
      <?php \App\Core\View::partial('tenant.partials.topbar', compact('slug', 'restaurante', 'user', 'pageTitle')); ?>
      <main class="flex-1 p-3 sm:p-4 md:p-6 lg:p-8 pb-24 lg:pb-8">
        <nav class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mb-3">
          <a href="<?= e($homeHref) ?>" class="hover:text-brand-600">Início</a>
          <?php if (!empty($pageTitle)): ?>
            <span class="mx-2">/</span>
            <span class="text-slate-800 dark:text-slate-200"><?= e($pageTitle) ?></span>
          <?php endif; ?>
        </nav>

        <?php if (!empty($pageDescription)): ?>
          <div class="mb-5 sm:mb-6 rounded-xl border border-teal-200/70 bg-teal-50/80 dark:bg-teal-950/30 dark:border-teal-900 px-4 py-3 sm:px-5 sm:py-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-teal-700 dark:text-teal-400 mb-1">Para que serve</p>
            <p class="text-sm text-slate-700 dark:text-slate-200 leading-relaxed"><?= e($pageDescription) ?></p>
          </div>
        <?php endif; ?>

        <?= $content ?>
      </main>
    </div>
  </div>

  <script src="<?= asset('js/app.js') ?>"></script>
  <script>
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('<?= url('sw.js') ?>').catch(() => {});
    }
  </script>
</body>
</html>
