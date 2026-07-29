document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.toast').forEach((el) => {
    setTimeout(() => el.remove(), 4200);
  });

  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('sidebar-backdrop');
  const btnSidebar = document.getElementById('btn-sidebar');
  const btnClose = document.getElementById('btn-sidebar-close');

  const openMobile = () => {
    sidebar?.classList.remove('-translate-x-full');
    sidebar?.classList.add('translate-x-0');
    backdrop?.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  };
  const closeMobile = () => {
    if (window.matchMedia('(min-width: 1024px)').matches) {
      backdrop?.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      return;
    }
    sidebar?.classList.add('-translate-x-full');
    sidebar?.classList.remove('translate-x-0');
    backdrop?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  };

  if (btnSidebar && sidebar) {
    btnSidebar.addEventListener('click', () => {
      if (window.matchMedia('(min-width: 1024px)').matches) {
        sidebar.classList.toggle('sidebar-collapsed');
        localStorage.setItem('sidebar', sidebar.classList.contains('sidebar-collapsed') ? '1' : '0');
      } else {
        if (sidebar.classList.contains('-translate-x-full')) openMobile();
        else closeMobile();
      }
    });
    if (localStorage.getItem('sidebar') === '1' && window.matchMedia('(min-width: 1024px)').matches) {
      sidebar.classList.add('sidebar-collapsed');
    }
  }
  btnClose?.addEventListener('click', closeMobile);
  backdrop?.addEventListener('click', closeMobile);
  window.addEventListener('resize', () => {
    if (window.matchMedia('(min-width: 1024px)').matches) {
      closeMobile();
      sidebar?.classList.remove('-translate-x-full');
    } else {
      sidebar?.classList.add('-translate-x-full');
      sidebar?.classList.remove('translate-x-0');
    }
  });

  const btnTheme = document.getElementById('btn-theme');
  if (btnTheme) {
    btnTheme.addEventListener('click', () => {
      document.documentElement.classList.toggle('dark');
      localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
    });
    if (localStorage.getItem('theme') === 'dark') {
      document.documentElement.classList.add('dark');
    }
  }

  document.querySelectorAll('.mesa-chip[data-draggable]').forEach((el) => {
    let startX, startY, origX, origY, dragging = false;
    el.addEventListener('pointerdown', (e) => {
      if (window.matchMedia('(max-width: 640px)').matches) return;
      dragging = true;
      el.setPointerCapture(e.pointerId);
      startX = e.clientX;
      startY = e.clientY;
      origX = parseInt(el.style.left || el.dataset.x || 0, 10);
      origY = parseInt(el.style.top || el.dataset.y || 0, 10);
    });
    el.addEventListener('pointermove', (e) => {
      if (!dragging) return;
      el.style.left = Math.max(0, origX + (e.clientX - startX)) + 'px';
      el.style.top = Math.max(0, origY + (e.clientY - startY)) + 'px';
    });
    el.addEventListener('pointerup', async () => {
      if (!dragging) return;
      dragging = false;
      const id = el.dataset.id;
      const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
      const base = document.getElementById('floor-plan')?.dataset.posBase;
      if (!base) return;
      try {
        const form = new FormData();
        form.append('_csrf', csrf);
        form.append('pos_x', String(parseInt(el.style.left, 10)));
        form.append('pos_y', String(parseInt(el.style.top, 10)));
        await fetch(`${base}/${id}/posicao`, {
          method: 'POST',
          headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
          body: form,
        });
      } catch (_) {}
    });
  });
});

window.csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content;
