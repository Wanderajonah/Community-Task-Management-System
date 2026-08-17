(function ($) {
  'use strict';

  // ---- sidebar ----
  // desktop (>= 992px): the hamburger collapses the sidebar to an icons-only rail
  // mobile:            the hamburger slides the sidebar in as an off-canvas drawer
  var MD_MQ = window.matchMedia('(min-width: 992px)');

  function toggleMiniSidebar() {
    $('body').toggleClass('mx-mini');
  }

  function closeSidebar() {
    $('#adminSidebar').removeClass('open');
    $('.mx-backdrop').removeClass('show');
  }

  function openSidebar() {
    $('#adminSidebar').addClass('open');
    $('.mx-backdrop').addClass('show');
  }

  $('[data-sidebar-toggle]').on('click', function (e) {
    e.preventDefault();
    if (MD_MQ.matches) {
      toggleMiniSidebar();
    } else {
      openSidebar();
    }
  });
  $('[data-sidebar-close], [data-sidebar-backdrop]').on('click', closeSidebar);
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape') closeSidebar();
  });
  $(window).on('resize', function () {
    if (!MD_MQ.matches) $('body').removeClass('mx-mini');
  });

  // ---- collapsible sidebar submenus ----
  $('.mx-submenu-toggle').on('click', function (e) {
    e.preventDefault();
    $(this).closest('.mx-has-children').toggleClass('open');
  });

  // ---- charts (client dashboard light styling) ----
  if (!window.__dashSeries) return;
  var s = window.__dashSeries;

  Chart.defaults.font.family = "'Inter', sans-serif";
  Chart.defaults.color = '#74837a';

  var gridColor = '#e7ede9';
  var tickColor = '#74837a';

  var tooltipStyle = {
    backgroundColor: '#ffffff',
    borderColor: '#e2eae4',
    borderWidth: 1,
    titleColor: '#17391f',
    bodyColor: '#465069',
    padding: 10,
    cornerRadius: 8,
    titleFont: { family: "'Inter', sans-serif", weight: 'bold' },
    bodyFont: { family: "'Inter', sans-serif" }
  };

  function mkTooltip(extra) {
    return Object.assign({}, tooltipStyle, extra || {});
  }

  function fmtMoney(v, withPrefix) {
    var prefix = withPrefix === false ? '' : 'UGX ';
    var neg = v < 0 ? '-' : '';
    v = Math.abs(v);
    var s;
    if (v >= 1000000) { s = (v / 1000000).toFixed(2).replace(/\.?0+$/, ''); return neg + prefix + s + 'M'; }
    if (v >= 1000) { s = (v / 1000).toFixed(1).replace(/\.?0+$/, ''); return neg + prefix + s + 'K'; }
    return neg + prefix + Math.round(v);
  }

  function pctLabel(ctx) {
    var total = ctx.dataset.data.reduce(function (a, v) { return a + (v || 0); }, 0);
    var pct = total ? Math.round((ctx.parsed / total) * 100) : 0;
    return ' ' + ctx.chart.data.labels[ctx.dataIndex] + ': ' + ctx.parsed + ' (' + pct + '%)';
  }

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
      ctx.font = "600 12px 'Inter', sans-serif";
      ctx.fillText(opt.label, x, y - 13);
      ctx.fillStyle = opt.color || '#17391f';
      ctx.font = "900 24px 'Inter', sans-serif";
      ctx.fillText(opt.value, x, y + 11);
      ctx.restore();
    }
  };
  Chart.register(centerPlugin);

  function baseScales(yLabel) {
    return {
      x: { grid: { display: false }, ticks: { color: tickColor }, border: { color: gridColor } },
      y: {
        beginAtZero: true,
        grid: { color: gridColor, borderDash: [3, 3] },
        border: { display: false },
        ticks: { color: tickColor, callback: yLabel }
      }
    };
  }

  // Task Overview (stacked bar: posted vs completed per month)
  if (s.monthly_jobs && document.getElementById('tkTasksChart')) {
    var d = s.monthly_jobs;
    var c = s.monthly_jobs_completed || d.map(function () { return { total: 0 }; });
    var ctx = document.getElementById('tkTasksChart');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: d.map(function (i) { return i.label; }),
        datasets: [
          {
            label: 'Posted',
            data: d.map(function (i) { return i.total; }),
            backgroundColor: '#65CB3B',
            borderRadius: { topLeft: 4, topRight: 4 },
            maxBarThickness: 22
          },
          {
            label: 'Completed',
            data: c.map(function (i) { return i.total; }),
            backgroundColor: '#3B82F6',
            borderRadius: { topLeft: 4, topRight: 4 },
            maxBarThickness: 22
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: { display: true, position: 'bottom', labels: { color: tickColor, usePointStyle: true, boxWidth: 8, padding: 16 } },
          tooltip: mkTooltip({ callbacks: { label: function (c) { return ' ' + c.dataset.label + ': ' + c.parsed.y + ' tasks'; } } })
        },
        scales: {
          x: { grid: { display: false }, ticks: { color: tickColor }, border: { color: gridColor }, stacked: true },
          y: {
            beginAtZero: true,
            stacked: true,
            grid: { color: gridColor, borderDash: [3, 3] },
            border: { display: false },
            ticks: { color: tickColor }
          }
        }
      }
    });
  }

  // Task Status (doughnut)
  if (s.success_rate && document.getElementById('tkStatusChart')) {
    var d = s.success_rate;
    var statusTotal = d.reduce(function (a, i) { return a + i.total; }, 0);
    var colors = { completed: '#22C55E', open: '#F59E0B', pending_approval: '#EF4444', in_progress: '#3B82F6', assigned: '#8B5CF6', cancelled: '#EF4444', rejected: '#EF4444', archived: '#8A8A8A' };
    new Chart(document.getElementById('tkStatusChart'), {
      type: 'doughnut',
      data: {
        labels: d.map(function (i) { return i.label.replace(/_/g, ' '); }),
        datasets: [{
          data: d.map(function (i) { return i.total; }),
          backgroundColor: d.map(function (i) { return colors[i.label] || '#8A8A8A'; }),
          borderWidth: 0,
          borderRadius: 4,
          spacing: 2,
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        centerText: { label: 'Tasks', value: String(statusTotal), color: '#17391f', subColor: tickColor },
        plugins: {
          legend: { display: false },
          tooltip: mkTooltip({ callbacks: { label: pctLabel } })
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
          backgroundColor: '#3B82F6',
          borderRadius: { topLeft: 5, topRight: 5 },
          maxBarThickness: 28
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: mkTooltip({ callbacks: { label: function (c) { return ' ' + c.parsed.y + ' users'; } } })
        },
        scales: baseScales()
      }
    });
  }

  // Top Categories (doughnut)
  if (s.top_categories && document.getElementById('tkCatsChart')) {
    var d = s.top_categories;
    var catsTotal = d.reduce(function (a, i) { return a + i.total; }, 0);
    var palette = ['#65CB3B', '#3B82F6', '#22C55E', '#EF4444', '#8B5CF6'];
    new Chart(document.getElementById('tkCatsChart'), {
      type: 'doughnut',
      data: {
        labels: d.map(function (i) { return i.label; }),
        datasets: [{
          data: d.map(function (i) { return i.total; }),
          backgroundColor: palette.slice(0, d.length),
          borderWidth: 0,
          borderRadius: 4,
          spacing: 2,
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '58%',
        centerText: { label: 'Categories', value: String(catsTotal), color: '#17391f', subColor: tickColor },
        plugins: {
          legend: { display: false },
          tooltip: mkTooltip({ callbacks: { label: pctLabel } })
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
          backgroundColor: '#22C55E',
          borderRadius: { topLeft: 5, topRight: 5 },
          maxBarThickness: 30
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: mkTooltip({ callbacks: { label: function (c) { return ' UGX ' + c.parsed.y.toLocaleString(); } } })
        },
        scales: baseScales(function (v) { return fmtMoney(v, false); })
      }
    });
  }
})(jQuery);
