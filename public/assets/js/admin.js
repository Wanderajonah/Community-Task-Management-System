(function ($) {
  'use strict';

  // ---- sidebar (off-canvas on mobile) ----
  function closeSidebar() {
    $('#adminSidebar').removeClass('open');
    $('.mx-backdrop').removeClass('show');
  }
  $('[data-sidebar-toggle]').on('click', function (e) {
    e.preventDefault();
    $('#adminSidebar').addClass('open');
    $('.mx-backdrop').addClass('show');
  });
  $('[data-sidebar-close], [data-sidebar-backdrop]').on('click', closeSidebar);
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape') closeSidebar();
  });

  // ---- collapsible sidebar submenus ----
  $('.mx-submenu-toggle').on('click', function (e) {
    e.preventDefault();
    $(this).closest('.mx-has-children').toggleClass('open');
  });

  // ---- theme toggle keeps icon in sync ----
  function syncThemeIcon() {
    var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    $('[data-theme-toggle] i').toggleClass('bi-moon-stars', !dark).toggleClass('bi-sun', dark);
  }
  $('[data-theme-toggle]').on('click', syncThemeIcon);
  syncThemeIcon();

  // ---- charts ----
  if (!window.__dashSeries) return;
  var s = window.__dashSeries;
  var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
  var gridColor = dark ? 'rgba(255,255,255,.06)' : 'rgba(15,23,42,.06)';
  var tickColor = dark ? '#94a3b8' : '#64748b';
  var axisColor = dark ? 'rgba(255,255,255,.12)' : 'rgba(15,23,42,.08)';

  Chart.defaults.font.family = "'Noto Sans', sans-serif";
  Chart.defaults.color = tickColor;

  var centerPlugin = {
    id: 'tkCenterText',
    afterDatasetsDraw: function (chart) {
      var opt = chart.config.options.centerText;
      if (!opt) return;
      var meta = chart.getDatasetMeta(0);
      if (!meta.data.length) return;
      var x = meta.data[0].x, y = meta.data[0].y;
      var ctx = chart.ctx;
      ctx.save();
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillStyle = opt.subColor || tickColor;
      ctx.font = "600 12px 'Noto Sans', sans-serif";
      ctx.fillText(opt.label, x, y - 13);
      ctx.fillStyle = opt.color || '#0f172a';
      ctx.font = "800 22px 'Noto Sans', sans-serif";
      ctx.fillText(opt.value, x, y + 11);
      ctx.restore();
    }
  };
  Chart.register(centerPlugin);

  function baseScales(yLabel) {
    return {
      x: { grid: { display: false }, ticks: { color: tickColor }, border: { color: axisColor } },
      y: {
        beginAtZero: true,
        grid: { color: gridColor },
        border: { display: false },
        ticks: { color: tickColor, callback: yLabel }
      }
    };
  }

  function gradient(ctx, color, alpha) {
    var g = ctx.createLinearGradient(0, 0, 0, 220);
    g.addColorStop(0, color.replace('1)', alpha + ')'));
    g.addColorStop(1, color.replace('1)', '0)'));
    return g;
  }

  // Task Overview (area)
  if (s.monthly_jobs && document.getElementById('tkTasksChart')) {
    var d = s.monthly_jobs;
    var ctx = document.getElementById('tkTasksChart');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: d.map(function (i) { return i.label; }),
        datasets: [{
          data: d.map(function (i) { return i.total; }),
          borderColor: '#10b981',
          backgroundColor: gradient(ctx.getContext('2d'), 'rgba(16,185,129,1)', '.18'),
          fill: true,
          tension: .4,
          pointRadius: 3,
          pointHoverRadius: 5,
          pointBackgroundColor: '#10b981',
          borderWidth: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { backgroundColor: dark ? '#1e293b' : '#0f172a', padding: 12, cornerRadius: 10, titleFont: { family: "'Bricolage Grotesque'" } } },
        scales: baseScales()
      }
    });
  }

  // Task Status (doughnut)
  if (s.success_rate && document.getElementById('tkStatusChart')) {
    var d = s.success_rate;
    var statusTotal = d.reduce(function (a, i) { return a + i.total; }, 0);
    var colors = { completed: '#10b981', open: '#f59e0b', pending_approval: '#f97316', in_progress: '#3b82f6', assigned: '#8b5cf6', cancelled: '#ef4444', rejected: '#ef4444', archived: '#94a3b8' };
    new Chart(document.getElementById('tkStatusChart'), {
      type: 'doughnut',
      data: {
        labels: d.map(function (i) { return i.label.replace(/_/g, ' '); }),
        datasets: [{
          data: d.map(function (i) { return i.total; }),
          backgroundColor: d.map(function (i) { return colors[i.label] || '#94a3b8'; }),
          borderWidth: 3,
          borderColor: dark ? '#242424' : '#ffffff',
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        centerText: { label: 'Tasks', value: String(statusTotal), color: dark ? '#f1f5f9' : '#0f172a', subColor: tickColor },
        plugins: {
          legend: { position: 'bottom', labels: { boxWidth: 10, boxHeight: 10, padding: 12, usePointStyle: true, color: tickColor, font: { size: 12 } } },
          tooltip: { backgroundColor: dark ? '#1e293b' : '#0f172a', padding: 10, cornerRadius: 10 }
        }
      }
    });
  }

  // New Users (bar)
  if (s.monthly_users && document.getElementById('tkUsersChart')) {
    var d = s.monthly_users;
    new Chart(document.getElementById('tkUsersChart'), {
      type: 'bar',
      data: {
        labels: d.map(function (i) { return i.label; }),
        datasets: [{
          data: d.map(function (i) { return i.total; }),
          backgroundColor: '#4f46e5',
          borderRadius: 6,
          maxBarThickness: 28
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { backgroundColor: dark ? '#1e293b' : '#0f172a', padding: 10, cornerRadius: 10 } },
        scales: baseScales()
      }
    });
  }

  // Top Categories (doughnut)
  if (s.top_categories && document.getElementById('tkCatsChart')) {
    var d = s.top_categories;
    var catsTotal = d.reduce(function (a, i) { return a + i.total; }, 0);
    var palette = ['#7c3aed', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#ec4899', '#84cc16'];
    new Chart(document.getElementById('tkCatsChart'), {
      type: 'doughnut',
      data: {
        labels: d.map(function (i) { return i.label; }),
        datasets: [{
          data: d.map(function (i) { return i.total; }),
          backgroundColor: palette.slice(0, d.length),
          borderWidth: 3,
          borderColor: dark ? '#242424' : '#ffffff',
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        centerText: { label: 'Categories', value: String(catsTotal), color: dark ? '#f1f5f9' : '#0f172a', subColor: tickColor },
        plugins: {
          legend: { position: 'right', labels: { boxWidth: 10, boxHeight: 10, padding: 10, usePointStyle: true, color: tickColor, font: { size: 12 } } },
          tooltip: { backgroundColor: dark ? '#1e293b' : '#0f172a', padding: 10, cornerRadius: 10 }
        }
      }
    });
  }

  // Monthly Revenue (bar)
  if (s.monthly_revenue && document.getElementById('tkRevenueChart')) {
    var d = s.monthly_revenue;
    new Chart(document.getElementById('tkRevenueChart'), {
      type: 'bar',
      data: {
        labels: d.map(function (i) { return i.label; }),
        datasets: [{
          data: d.map(function (i) { return i.total; }),
          backgroundColor: '#f59e0b',
          borderRadius: 6,
          maxBarThickness: 30
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { backgroundColor: dark ? '#1e293b' : '#0f172a', padding: 10, cornerRadius: 10, callbacks: { label: function (c) { return 'UGX ' + Number(c.parsed.y).toLocaleString(); } } } },
        scales: baseScales(function (v) { return 'UGX ' + v.toLocaleString(); })
      }
    });
  }
})(jQuery);
