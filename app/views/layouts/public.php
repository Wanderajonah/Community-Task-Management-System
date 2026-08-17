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
                <li><i class="fa-solid fa-clipboard-list"></i> COMMUNITY TASK MANAGEMENT SYSTEM (CTMS)</li>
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
        <div class="footer-contact-shell">
            <div class="footer-copy">
                <h2>Send Us Message We Will Get Back To Your ASAP!</h2>
                <div class="footer-info-grid">
                    <div class="footer-brand">
                        <a href="<?= url('') ?>" class="footer-logo" aria-label="Community Task Management System home">
                            <img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="footer-logo-img">
                        </a>
                        <p>The world's first and largest digital task marketplace for Banda communities, connecting people who need work done with trusted local workers.</p>
                        <div class="footer-contact-list">
                            <div class="footer-contact-item">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>Banda, Nakawa Division, Kampala, Uganda</span>
                            </div>
                            <div class="footer-contact-item">
                                <i class="fa-solid fa-envelope"></i>
                                <a href="mailto:needhelp@company.com">needhelp@company.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="footer-col">
                        <h4 class="footer-title">Services</h4>
                        <ul class="footer-links footer-services-list">
                            <li><a href="<?= url('jobs') ?>">Cleaning</a></li>
                            <li><a href="<?= url('jobs') ?>">Plumbing</a></li>
                            <li><a href="<?= url('jobs') ?>">Electrical</a></li>
                            <li><a href="<?= url('jobs') ?>">Carpentry</a></li>
                            <li><a href="<?= url('jobs') ?>">Gardening</a></li>
                            <li><a href="<?= url('jobs') ?>">Painting</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-form-card">
                <div class="footer-form-header">Sent A Message</div>
                <form method="post" action="<?= url('contact') ?>" class="footer-form">
                    <?= csrf_field() ?>
                    <div class="footer-field">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="name" placeholder="Your Name*" required>
                    </div>
                    <div class="footer-field">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" placeholder="Email Address*" required>
                    </div>
                    <div class="footer-field footer-field-textarea">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <textarea name="message" rows="5" placeholder="Enter Your Message here" required></textarea>
                    </div>
                    <div class="footer-submit-wrap">
                        <button type="submit"><i class="fa-solid fa-paper-plane"></i> Get In Touch</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-bottom-wrap">
                <div class="footer-copyright">
                    &copy; <?= date('Y') ?> CTMS. All Rights Reserved
                </div>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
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
