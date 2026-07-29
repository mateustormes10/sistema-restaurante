<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title>KDS — <?= e($restaurante['nome'] ?? '') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="font-sans bg-slate-950 text-white min-h-screen" data-slug="<?= e($slug) ?>" data-poll="<?= e(url('restaurante/' . $slug . '/kds/poll')) ?>" data-pedido-status="<?= e(url('restaurante/' . $slug . '/pedidos')) ?>">
  <?= $content ?>
  <script src="<?= asset('js/kds.js') ?>"></script>
</body>
</html>
