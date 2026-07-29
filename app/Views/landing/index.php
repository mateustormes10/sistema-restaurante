<section id="inicio" class="hero-mesh min-h-screen pt-16 flex items-end pb-16 relative overflow-hidden">
  <div class="absolute inset-0 opacity-40" style="background-image:url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1600&q=80');background-size:cover;background-position:center;"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-transparent"></div>
  <div class="relative max-w-6xl mx-auto px-4 w-full text-white">
    <p class="font-display text-4xl md:text-6xl lg:text-7xl tracking-tight mb-2">MeuNegocio</p>
    <h1 class="text-xl md:text-2xl font-medium text-teal-100 max-w-xl mb-6">Sistema Completo para Restaurantes</h1>
    <p class="text-slate-200 max-w-lg mb-8 text-base md:text-lg">Mesas, comandas, cozinha, delivery e financeiro em uma plataforma SaaS moderna — cada restaurante no seu ambiente.</p>
    <div class="flex flex-wrap gap-3">
      <a href="<?= url('criar-restaurante') ?>" class="px-6 py-3 rounded-lg bg-teal-500 hover:bg-teal-400 text-slate-900 font-semibold">Teste Grátis</a>
      <a href="#demo" class="px-6 py-3 rounded-lg border border-white/40 hover:bg-white/10 font-semibold">Solicitar Demonstração</a>
    </div>
  </div>
</section>

<section id="recursos" class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-4">
    <h2 class="font-display text-3xl md:text-4xl mb-3">Recursos que aceleram a operação</h2>
    <p class="text-slate-600 mb-12 max-w-2xl">Do salão à cozinha, tudo conectado em tempo real com isolamento total entre empresas.</p>
    <div class="grid md:grid-cols-3 gap-8">
      <?php
      $recursos = [
        ['Planta de mesas', 'Arraste mesas, unifique comandas e acompanhe status ao vivo.'],
        ['KDS na cozinha', 'Painel exclusivo com prioridade, tempo e um clique para avançar.'],
        ['Cardápio QR', 'Cliente pede pelo celular sem app — QR individual por mesa.'],
        ['Pedidos omnichannel', 'Salão, balcão, retirada, delivery e WhatsApp no mesmo fluxo.'],
        ['Multiempresa', 'Milhares de restaurantes na mesma plataforma, dados 100% isolados.'],
        ['API REST', 'Pronta para iFood, pagamentos e impressoras térmicas.'],
      ];
      foreach ($recursos as [$t, $d]): ?>
        <article class="border-t-2 border-brand-500 pt-4">
          <h3 class="font-semibold text-lg mb-2"><?= e($t) ?></h3>
          <p class="text-slate-600 text-sm leading-relaxed"><?= e($d) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="demo" class="py-20 bg-slate-900 text-white overflow-hidden">
  <div class="max-w-6xl mx-auto px-4">
    <h2 class="font-display text-3xl md:text-4xl mb-3">Veja o sistema em ação</h2>
    <p class="text-slate-300 mb-10">Capturas do dashboard, mesas e cozinha.</p>
    <div class="grid md:grid-cols-3 gap-6">
      <div class="float-card rounded-xl bg-slate-800 p-4 border border-slate-700">
        <div class="h-40 rounded-lg bg-gradient-to-br from-teal-600/40 to-slate-700 mb-3 flex items-center justify-center text-sm text-teal-200">Dashboard</div>
        <p class="text-sm text-slate-300">Cards de pedidos, receita e ocupação.</p>
      </div>
      <div class="float-card rounded-xl bg-slate-800 p-4 border border-slate-700" style="animation-delay:.4s">
        <div class="h-40 rounded-lg bg-gradient-to-br from-amber-500/30 to-slate-700 mb-3 flex items-center justify-center text-sm text-amber-200">Planta de Mesas</div>
        <p class="text-sm text-slate-300">Status visual e drag-and-drop.</p>
      </div>
      <div class="float-card rounded-xl bg-slate-800 p-4 border border-slate-700" style="animation-delay:.8s">
        <div class="h-40 rounded-lg bg-gradient-to-br from-orange-500/30 to-slate-700 mb-3 flex items-center justify-center text-sm text-orange-200">KDS</div>
        <p class="text-sm text-slate-300">Fila da cozinha em tempo real.</p>
      </div>
    </div>
    <div class="mt-10">
      <a href="<?= url('restaurante/demo/login') ?>" class="inline-flex px-5 py-3 rounded-lg bg-teal-500 text-slate-900 font-semibold hover:bg-teal-400">Abrir demonstração</a>
      <p class="text-xs text-slate-400 mt-2">Login demo: admin@demo.com / admin123</p>
    </div>
  </div>
</section>

