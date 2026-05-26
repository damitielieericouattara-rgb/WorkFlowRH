/**
 * Pointage - GPS, QR, AJAX
 */
(function () {
  let geo = { lat: null, lng: null };

  function updateGeoStatus(msg) {
    const el = document.getElementById('geoStatus');
    if (el) el.textContent = msg;
  }

  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        geo.lat = pos.coords.latitude;
        geo.lng = pos.coords.longitude;
        updateGeoStatus(`GPS : ${geo.lat.toFixed(5)}, ${geo.lng.toFixed(5)}`);
      },
      () => updateGeoStatus('Géolocalisation refusée — mode manuel disponible'),
      { enableHighAccuracy: true, timeout: 10000 }
    );
  } else {
    updateGeoStatus('GPS non supporté');
  }

  async function doAction(action, method) {
    try {
      const result = await WFRHApi.post(action, {
        method,
        lat: geo.lat || '',
        lng: geo.lng || '',
      });
      WFRH.showToast(result.message, result.success ? 'success' : 'error');
      if (result.success) setTimeout(() => location.reload(), 1200);
    } catch (e) {
      WFRH.showToast('Erreur réseau', 'error');
    }
  }

  document.getElementById('btnCheckIn')?.addEventListener('click', () => doAction('check_in', 'gps'));
  document.getElementById('btnCheckOut')?.addEventListener('click', () => doAction('check_out', 'gps'));
  document.getElementById('btnCheckInManual')?.addEventListener('click', () => doAction('check_in', 'manual'));
  document.getElementById('btnCheckOutManual')?.addEventListener('click', () => doAction('check_out', 'manual'));

  document.getElementById('btnScanQr')?.addEventListener('click', async () => {
    const token = document.getElementById('scanQrInput')?.value?.trim();
    if (!token) return;
    const result = await WFRHApi.post('scan_qr', { token, lat: geo.lat || '', lng: geo.lng || '' });
    WFRH.showToast(result.message, result.success ? 'success' : 'error');
    if (result.success) setTimeout(() => location.reload(), 1200);
  });

  async function refreshQr() {
    try {
      const res = await fetch((typeof BASE_URL !== 'undefined' ? BASE_URL : '') + '/api/v1/qr.php');
      const data = await res.json();
      if (data.token) {
        document.getElementById('qrToken').textContent = data.token;
        document.getElementById('qrExpires').textContent = data.expires_at;
      }
    } catch { /* session-based pages use server-rendered QR */ }
  }

  setInterval(refreshQr, 60000);
})();
