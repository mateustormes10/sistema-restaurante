(() => {
  const slug = document.body.dataset.slug;
  const pollUrl = document.body.dataset.poll;
  const pedidoBase = document.body.dataset.pedidoStatus;
  const grid = document.getElementById('kds-grid');
  if (!grid || !slug || !pollUrl) return;

  const statusNext = {
    recebido: 'aceito',
    aceito: 'preparando',
    preparando: 'pronto',
    pronto: 'entregue',
  };

  const statusLabel = {
    recebido: 'Recebido',
    aceito: 'Aceito',
    preparando: 'Preparando',
    pronto: 'Pronto',
    entregue: 'Entregue',
  };

  const statusColor = {
    recebido: 'border-amber-400',
    aceito: 'border-sky-400',
    preparando: 'border-orange-500',
    pronto: 'border-emerald-400',
  };

  function elapsed(iso) {
    const mins = Math.floor((Date.now() - new Date(iso).getTime()) / 60000);
    return mins < 1 ? 'agora' : mins + ' min';
  }

  function render(pedidos) {
    if (!pedidos.length) {
      grid.innerHTML = '<p class="col-span-full text-center text-slate-400 py-20 text-xl">Nenhum pedido na fila</p>';
      return;
    }
    grid.innerHTML = pedidos.map((p) => `
      <article class="kds-card rounded-2xl bg-slate-900 border-l-4 ${statusColor[p.status] || 'border-slate-500'} p-4 shadow-lg">
        <div class="flex justify-between items-start mb-3">
          <div>
            <p class="text-2xl font-bold">${p.codigo}</p>
            <p class="text-sm text-slate-400">${p.mesa_numero ? 'Mesa ' + p.mesa_numero : p.tipo} · ${elapsed(p.created_at)}</p>
          </div>
          <span class="text-xs uppercase tracking-wide px-2 py-1 rounded bg-slate-800">${statusLabel[p.status] || p.status}</span>
        </div>
        <ul class="space-y-1 mb-4 text-sm">
          ${(p.itens || []).map((i) => `<li><span class="font-semibold text-teal-300">${i.quantidade}x</span> ${i.nome_produto}${i.observacoes ? ' <em class="text-amber-300">(' + i.observacoes + ')</em>' : ''}</li>`).join('')}
        </ul>
        ${p.observacoes ? `<p class="text-amber-200 text-sm mb-3">${p.observacoes}</p>` : ''}
        <div class="flex gap-2">
          ${statusNext[p.status] ? `<button data-id="${p.id}" data-status="${statusNext[p.status]}" class="kds-action flex-1 bg-teal-600 hover:bg-teal-500 rounded-lg py-2 font-semibold text-sm">${statusLabel[statusNext[p.status]] || statusNext[p.status]}</button>` : ''}
        </div>
      </article>
    `).join('');

    grid.querySelectorAll('.kds-action').forEach((btn) => {
      btn.addEventListener('click', async () => {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        const form = new FormData();
        form.append('_csrf', csrf);
        form.append('status', btn.dataset.status);
        await fetch(`${pedidoBase}/${btn.dataset.id}/status`, {
          method: 'POST',
          headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
          body: form,
        });
        poll();
      });
    });
  }

  async function poll() {
    try {
      const res = await fetch(pollUrl, { headers: { Accept: 'application/json' } });
      const data = await res.json();
      render(data.pedidos || []);
    } catch (_) {}
  }

  poll();
  setInterval(poll, 4000);
})();
