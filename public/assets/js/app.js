$(function(){
  if ($.fn.DataTable) {
    const dtBase = {
      pageLength: 10,
      autoWidth: false,
      order: [],
      language: {
        info: 'Showing <strong>_START_–_END_</strong> of <strong>_TOTAL_</strong> entries',
        infoEmpty: 'No entries to show',
        infoFiltered: '(filtered from _MAX_ total)',
        lengthMenu: 'Show _MENU_ per page',
        paginate: { first: '«', previous: '‹', next: '›', last: '»' }
      }
    };
    $('.data-table').not('.dt-no-search').DataTable(dtBase);
    $('.data-table.dt-no-search').DataTable(Object.assign({}, dtBase, {searching:false}));
  }
  $('[data-confirm]').on('submit',function(e){
    e.preventDefault();
    const form=this;
    Swal.fire({title:$(form).data('confirm'),icon:'warning',showCancelButton:true,confirmButtonColor:'#15803d'}).then(r=>{if(r.isConfirmed) form.submit();});
  });
  $(document).on('click', '.signup-close', function(e){
    e.preventDefault();
    const fallback = $(this).data('home') || location.origin + '/';
    const ref = document.referrer || '';
    if (ref && ref.indexOf(location.origin) === 0 && ref !== location.href) {
      history.back();
    } else {
      window.location.href = fallback;
    }
  });
  $(document).on('click', '.password-toggle', function(){
    const wrapper=$(this).closest('.password-field');
    const input=wrapper.find('input[type=password], input[type=text]');
    const showing=input.attr('type')==='text';
    input.attr('type', showing?'password':'text');
    $(this).find('i').attr('class', showing?'bi bi-eye':'bi bi-eye-slash');
  });
  $('[data-theme-toggle]').on('click',function(){
    const html=document.documentElement;
    const next=html.getAttribute('data-bs-theme')==='dark'?'light':'dark';
    html.setAttribute('data-bs-theme',next);
    document.cookie='theme='+next+';path=/;max-age=31536000;samesite=lax';
  });
  if (window.__dashSeries) {
    const s = window.__dashSeries;

    // monthly jobs (line)
    if (s.monthly_jobs && $('#jobsChart').length) {
      const d = s.monthly_jobs;
      new Chart(document.getElementById('jobsChart'), {
        type: 'line',
        data: {
          labels: d.map(i => i.label),
          datasets: [{
            label: 'Jobs', data: d.map(i => i.total),
            borderColor: '#15803d', backgroundColor: 'rgba(21,128,61,.12)',
            tension: .35, fill: true, pointRadius: 4, pointBackgroundColor: '#15803d',
            borderWidth: 3
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: true,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.04)' } }, x: { grid: { display: false } } }
        }
      });
    }

    // monthly users (bar)
    if (s.monthly_users && $('#usersChart').length) {
      const d = s.monthly_users;
      new Chart(document.getElementById('usersChart'), {
        type: 'bar',
        data: {
          labels: d.map(i => i.label),
          datasets: [{
            label: 'Users', data: d.map(i => i.total),
            backgroundColor: 'rgba(26,115,232,.7)', borderColor: '#1a73e8', borderWidth: 1,
            borderRadius: 4
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: true,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.04)' } }, x: { grid: { display: false } } }
        }
      });
    }

    // top categories (doughnut)
    if (s.top_categories && $('#categoriesChart').length) {
      const d = s.top_categories;
      const colors = ['#7c3aed','#1a73e8','#15803d','#e65100','#b8860b','#c62828','#00695c','#f59e0b'];
      new Chart(document.getElementById('categoriesChart'), {
        type: 'doughnut',
        data: {
          labels: d.map(i => i.label),
          datasets: [{
            data: d.map(i => i.total),
            backgroundColor: colors.slice(0, d.length),
            borderWidth: 2, borderColor: '#fff'
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: true,
          plugins: {
            legend: { position: 'right', labels: { boxWidth: 12, padding: 12, font: { size: 12 } } }
          }
        }
      });
    }

    // success rate (doughnut)
    if (s.success_rate && $('#successChart').length) {
      const d = s.success_rate;
      const statusColors = { completed: '#15803d', open: '#f59e0b', pending_approval: '#e65100', in_progress: '#1a73e8', cancelled: '#c62828', rejected: '#c62828' };
      new Chart(document.getElementById('successChart'), {
        type: 'doughnut',
        data: {
          labels: d.map(i => i.label.replace(/_/g,' ').replace(/\b\w/g, l => l.toUpperCase())),
          datasets: [{
            data: d.map(i => i.total),
            backgroundColor: d.map(i => statusColors[i.label] || '#999'),
            borderWidth: 2, borderColor: '#fff'
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: true,
          cutout: '65%',
          plugins: {
            legend: { position: 'right', labels: { boxWidth: 12, padding: 10, font: { size: 11 } } }
          }
        }
      });
    }

    // monthly revenue (bar)
    if (s.monthly_revenue && $('#revenueChart').length) {
      const d = s.monthly_revenue;
      new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
          labels: d.map(i => i.label),
          datasets: [{
            label: 'Revenue', data: d.map(i => i.total),
            backgroundColor: 'rgba(21,128,61,.2)', borderColor: '#15803d', borderWidth: 2,
            borderRadius: 4
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: true,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.04)' }, ticks: { callback: v => 'UGX ' + v.toLocaleString() } }, x: { grid: { display: false } } }
        }
      });
    }
  }
  if (window.L && $('#landingMap').length) {
    const map=L.map('landingMap',{scrollWheelZoom:false}).setView([0.3546,32.6308],14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OpenStreetMap'}).addTo(map);
    L.marker([0.3546,32.6308]).addTo(map).bindPopup('Banda, Nakawa Division');
  }
  if (window.L && $('#taskMap').length) {
    const el=$('#taskMap');
    const lat=parseFloat(el.data('lat')) || 0.3546;
    const lng=parseFloat(el.data('lng')) || 32.6308;
    const map=L.map('taskMap',{scrollWheelZoom:false}).setView([lat,lng],15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OpenStreetMap'}).addTo(map);
    L.marker([lat,lng]).addTo(map);
  }

  // ---- landing page: hero slider ----
  if ($('#fmHeroSlides').length) {
    const slides=$('#fmHeroSlides').children('.fm-hero-slide');
    const dotsBox=$('#fmHeroDots');
    let idx=0;
    const count=slides.length;
    const dots=[];
    slides.each(function(i){
      const b=$('<button type="button" aria-label="Go to slide '+(i+1)+'"></button>');
      b.on('click',function(){ go(i); resetTimer(); });
      dotsBox.append(b);
      dots.push(b);
    });
    function render(){
      slides.removeClass('active').eq(idx).addClass('active');
      dots.forEach(function(d,i){ d.toggleClass('active', i===idx); });
    }
    function go(i){
      idx=(i+count)%count;
      render();
    }
    function next(){ go(idx+1); }
    let timer=setInterval(next,6000);
    function resetTimer(){ clearInterval(timer); timer=setInterval(next,6000); }
    $('.fm-hero .fm-arrow.prev').on('click',function(){ go(idx-1); resetTimer(); });
    $('.fm-hero .fm-arrow.next').on('click',function(){ next(); resetTimer(); });
    let touchX=null;
    const heroEl=$('#fm-hero')[0];
    heroEl.addEventListener('touchstart',function(e){ touchX=e.touches[0].clientX; },{passive:true});
    heroEl.addEventListener('touchend',function(e){
      if (touchX===null) return;
      const dx=e.changedTouches[0].clientX-touchX;
      if (Math.abs(dx)>40){ dx<0 ? next() : go(idx-1); resetTimer(); }
      touchX=null;
    },{passive:true});
    render();
  }

  // ---- landing page: testimonial carousel ----
  if ($('#fmTestimonials').length) {
    const $track=$('#fmTracks');
    const $slides=$track.children('.fm-t-slide');
    const perView=()=> $(window).width()>=992 ? 3 : ($(window).width()>=768 ? 2 : 1);
    let pos=0;
    function maxPos(){ const n=perView(); return Math.max(0,$slides.length-n); }
    function render(){
      pos=Math.min(pos,maxPos());
      $track.css('transform','translateX('+(-pos*(100/perView()))+'%)');
    }
    $('#fmTNext').on('click',function(){ pos=Math.min(pos+1,maxPos()); render(); });
    $('#fmTPrev').on('click',function(){ pos=Math.max(pos-1,0); render(); });
    $(window).on('resize',render);
    render();
  }

  // ---- landing page: animated counters ----
  $('.fm-stat-num[data-count]').each(function(){
    const el=this;
    const target=parseInt($(el).attr('data-count'),10)||0;
    $(el).attr('data-original', $(el).text());
    const animate=function(){
      const dur=1400; const start=performance.now();
      function tick(now){
        const p=Math.min((now-start)/dur,1);
        const eased=1-Math.pow(1-p,3);
        $(el).text(Math.round(target*eased));
        if(p<1) requestAnimationFrame(tick);
        else $(el).text(target);
      }
      requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
      const obs=new IntersectionObserver(function(entries){
        entries.forEach(function(en){
          if(en.isIntersecting){ animate(); obs.unobserve(el); }
        });
      },{threshold:.4});
      obs.observe(el);
    } else { animate(); }
  });
});
