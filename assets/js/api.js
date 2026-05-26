/**
 * WorkFlowRH - API Fetch helpers
 */
const WFRHApi = {
  async post(action, data = {}) {
    const form = new FormData();
    form.append('action', action);
    form.append('_csrf_token', document.querySelector('input[name="_csrf_token"]')?.value || '');
    Object.entries(data).forEach(([k, v]) => form.append(k, v));
    const res = await fetch((typeof BASE_URL !== 'undefined' ? BASE_URL : '') + '/controllers/actions.php', {
      method: 'POST',
      body: form,
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
    });
    return res.json();
  },

  async get(endpoint, token) {
    const res = await fetch((typeof BASE_URL !== 'undefined' ? BASE_URL : '') + '/api/v1/' + endpoint, {
      headers: { Authorization: 'Bearer ' + token, 'Content-Type': 'application/json' },
    });
    return res.json();
  },
};

window.WFRHApi = WFRHApi;
