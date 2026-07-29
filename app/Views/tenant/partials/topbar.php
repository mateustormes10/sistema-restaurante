<header class="sticky top-0 z-40 bg-white/80 dark:bg-slate-900/80 backdrop-blur border-b border-slate-200 dark:border-slate-800 px-4 md:px-6 h-16 flex items-center gap-4">
  <button type="button" id="btn-sidebar" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Menu">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
  </button>
  <div class="flex-1 max-w-md hidden sm:block">
    <input type="search" placeholder="Busca global (em breve)" class="w-full rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 py-2 text-sm" disabled>
  </div>
  <div class="ml-auto flex items-center gap-3">
    <button type="button" id="btn-theme" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800" title="Tema">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
    </button>
    <div class="text-right hidden md:block">
      <p class="text-sm font-medium leading-none"><?= e($user['nome'] ?? '') ?></p>
      <p class="text-xs text-slate-500 capitalize mt-0.5"><?= e($user['papel'] ?? '') ?></p>
    </div>
    <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?>
      <button class="text-sm text-slate-500 hover:text-rose-600">Sair</button>
    </form>
  </div>
</header>
