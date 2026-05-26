(function () {
  'use strict';

  function postPunch(action, coords) {
    return fetch(BASE_URL + '/api/v1/attendance', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action,
        method: coords ? 'gps' : 'manual',
        latitude: coords?.latitude || null,
        longitude: coords?.longitude || null,
      }),
    }).then((r) => r.json());
  }

  document.querySelectorAll('[data-punch]').forEach((button) => {
    button.addEventListener('click', () => {
      const action = button.dataset.punch;
      const done = (coords) => postPunch(action, coords).then((data) => {
        WFRH.showToast(data.message || (data.success ? 'Pointage enregistré' : 'Erreur'), data.success ? 'success' : 'error');
        if (data.success) setTimeout(() => location.reload(), 900);
      });
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition((pos) => done(pos.coords), () => done(null), { enableHighAccuracy: true, timeout: 6000 });
      } else {
        done(null);
      }
    });
  });

  const qr = document.getElementById('makeQr');
  const box = document.getElementById('qrBox');
  if (qr && box) {
    qr.addEventListener('click', async () => {
      let payload = Math.random().toString(36).slice(2);
      try {
        const res = await fetch(BASE_URL + '/api/v1/qr');
        const json = await res.json();
        payload = json.data?.payload || payload;
      } catch (_) {}
      box.classList.remove('hidden');
      box.innerHTML = '<strong>QR dynamique</strong><div class="qr-matrix">' + matrix(payload) + '</div><small>' + payload.slice(0, 42) + '...</small>';
    });
  }

  function matrix(seed) {
    let bits = '';
    for (let i = 0; i < 441; i++) {
      const c = seed.charCodeAt(i % seed.length);
      bits += `<span class="${((c * (i + 17) + i) % 7) < 3 ? 'on' : ''}"></span>`;
    }
    return bits;
  }
})();
