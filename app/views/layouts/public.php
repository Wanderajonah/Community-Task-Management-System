<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? config('app.name')) ?></title>
    <link rel="shortcut icon" type="image/x-icon" href="<?= asset('images/favicon.png') ?>">    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/landing.css') ?>" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body>

<div class="preloader" id="preloader">
    <div class="loader-logo">
        <img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="loader-logo-img">
    </div>
    <div class="loader-bar-wrap"><div class="loader-bar"></div></div>
</div>

<div class="top-bar">
    <div class="container">
        <div class="top-inner">
            <ul class="top-list">
                <li><i class="fa-regular fa-envelope"></i> info@bandactms.test</li>
                <li class="d-none d-sm-inline"><span class="dot">·</span></li>
                <li class="d-none d-sm-inline"><i class="fa-solid fa-location-dot"></i> Banda, Nakawa Division</li>
            </ul>
            <ul class="social-list">
                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
            </ul>
        </div>
    </div>
</div>

<header class="header">
    <div class="container">
        <div class="header-inner">
            <a href="<?= url('') ?>" class="header-logo">
                <img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="header-logo-img">
            </a>
            <nav class="header-nav" id="mobileNav">
                <a href="<?= url('about') ?>">About</a>
                <a href="#categories">Services</a>
                <a href="#how">How It Works</a>
                <a href="<?= url('jobs') ?>">Jobs</a>
                <a href="#contact">Contact</a>
                <div class="nav-actions">
                    <a class="cp-btn cp-btn-sm cp-btn-outline" href="<?= url('login') ?>">Login</a>
                    <a class="cp-btn cp-btn-sm" href="<?= url('register') ?>">
                        <span class="btn-text">Get Started</span>
                    </a>
                </div>
            </nav>
            <div class="header-right">
                <a class="cp-btn cp-btn-sm cp-btn-outline d-none d-lg-inline-flex" href="<?= url('login') ?>">Login</a>
                <a class="cp-btn cp-btn-sm d-none d-lg-inline-flex" href="<?= url('register') ?>">
                    <span class="btn-text">Get Started</span>
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <div class="mobile-toggle" id="mobileToggle">
                    <span></span><span></span><span></span>
                </div>
            </div>
        </div>
    </div>
</header>

<?php if ($msg = Session::flash('success')): ?>
    <div class="container mt-3"><div class="alert alert-success"><?= e($msg) ?></div></div>
<?php endif; ?>
<?php if ($msg = Session::flash('error')): ?>
    <div class="container mt-3"><div class="alert alert-danger"><?= e($msg) ?></div></div>
<?php endif; ?>

<?= $content ?>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="<?= url('') ?>" class="footer-logo">
                    <img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="footer-logo-img">
                </a>
                <p>The Community-Based Task Management System (CTMS) connects people looking for jobs with households, businesses and organisations advertising work with households and businesses across Banda, Nakawa Division.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('about') ?>">About Us</a></li>
                    <li><a href="#categories">Services</a></li>
                    <li><a href="#how">How It Works</a></li>
                    <li><a href="<?= url('jobs') ?>">Latest Jobs</a></li>
                    <li><a href="#faq">FAQs</a></li>
                </ul>
            </div>
            <div>
                <h4>For Users</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('register') ?>">Create Account</a></li>
                    <li><a href="<?= url('login') ?>">Login</a></li>
                    <li><a href="<?= url('register') ?>">Post a Task</a></li>
                    <li><a href="<?= url('register') ?>">Become a Worker</a></li>
                </ul>
            </div>
            <div>
                <h4>Newsletter</h4>
                <p>Stay updated with the latest community jobs and platform news.</p>
                <form method="post" action="<?= url('newsletter') ?>" class="newsletter-form">
                    <?= csrf_field() ?>
                    <input type="email" name="email" placeholder="Your email" required>
                    <button class="cp-btn cp-btn-sm"><i class="fa-regular fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?= date('Y') ?> Community Task Management System (CTMS). All rights reserved.
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<script>
$(function(){
  setTimeout(function(){ $('#preloader').addClass('hidden'); }, 1500);
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, { threshold: 0.1 });
    document.querySelectorAll('.fade-in').forEach(function(el) { observer.observe(el); });
  }
  $('#mobileToggle').on('click', function(){
    $('#mobileNav').toggleClass('open');
    $(this).toggleClass('active');
    $('body').toggleClass('nav-open');
  });
  $('#mobileNav a').on('click', function(){
    $('#mobileNav').removeClass('open');
    $('#mobileToggle').removeClass('active');
    $('body').removeClass('nav-open');
  });
});
</script>
</body>
</html>