<section id="planos" class="py-20 bg-slate-50">
  <div class="max-w-6xl mx-auto px-4">
    <h2 class="font-display text-3xl md:text-4xl mb-3">Planos</h2>
    <p class="text-slate-600 mb-10">Comece grátis e escale quando precisar.</p>
    <div class="grid md:grid-cols-3 gap-6">
      <?php foreach ($planos as $i => $plano): ?>
        <article class="bg-white rounded-2xl p-6 border <?= $i === 1 ? 'border-brand-500 shadow-lg shadow-teal-100' : 'border-slate-200' ?>">
          <?php if ($i === 1): ?><p class="text-xs font-semibold text-brand-600 mb-2 uppercase tracking-wide">Mais popular</p><?php endif; ?>
          <h3 class="font-display text-2xl"><?= e($plano['nome']) ?></h3>
          <p class="text-slate-500 text-sm mt-1 mb-4"><?= e($plano['descricao']) ?></p>
          <p class="text-3xl font-bold mb-6"><?= (float)$plano['preco_mensal'] > 0 ? money($plano['preco_mensal']) : 'Grátis' ?><span class="text-sm font-normal text-slate-400">/mês</span></p>
          <a href="<?= url('criar-restaurante?plano=' . $plano['id']) ?>" class="block text-center py-2.5 rounded-lg <?= $i === 1 ? 'bg-brand-600 text-white' : 'bg-slate-900 text-white' ?> hover:opacity-90">Começar</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="clientes" class="py-16 bg-white">
  <div class="max-w-6xl mx-auto px-4 text-center">
    <h2 class="font-display text-3xl mb-8">Clientes</h2>
    <p class="text-slate-500 mb-8">Bares, pizzarias, hamburguerias, cafeterias e food trucks já operam com isolamento SaaS.</p>
    <div class="flex flex-wrap justify-center gap-8 text-slate-400 font-display text-xl">
      <span>Sabor Caseiro</span><span>Pizzaria Itália</span><span>Burger Prime</span><span>Café Aurora</span>
    </div>
  </div>
</section>

<section id="faq" class="py-16 bg-slate-50">
  <div class="max-w-3xl mx-auto px-4">
    <h2 class="font-display text-3xl mb-8">FAQ</h2>
    <details class="bg-white rounded-lg p-4 mb-3 border border-slate-200"><summary class="font-medium cursor-pointer">Posso testar sem cartão?</summary><p class="text-sm text-slate-600 mt-2">Sim. O plano Free e o trial de 30 dias não exigem pagamento.</p></details>
    <details class="bg-white rounded-lg p-4 mb-3 border border-slate-200"><summary class="font-medium cursor-pointer">Meus dados ficam misturados com outros restaurantes?</summary><p class="text-sm text-slate-600 mt-2">Não. Cada restaurante tem isolamento total por ambiente.</p></details>
    <details class="bg-white rounded-lg p-4 border border-slate-200"><summary class="font-medium cursor-pointer">Funciona no celular?</summary><p class="text-sm text-slate-600 mt-2">Sim — responsivo para desktop, tablet, Android e iPhone. Também instalável como PWA.</p></details>
  </div>
</section>

<section id="contato" class="relative py-20 overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900 to-teal-950"></div>
  <div class="absolute inset-0 opacity-30" style="background-image:radial-gradient(circle at 20% 20%, rgba(45,212,191,.25), transparent 40%),radial-gradient(circle at 80% 80%, rgba(13,148,136,.2), transparent 35%);"></div>
  <div class="relative max-w-6xl mx-auto px-4">
    <div class="grid lg:grid-cols-2 gap-10 items-center">
      <div class="text-white">
        <p class="text-teal-400 text-sm font-semibold uppercase tracking-wider mb-3">Fale conosco</p>
        <h2 class="font-display text-3xl md:text-4xl mb-4">Pronto para modernizar seu restaurante?</h2>
        <p class="text-slate-300 max-w-md mb-8">Nossa equipe ajuda na implantação, treinamento da equipe e configuração do seu ambiente.</p>
        <div class="space-y-3 text-sm text-slate-300">
          <p>contato@meunegocio.com.br</p>
          <p>(11) 3000-0000 · WhatsApp comercial</p>
          <p>Segunda a sábado · 9h às 19h</p>
        </div>
      </div>
      <div class="bg-white/5 backdrop-blur border border-white/10 rounded-2xl p-6 md:p-8 text-white">
        <h3 class="font-semibold text-lg mb-2">Comece em minutos</h3>
        <p class="text-sm text-slate-300 mb-6">Crie sua conta gratuita ou entre no painel se já for cliente.</p>
        <div class="flex flex-col sm:flex-row gap-3">
          <a href="<?= url('criar-restaurante') ?>" class="flex-1 text-center px-5 py-3 rounded-lg bg-teal-500 text-slate-900 font-semibold hover:bg-teal-400">Criar Restaurante</a>
          <a href="<?= url('login') ?>" class="flex-1 text-center px-5 py-3 rounded-lg border border-white/30 hover:bg-white/10 font-semibold">Fazer Login</a>
        </div>
      </div>
    </div>
  </div>
</section>
