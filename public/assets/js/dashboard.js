$(function () {
  const sidebar = document.getElementById('dashSidebar');
  const backdrop = document.querySelector('[data-sidebar-backdrop]');

  function openSidebar() { sidebar && sidebar.classList.add('open'); backdrop && backdrop.classList.add('show'); }
  function closeSidebar() { sidebar && sidebar.classList.remove('open'); backdrop && backdrop.classList.remove('show'); }

  document.querySelectorAll('[data-sidebar-toggle]').forEach(b => b.addEventListener('click', openSidebar));
  document.querySelectorAll('[data-sidebar-close]').forEach(b => b.addEventListener('click', closeSidebar));
  backdrop && backdrop.addEventListener('click', closeSidebar);

  const chatThread = document.querySelector('.dash-chat-messages');
  if (chatThread) {
    chatThread.scrollTop = chatThread.scrollHeight;
  }

  if (window.__dashSeries && window.Chart) {
    const s = window.__dashSeries;
    const font = "'Inter', system-ui, sans-serif";

    Chart.defaults.font.family = font;
    Chart.defaults.color = '#64748b';

    const tooltip = {
      backgroundColor: '#ffffff',
      borderColor: '#e2e8f0',
      borderWidth: 1,
      titleColor: '#0f172a',
      bodyColor: '#334155',
      padding: 10,
      cornerRadius: 8,
      titleFont: { family: font, weight: 'bold' },
      bodyFont: { family: font }
    };

    const grid = 'rgba(148, 163, 184, .18)';

    const main = document.getElementById('tkMainChart');
    if (main && s.labels && s.primary) {
      const datasets = [{
        label: s.primary.name,
        data: s.primary.data,
        borderColor: '#65CB3B',
        backgroundColor: 'rgba(101, 203, 59, .12)',
        fill: true,
        tension: .4,
        pointRadius: 3,
        pointHoverRadius: 5,
        pointBackgroundColor: '#65CB3B',
        borderWidth: 2.5
      }];
      if (s.secondary) {
        datasets.push({
          label: s.secondary.name,
          data: s.secondary.data,
          borderColor: '#3da321',
          backgroundColor: 'rgba(61, 163, 33, .08)',
          fill: true,
          tension: .4,
          pointRadius: 3,
          pointHoverRadius: 5,
          pointBackgroundColor: '#3da321',
          borderWidth: 2.5
        });
      }
      new Chart(main, {
        type: 'line',
        data: { labels: s.labels, datasets },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: { mode: 'index', intersect: false },
          plugins: {
            legend: { display: true, position: 'top', align: 'end', labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, pointStyle: 'circle', color: '#64748b' } },
            tooltip
          },
          scales: {
            x: { grid: { display: false }, border: { display: false }, ticks: { color: '#94a3b8' } },
            y: { beginAtZero: true, grid: { color: grid, borderDash: [3, 3] }, border: { display: false }, ticks: { color: '#94a3b8' } }
          }
        }
      });
    }

    const cats = document.getElementById('tkCatsChart');
    if (cats && s.categories && s.categories.length) {
      const colors = ['#65CB3B', '#3da321', '#00652F', '#F59E0B', '#14b8a6'];
      new Chart(cats, {
        type: 'doughnut',
        data: {
          labels: s.categories.map(c => c.label),
          datasets: [{
            data: s.categories.map(c => c.value),
            backgroundColor: colors.slice(0, s.categories.length),
            borderWidth: 2,
            borderColor: '#fff'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '68%',
          plugins: {
            legend: { display: false },
            tooltip: Object.assign({}, tooltip, { callbacks: { label: c => ' ' + c.parsed + ' jobs' } })
          }
        }
      });
    }
  }
});
