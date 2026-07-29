<footer class="bg-slate-950 text-slate-300 border-t border-slate-800">
  <div class="max-w-6xl mx-auto px-4 pt-16 pb-10">
    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12">
      <div class="lg:col-span-4">
        <a href="<?= url() ?>" class="font-display text-2xl text-white tracking-tight">MeuNegocio</a>
        <p class="mt-4 text-sm leading-relaxed text-slate-400 max-w-sm">
          Plataforma SaaS completa para restaurantes, bares, pizzarias e delivery.
          Cada negócio no seu ambiente — mesas, cozinha, estoque e financeiro conectados.
        </p>
        <div class="mt-6 flex gap-3">
          <a href="#" class="w-10 h-10 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center hover:border-teal-500 hover:text-teal-400 transition" aria-label="Instagram">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm5 5a5 5 0 100 10 5 5 0 000-10zm6.5-.9a1.1 1.1 0 110 2.2 1.1 1.1 0 010-2.2zM12 9a3 3 0 110 6 3 3 0 010-6z"/></svg>
          </a>
          <a href="#" class="w-10 h-10 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center hover:border-teal-500 hover:text-teal-400 transition" aria-label="LinkedIn">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M6.5 8.5A2 2 0 114.5 6.5a2 2 0 012 2zM4.7 20V10h3.6v10H4.7zm6-10h3.4v1.4h.1A3.7 3.7 0 0118 10c3 0 3.6 2 3.6 4.6V20h-3.6v-4.4c0-1.1 0-2.4-1.5-2.4s-1.7 1.1-1.7 2.3V20h-3.6V10z"/></svg>
          </a>
          <a href="#" class="w-10 h-10 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center hover:border-teal-500 hover:text-teal-400 transition" aria-label="YouTube">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23 7.5a3 3 0 00-2.1-2.1C19.2 5 12 5 12 5s-7.2 0-8.9.4A3 3 0 001 7.5 31 31 0 001 12a31 31 0 00.1 4.5 3 3 0 002.1 2.1C4.8 19 12 19 12 19s7.2 0 8.9-.4a3 3 0 002.1-2.1A31 31 0 0023 12a31 31 0 000-4.5zM10 15.5v-7l6 3.5-6 3.5z"/></svg>
          </a>
        </div>
      </div>

      <div class="lg:col-span-2">
        <h3 class="text-white text-sm font-semibold tracking-wide uppercase mb-4">Produto</h3>
        <ul class="space-y-3 text-sm">
          <li><a href="<?= url() ?>#recursos" class="hover:text-teal-400 transition">Recursos</a></li>
          <li><a href="<?= url() ?>#planos" class="hover:text-teal-400 transition">Planos</a></li>
          <li><a href="<?= url() ?>#demo" class="hover:text-teal-400 transition">Demonstração</a></li>
          <li><a href="<?= url() ?>#faq" class="hover:text-teal-400 transition">FAQ</a></li>
          <li><a href="<?= url('restaurante/demo/login') ?>" class="hover:text-teal-400 transition">Abrir demo</a></li>
        </ul>
      </div>

      <div class="lg:col-span-2">
        <h3 class="text-white text-sm font-semibold tracking-wide uppercase mb-4">Conta</h3>
        <ul class="space-y-3 text-sm">
          <li><a href="<?= url('login') ?>" class="hover:text-teal-400 transition">Login</a></li>
          <li><a href="<?= url('criar-restaurante') ?>" class="hover:text-teal-400 transition">Criar Restaurante</a></li>
          <li><a href="<?= url('recuperar-senha') ?>" class="hover:text-teal-400 transition">Recuperar senha</a></li>
          <li><a href="<?= url('restaurante/demo/login') ?>" class="hover:text-teal-400 transition">Acessar demo</a></li>
        </ul>
      </div>

      <div class="lg:col-span-4">
        <h3 class="text-white text-sm font-semibold tracking-wide uppercase mb-4">Contato</h3>
        <ul class="space-y-3 text-sm">
          <li class="flex gap-3">
            <span class="text-teal-500 mt-0.5">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.9 5.3a2 2 0 002.2 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </span>
            <a href="mailto:contato@meunegocio.com.br" class="hover:text-teal-400 transition">contato@meunegocio.com.br</a>
          </li>
          <li class="flex gap-3">
            <span class="text-teal-500 mt-0.5">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.3a1 1 0 01.9.6l1.5 3.4a1 1 0 01-.3 1.2L9 10.7a16 16 0 006.3 6.3l1.5-1.4a1 1 0 011.2-.3l3.4 1.5a1 1 0 01.6.9V19a2 2 0 01-2 2h-.5C9.6 21 3 14.4 3 6.5V6a2 2 0 010-1z"/></svg>
            </span>
            <a href="tel:+551130000000" class="hover:text-teal-400 transition">(11) 3000-0000</a>
          </li>
          <li class="flex gap-3">
            <span class="text-teal-500 mt-0.5">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.7 14.3A8 8 0 119.7 6.3M15 9h6v6"/></svg>
            </span>
            <span>WhatsApp Business · Seg–Sáb 9h–19h</span>
          </li>
          <li class="flex gap-3">
            <span class="text-teal-500 mt-0.5">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.7 16.7A8 8 0 116.3 6.3M12 8v4l3 3"/></svg>
            </span>
            <span>São Paulo · SP — Brasil</span>
          </li>
        </ul>
        <a href="<?= url('criar-restaurante') ?>" class="inline-flex mt-6 px-5 py-2.5 rounded-lg bg-teal-500 text-slate-900 text-sm font-semibold hover:bg-teal-400 transition">
          Começar teste grátis
        </a>
      </div>
    </div>
  </div>

  <div class="border-t border-slate-900">
    <div class="max-w-6xl mx-auto px-4 py-5 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between text-xs text-slate-500">
      <p>© <?= date('Y') ?> MeuNegocio — SaaS para Restaurantes. Todos os direitos reservados.</p>
      <div class="flex flex-wrap gap-4">
        <a href="#" class="hover:text-slate-300 transition">Termos de uso</a>
        <a href="#" class="hover:text-slate-300 transition">Privacidade</a>
        <a href="#" class="hover:text-slate-300 transition">LGPD</a>
        <a href="<?= url('login') ?>" class="hover:text-slate-300 transition">Área do cliente</a>
      </div>
    </div>
  </div>
</footer>
