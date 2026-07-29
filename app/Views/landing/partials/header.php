<?php
$navHome = url();
$reqPath = rtrim('/' . trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/', '/'), '/') ?: '/';
$basePath = rtrim((string) (parse_url((string) config('app.url', ''), PHP_URL_PATH) ?: ''), '/') ?: '';
$isLandingHome = ($reqPath === $basePath || $reqPath === '/');
$section = static function (string $id) use ($isLandingHome, $navHome): string {
    return $isLandingHome ? '#' . $id : $navHome . '#' . $id;
};
?>
<header class="fixed top-0 inset-x-0 z-50 bg-white/85 backdrop-blur-md border-b border-slate-200/80">
  <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
    <a href="<?= e($navHome) ?>" class="font-display text-xl text-ink-900 tracking-tight">MeuNegocio</a>
    <nav class="hidden lg:flex items-center gap-6 text-sm text-slate-600">
      <a href="<?= e($section('inicio')) ?>" class="hover:text-brand-600 transition">Início</a>
      <a href="<?= e($section('recursos')) ?>" class="hover:text-brand-600 transition">Recursos</a>
      <a href="<?= e($section('planos')) ?>" class="hover:text-brand-600 transition">Planos</a>
      <a href="<?= e($section('clientes')) ?>" class="hover:text-brand-600 transition">Clientes</a>
      <a href="<?= e($section('demo')) ?>" class="hover:text-brand-600 transition">Demonstração</a>
      <a href="<?= e($section('faq')) ?>" class="hover:text-brand-600 transition">FAQ</a>
      <a href="<?= e($section('contato')) ?>" class="hover:text-brand-600 transition">Contato</a>
    </nav>
    <div class="flex items-center gap-2 shrink-0">
      <a href="<?= url('login') ?>" class="text-sm px-3 py-2 text-slate-700 hover:text-brand-700 font-medium">Login</a>
      <a href="<?= url('criar-restaurante') ?>" class="text-sm px-4 py-2 rounded-lg bg-brand-600 text-white hover:bg-brand-700 font-semibold shadow-sm shadow-teal-900/10">Criar Restaurante</a>
    </div>
  </div>
</header>
