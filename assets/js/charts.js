(function () {
  document.querySelectorAll('.chart-bar').forEach((el) => {
    const values = (el.dataset.values || '').split(',').map(Number);
    const labels = (el.dataset.labels || '').split(',');
    const max = Math.max(...values, 1);
    el.innerHTML = values.map((v, i) => {
      const h = Math.round((v / max) * 180);
      return `<div style="flex:1;text-align:center"><div class="bar" style="height:${h}px" title="${labels[i]}: ${v}"></div><small>${labels[i]}</small></div>`;
    }).join('');
  });
})();
