/**
 * WorkFlowRH - Application JS
 */
(function () {
  'use strict';

  const themeToggle = document.getElementById('themeToggle');
  const html = document.documentElement;
  const savedTheme = localStorage.getItem('wfrh_theme') || 'light';
  html.setAttribute('data-theme', savedTheme);
  if (themeToggle) {
    themeToggle.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
    themeToggle.addEventListener('click', () => {
      const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      html.setAttribute('data-theme', next);
      localStorage.setItem('wfrh_theme', next);
      themeToggle.textContent = next === 'dark' ? '☼' : '◐';
    });
  }

  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
  }

  function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const el = document.createElement('div');
    el.className = 'toast';
    el.style.borderLeftColor = type === 'error' ? 'var(--danger)' : 'var(--success)';
    el.textContent = message;
    container.appendChild(el);
    setTimeout(() => el.remove(), 4000);
  }

  document.querySelectorAll('.toast-show').forEach((el) => {
    showToast(el.textContent, el.classList.contains('alert-error') ? 'error' : 'success');
    el.remove();
  });

  const clock = document.getElementById('liveClock');
  if (clock) {
    const tick = () => {
      const now = new Date();
      clock.textContent = now.toLocaleTimeString('fr-FR');
    };
    tick();
    setInterval(tick, 1000);
  }

  const notifBell = document.getElementById('notifBell');
  const notifPanel = document.getElementById('notifPanel');
  if (notifBell && notifPanel && typeof BASE_URL !== 'undefined') {
    notifBell.addEventListener('click', async () => {
      notifPanel.classList.toggle('hidden');
      if (!notifPanel.classList.contains('hidden')) {
        try {
          const res = await fetch(BASE_URL + '/api/v1/notifications', {
            headers: { Authorization: 'Bearer ' + (localStorage.getItem('api_token') || '') },
          });
          if (!res.ok) {
            notifPanel.innerHTML = '<p>Connectez-vous pour les notifications temps réel.</p>';
            return;
          }
          const data = await res.json();
          notifPanel.innerHTML = (data.data || []).map((n) =>
            `<div class="notif-item ${n.is_read ? '' : 'unread'}"><strong>${n.title}</strong><br>${n.message}</div>`
          ).join('') || '<p>Aucune notification</p>';
        } catch {
          notifPanel.innerHTML = '<p>Notifications via session active.</p>';
        }
      }
    });
  }

  document.querySelectorAll('[data-modal]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const modal = document.getElementById(btn.dataset.modal);
      if (modal) modal.classList.remove('hidden');
    });
  });
  document.querySelectorAll('[data-close]').forEach((btn) => {
    btn.addEventListener('click', () => btn.closest('.modal-overlay')?.classList.add('hidden'));
  });
  document.querySelectorAll('.modal-overlay').forEach((overlay) => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.classList.add('hidden');
    });
  });

  document.querySelectorAll('table[data-searchable]').forEach((table) => {
    const input = document.createElement('input');
    input.placeholder = 'Rechercher...';
    input.className = 'table-search';
    table.parentElement.before(input);
    input.addEventListener('input', () => {
      const q = input.value.toLowerCase();
      table.querySelectorAll('tbody tr').forEach((tr) => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  });

  window.WFRH = { showToast };
})();
