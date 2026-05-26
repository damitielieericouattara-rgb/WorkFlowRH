(function () {
  const cal = document.getElementById('leaveCalendar');
  if (!cal) return;
  const year = parseInt(cal.dataset.year, 10);
  const month = parseInt(cal.dataset.month, 10);
  const leaves = JSON.parse(cal.dataset.leaves || '[]');
  const firstDay = new Date(year, month - 1, 1);
  let startPad = (firstDay.getDay() + 6) % 7;
  const daysInMonth = new Date(year, month, 0).getDate();

  for (let i = 0; i < startPad; i++) {
    const d = document.createElement('div');
    d.className = 'cal-day';
    cal.appendChild(d);
  }
  for (let day = 1; day <= daysInMonth; day++) {
    const d = document.createElement('div');
    d.className = 'cal-day';
    d.textContent = day;
    const dateStr = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    leaves.forEach((l) => {
      if (dateStr >= l.start_date && dateStr <= l.end_date) {
        d.classList.add('has-leave');
        d.title = l.first_name + ' ' + l.last_name;
      }
    });
    cal.appendChild(d);
  }
})();
