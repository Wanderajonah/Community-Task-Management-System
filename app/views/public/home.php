<?php $stats = $data['stats']; ?>

<!-- ============ HERO SLIDER ============ -->
<section class="fm-hero" id="fm-hero">
    <div class="fm-hero-slides" id="fmHeroSlides">
        <div class="fm-hero-slide active">
            <div class="fm-hero-bg" style="background-image:url('<?= asset('images/hero-slide-1.jpg') ?>')"></div>
            <div class="fm-hero-shade"></div>
            <div class="container fm-hero-inner">
                <span class="fm-pill"><i class="bi bi-geo-alt-fill"></i> Banda, Nakawa Division</span>
                <h1 class="fm-hero-title">Find trusted workers for <span>community jobs</span></h1>
                <p class="fm-hero-desc">A centralized marketplace for cleaning, gardening, repairs, moving and painting tasks across Banda zones — with verified local workers, ratings and community oversight.</p>
                <div class="fm-hero-actions">
                    <a class="cp-btn" href="<?= url('register') ?>">
                        <span class="btn-text">Post a Task</span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                    <a class="cp-btn fm-btn-ghost" href="<?= url('register') ?>">
                        <span class="btn-text">Become a Worker</span>
                    </a>
                </div>
                <div class="fm-hero-proof">
                    <div class="avatars">
                        <span>JM</span>
                        <span>SA</span>
                        <span>PK</span>
                        <span class="avatar-icon"><i class="fa-regular fa-plus"></i></span>
                    </div>
                    <div>
                        <div class="stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star muted"></i>
                        </div>
                        <div class="stat-text">Trusted by <?= e($stats['users']) ?>+ community members</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="fm-hero-slide">
            <div class="fm-hero-bg" style="background-image:url('<?= asset('images/hero-slide-2.jpg') ?>')"></div>
            <div class="fm-hero-shade"></div>
            <div class="container fm-hero-inner">
                <span class="fm-pill"><i class="bi bi-people-fill"></i> About the System</span>
                <h1 class="fm-hero-title">Smart matching, <span>stronger communities</span></h1>
                <p class="fm-hero-desc">The system replaces scattered WhatsApp posts, notice boards and word-of-mouth brokers with one low-cost platform for verified local jobs, worker profiles, ratings and community oversight.</p>
                <div class="fm-hero-actions">
                    <a class="cp-btn" href="<?= url('about') ?>">
                        <span class="btn-text">View More About the System</span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                    <a class="cp-btn fm-btn-ghost" href="<?= url('register') ?>">
                        <span class="btn-text">Get Started</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="fm-hero-slide">
            <div class="fm-hero-bg" style="background-image:url('<?= asset('images/hero-slide-3.jpeg') ?>')"></div>
            <div class="fm-hero-shade"></div>
            <div class="container fm-hero-inner">
                <span class="fm-pill"><i class="bi bi-briefcase-fill"></i> Marketplace</span>
                <h1 class="fm-hero-title">Latest community jobs <span>&amp; popular workers</span></h1>
                <p class="fm-hero-desc">Find the right tasks or workers quickly with powerful filters, categories and location-based matching across Banda zones.</p>
                <div class="fm-hero-actions">
                    <a class="cp-btn" href="<?= url('jobs') ?>">
                        <span class="btn-text">View All Jobs</span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                    <a class="cp-btn fm-btn-ghost" href="<?= url('register') ?>">
                        <span class="btn-text">Post a Task</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <button class="fm-arrow prev" type="button" aria-label="Previous slide"><i class="fa-solid fa-arrow-left"></i></button>
    <button class="fm-arrow next" type="button" aria-label="Next slide"><i class="fa-solid fa-arrow-right"></i></button>
    <div class="fm-hero-dots" id="fmHeroDots"></div>
</section>

<!-- ============ STATS STRIP ============ -->
<section class="fm-section fm-stats fade-in">
    <div class="container">
        <div class="fm-stats-grid">
            <div class="fm-stat">
                <span class="fm-stat-icon"><i class="bi bi-people"></i></span>
                <div class="fm-stat-num" data-count="<?= e($stats['users']) ?>"><?= e($stats['users']) ?></div>
                <div class="fm-stat-label">Registered Users</div>
            </div>
            <div class="fm-stat">
                <span class="fm-stat-icon"><i class="bi bi-person-check"></i></span>
                <div class="fm-stat-num" data-count="<?= e($stats['workers']) ?>"><?= e($stats['workers']) ?></div>
                <div class="fm-stat-label">Available Workers</div>
            </div>
            <div class="fm-stat">
                <span class="fm-stat-icon"><i class="bi bi-check2-circle"></i></span>
                <div class="fm-stat-num" data-count="<?= e($stats['completed']) ?>"><?= e($stats['completed']) ?></div>
                <div class="fm-stat-label">Completed Jobs</div>
            </div>
            <div class="fm-stat">
                <span class="fm-stat-icon"><i class="bi bi-geo-alt"></i></span>
                <div class="fm-stat-num" data-count="<?= e($stats['communities']) ?>"><?= e($stats['communities']) ?></div>
                <div class="fm-stat-label">Communities</div>
            </div>
        </div>
    </div>
</section>

<!-- ============ ABOUT ============ -->
<section id="about" class="fm-section fm-about fade-in">
    <div class="container">
        <div class="fm-about-grid">
            <div class="fm-about-media">
                <figure class="fm-about-img main">
                    <img src="<?= asset('images/about-1.jpg') ?>" alt="Community worker on a gardening task">
                </figure>
                <figure class="fm-about-img side">
                    <img src="<?= asset('images/about-2.jpg') ?>" alt="Banda community members collaborating">
                </figure>
                <div class="fm-about-exp">
                    <div class="fm-about-exp-icon"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <strong><?= e($stats['communities']) ?></strong>
                        <span>Active Communities</span>
                    </div>
                </div>
            </div>
            <div class="fm-about-copy">
                <div class="fm-head">
                    <span class="fm-kicker">About the System</span>
                    <h2 class="fm-title">Smart matching, <span>stronger communities</span></h2>
                    <p class="fm-lead">The system replaces scattered WhatsApp posts, notice boards and word-of-mouth brokers with one low-cost platform for verified local jobs, worker profiles, ratings and community oversight.</p>
                </div>
                <ul class="fm-checklist">
                    <li>
                        <span class="fm-check-icon"><i class="fa-solid fa-earth-africa"></i></span>
                        <div>
                            <h4>Fragmented no more</h4>
                            <p>All job information in one place</p>
                        </div>
                    </li>
                    <li>
                        <span class="fm-check-icon"><i class="fa-regular fa-clock"></i></span>
                        <div>
                            <h4>Always up to date</h4>
                            <p>Real-time listings, no outdated posts</p>
                        </div>
                    </li>
                    <li>
                        <span class="fm-check-icon"><i class="fa-solid fa-shield-halved"></i></span>
                        <div>
                            <h4>Trust &amp; safety</h4>
                            <p>Verified workers with community ratings</p>
                        </div>
                    </li>
                    <li>
                        <span class="fm-check-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <h4>Hyper-local</h4>
                            <p>Matching within Banda zones</p>
                        </div>
                    </li>
                </ul>
                <a class="cp-btn cp-btn-outline" href="<?= url('about') ?>">
                    <span class="btn-text">View More About the System</span>
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============ WHO IT SERVES ============ -->
<section id="sides" class="fm-section fm-serves fade-in">
    <div class="container">
        <div class="fm-head center">
            <span class="fm-kicker">Who It Serves</span>
            <h2 class="fm-title">Job seekers <span>&amp;</span> job posters</h2>
            <p>The system brings the two sides of Banda's labour market together in one place.</p>
        </div>
        <div class="fm-serves-grid">
            <div class="fm-serve-card">
                <div class="fm-serve-top">
                    <span class="fm-serve-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <span class="fm-serve-count"><?= e($stats['workers']) ?>+</span>
                </div>
                <h3>Job Seekers</h3>
                <p>Workers looking for jobs apply with a CV or application letter, bid on paid adverts or join volunteer opportunities across Banda.</p>
                <ul class="fm-check-list">
                    <li><i class="fa-solid fa-circle-check"></i> Apply with CV &amp; cover letter</li>
                    <li><i class="fa-solid fa-circle-check"></i> Browse paid &amp; volunteer jobs</li>
                    <li><i class="fa-solid fa-circle-check"></i> Get hired, rated and reviewed</li>
                </ul>
                <a class="cp-btn cp-btn-outline" href="<?= url('register') ?>"><span class="btn-text">Register as a Job Seeker</span></a>
            </div>
            <div class="fm-serve-card">
                <div class="fm-serve-top">
                    <span class="fm-serve-icon"><i class="fa-solid fa-bullhorn"></i></span>
                    <span class="fm-serve-count"><?= e($stats['clients']) ?>+</span>
                </div>
                <h3>Job Posters</h3>
                <p>Clients and organisations advertise jobs with standard advert fields — qualifications, required skills, age bracket, pay rate and period.</p>
                <ul class="fm-check-list">
                    <li><i class="fa-solid fa-circle-check"></i> Advertise through Banda organisations</li>
                    <li><i class="fa-solid fa-circle-check"></i> Shortlist from CVs &amp; letters</li>
                    <li><i class="fa-solid fa-circle-check"></i> Pay a <?= e(config('app.commission_label')) ?> platform fee</li>
                </ul>
                <a class="cp-btn" href="<?= url('register') ?>"><span class="btn-text">Register as a Job Poster</span></a>
            </div>
        </div>
    </div>
</section>

<!-- ============ SERVICES / CAUSES ============ -->
<section id="categories" class="fm-section fm-services fade-in">
    <div class="container">
        <div class="fm-head center">
            <span class="fm-kicker">Our Services</span>
            <h2 class="fm-title">Future-ready <span>service categories</span></h2>
            <p>Common casual jobs requested by households, businesses and landlords in Banda.</p>
        </div>
        <div class="fm-cards-grid">
            <?php foreach (array_slice($data['categories'], 0, 4) as $cat): ?>
                <div class="fm-cause-card">
                    <div class="fm-cause-media">
                        <span class="fm-cause-icon"><i class="bi <?= e($cat['icon']) ?>"></i></span>
                    </div>
                    <div class="fm-cause-body">
                        <h3><?= e($cat['name']) ?></h3>
                        <p><?= e($cat['description']) ?></p>
                        <a href="<?= url('register') ?>" class="fm-read">Find Workers <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="fm-center mt-4">
            <a class="cp-btn cp-btn-outline" href="<?= url('register') ?>">
                <span class="btn-text">View All Services</span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>
    </div>
</section>

<!-- ============ MARKETPLACE ============ -->
<section id="jobs" class="fm-section fm-market fade-in">
    <div class="container">
        <div class="fm-head">
            <span class="fm-kicker">Marketplace</span>
            <h2 class="fm-title">Latest community jobs &amp; popular workers</h2>
        </div>
        <div class="fm-market-grid">
            <div>
                <h3 class="fm-panel-title">
                    <span class="panel-icon"><i class="fa-solid fa-briefcase"></i></span>
                    Latest Jobs
                </h3>
                <?php foreach ($data['jobs'] as $job): ?>
                    <?php
                        $apps = (int)($job['applications'] ?? 0);
                        $width = max(6, min(100, $apps * 20));
                        $type = strtolower($job['job_type'] ?? 'paid');
                    ?>
                    <article class="fm-job-card">
                        <div class="fm-job-media">
                            <i class="bi <?= e($job['category_icon'] ?? 'fa-solid fa-briefcase') ?>"></i>
                            <span class="fm-job-badge <?= $type === 'volunteer' ? 'volunteer' : '' ?>"><?= e($type) ?></span>
                        </div>
                        <div class="fm-job-body">
                            <h4><?= e($job['title']) ?></h4>
                            <span class="fm-job-meta"><i class="fa-solid fa-location-dot"></i> <?= e($job['community'] ?? 'Banda') ?> · <?= e($job['category']) ?></span>
                            <div class="fm-job-progress"><i class="fm-progress-fill" style="width:<?= $width ?>%"></i></div>
                            <div class="fm-job-foot">
                                <strong class="fm-job-budget"><?= money($job['budget']) ?></strong>
                                <span class="fm-job-apps"><?= (int)$apps ?> application<?= $apps === 1 ? '' : 's' ?></span>
                                <a href="<?= url('jobs') ?>">View Job <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div>
                <h3 class="fm-panel-title">
                    <span class="panel-icon"><i class="fa-solid fa-users"></i></span>
                    Popular Workers
                </h3>
                <?php foreach ($data['workers'] as $worker): ?>
                    <?php
                        $parts = explode(' ', e($worker['name']));
                        $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
                        $status = strtolower(e($worker['availability_status']));
                        $rating = (float)$worker['rating'];
                    ?>
                    <article class="fm-worker-card">
                        <div class="fm-worker-avatar"><?= $initials ?></div>
                        <div class="fm-worker-info">
                            <strong><?= e($worker['name']) ?></strong>
                            <span><i class="fa-solid fa-circle <?= $status === 'available' ? '' : 'offline' ?>"></i><?= e($worker['availability_status']) ?> · <?= e($worker['community'] ?? 'Banda') ?></span>
                        </div>
                        <?php if ($rating > 0): ?>
                            <div class="fm-worker-rating"><i class="fa-solid fa-star"></i> <?= number_format($rating, 1) ?></div>
                        <?php else: ?>
                            <div class="fm-worker-rating new"><i class="fa-solid fa-plus"></i> New</div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="fm-center jobs-more">
            <a class="cp-btn" href="<?= url('jobs') ?>">
                <span class="btn-text">View All Jobs</span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>
    </div>
</section>

<!-- ============ COMMISSION CTA ============ -->
<section class="fm-cta fade-in">
    <div class="fm-cta-bg" style="background-image:url('<?= asset('images/about-2.jpg') ?>')"></div>
    <div class="fm-cta-shade"></div>
    <div class="container fm-cta-inner">
        <span class="fm-kicker">Sustainable &amp; affordable</span>
        <h2 class="fm-title">A small <?= e(config('app.commission_label')) ?> platform commission keeps it running</h2>
        <p>When a client pays for a completed job, the system keeps a <?= e(config('app.commission_label')) ?> platform fee and the rest goes to the worker. This is far cheaper than a broker's cut, so the community task management system stays self-sustaining while keeping jobs affordable for households.</p>
        <div class="fm-cta-notes">
            <div><span>Platform keeps</span><strong><?= e(config('app.commission_label')) ?> per payment</strong></div>
            <div><span>Charged only on</span><strong>Completed jobs</strong></div>
        </div>
    </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section id="how" class="fm-section fm-how fade-in">
    <div class="container">
        <div class="fm-head center">
            <span class="fm-kicker">How It Works</span>
            <h2 class="fm-title">Simple <span>4-step</span> process</h2>
            <p>From applying for a job to advertising one — here's how the Community Task Management System (CTMS) works.</p>
        </div>
        <div class="fm-how-grid">
            <div class="fm-how-card">
                <span class="fm-step-number">01</span>
                <div class="fm-how-icon"><i class="fa-solid fa-bullhorn"></i></div>
                <h3>Post</h3>
                <p>Providers post a nearby task with budget, description and location.</p>
            </div>
            <div class="fm-how-card">
                <span class="fm-step-number">02</span>
                <div class="fm-how-icon"><i class="fa-solid fa-handshake"></i></div>
                <h3>Match</h3>
                <p>Workers apply, bid or receive instant nearby opportunities matching their skills.</p>
            </div>
            <div class="fm-how-card">
                <span class="fm-step-number">03</span>
                <div class="fm-how-icon"><i class="fa-solid fa-circle-check"></i></div>
                <h3>Verify</h3>
                <p>Community ratings, reviews and verification reduce fraud and build trust.</p>
            </div>
            <div class="fm-how-card">
                <span class="fm-step-number">04</span>
                <div class="fm-how-icon"><i class="fa-solid fa-square-check"></i></div>
                <h3>Complete</h3>
                <p>Payments and reviews close the job record. Ratings help the community.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<section class="fm-section fm-testimonials fade-in">
    <div class="container">
        <div class="fm-head center">
            <span class="fm-kicker">Testimonials</span>
            <h2 class="fm-title">What our <span>community says</span></h2>
            <p>Hear from the people who use the Community Task Management System every day.</p>
        </div>
        <div class="fm-tcarousel" id="fmTestimonials">
            <div class="fm-t-wrap">
                <div class="fm-t-track" id="fmTracks">
                    <?php foreach ($data['testimonials'] as $t): ?>
                        <?php $parts = explode(' ', $t['name']); $initials = strtoupper(substr($parts[0]??'',0,1).substr($parts[1]??'',0,1)); ?>
                        <div class="fm-t-slide">
                            <div class="fm-t-card">
                                <div class="stars">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <blockquote>"<?= e($t['quote']) ?>"</blockquote>
                                <div class="fm-t-author">
                                    <div class="fm-t-avatar-thumb">
                                        <span><?= $initials ?></span>
                                    </div>
                                    <div class="fm-t-avatar-info">
                                        <h4><?= e($t['name']) ?></h4>
                                        <span><?= e($t['role']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="fm-t-nav">
                <button type="button" id="fmTPrev" aria-label="Previous testimonials"><i class="fa-solid fa-arrow-left"></i></button>
                <button type="button" id="fmTNext" aria-label="Next testimonials"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
    </div>
</section>

<!-- ============ FAQ ============ -->
<section id="faq" class="fm-section fm-faq fade-in">
    <div class="container">
        <div class="fm-faq-bg">
            <div class="fm-faq-grid">
                <div class="fm-faq-intro">
                    <div class="fm-faq-head">
                        <span class="fm-kicker">Explore More With Us</span>
                        <h2 class="fm-faq-title">Frequently asked <span>questions</span></h2>
                        <p>Quick answers to common questions about the Community Task Management System.</p>
                    </div>
                    <ul class="fm-faq-list-ul">
                        <li><i class="fa-solid fa-circle-check"></i> Register free and post a task in minutes</li>
                        <li><i class="fa-solid fa-circle-check"></i> Verified local workers with public ratings</li>
                        <li><i class="fa-solid fa-circle-check"></i> Transparent pricing and safe payments</li>
                    </ul>
                    <div class="fm-faq-call">
                        <a href="#contact" class="fm-faq-call-btn"><i class="fa-solid fa-phone"></i> Need Help? Contact Us</a>
                    </div>
                </div>
                <div class="fm-faq-accordion">
                    <div class="accordion" id="faqAccordion">
                        <?php foreach ($data['faqs'] as $i => $faq): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#f<?= $i ?>"
                                        <?= $i > 0 ? 'aria-expanded="false"' : 'aria-expanded="true"' ?>>
                                        <?= e($faq['title']) ?>
                                    </button>
                                </h2>
                                <div id="f<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body"><p><?= e($faq['body']) ?></p></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
</div>
            </div>
        </div>
    </div>
</section>

<!-- ============ PLATFORM FEATURES (ncare services style) ============ -->
<section class="fm-section fm-features fade-in">
    <div class="container">
        <div class="fm-head center">
            <span class="fm-kicker">Explore Services With Us</span>
            <h2 class="fm-title">Fast And Reliable Services</h2>
        </div>
        <div class="fm-service-row">
            <div class="fm-service-item">
                <div class="fm-service-thumb">
                    <img src="<?= asset('images/about-2.jpg') ?>" alt="Ratings and reviews">
                </div>
                <div class="fm-service-info-hover">
                    <div class="fm-service-icon"><span><i class="fa-solid fa-star"></i></span></div>
                    <div class="fm-service-content">
                        <h5 class="fm-service-title"><a href="<?= url('register') ?>">Ratings &amp; Reviews</a></h5>
                        <p>Community-driven quality assurance with published ratings, fraud alerts and transparent feedback for every completed task.</p>
                        <a class="fm-service-btn" href="<?= url('register') ?>">Explore More <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>
                </div>
                <div class="fm-service-info">
                    <div class="fm-service-icon"><span><i class="fa-solid fa-star"></i></span></div>
                    <h5 class="fm-service-title"><a href="<?= url('register') ?>">Ratings &amp; Reviews</a></h5>
                </div>
            </div>
            <div class="fm-service-item">
                <div class="fm-service-thumb">
                    <img src="<?= asset('images/about-1.jpg') ?>" alt="Verified profiles">
                </div>
                <div class="fm-service-info-hover">
                    <div class="fm-service-icon"><span><i class="fa-solid fa-user-shield"></i></span></div>
                    <div class="fm-service-content">
                        <h5 class="fm-service-title"><a href="<?= url('register') ?>">Verified Profiles</a></h5>
                        <p>Workers and clients build trust through community verification, ratings, detailed profiles and complete audit trails.</p>
                        <a class="fm-service-btn" href="<?= url('register') ?>">Explore More <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>
                </div>
                <div class="fm-service-info">
                    <div class="fm-service-icon"><span><i class="fa-solid fa-user-shield"></i></span></div>
                    <h5 class="fm-service-title"><a href="<?= url('register') ?>">Verified Profiles</a></h5>
                </div>
            </div>
            <div class="fm-service-item">
                <div class="fm-service-thumb">
                    <img src="<?= asset('images/hero-slide-1.jpg') ?>" alt="Smart job search">
                </div>
                <div class="fm-service-info-hover">
                    <div class="fm-service-icon"><span><i class="fa-solid fa-magnifying-glass"></i></span></div>
                    <div class="fm-service-content">
                        <h5 class="fm-service-title"><a href="<?= url('jobs') ?>">Smart Job Search</a></h5>
                        <p>Find the right tasks or workers quickly with powerful filters, categories and location-based matching across Banda zones.</p>
                        <a class="fm-service-btn" href="<?= url('jobs') ?>">Explore More <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>
                </div>
                <div class="fm-service-info">
                    <div class="fm-service-icon"><span><i class="fa-solid fa-magnifying-glass"></i></span></div>
                    <h5 class="fm-service-title"><a href="<?= url('jobs') ?>">Smart Job Search</a></h5>
                </div>
            </div>
        </div>
    </div>
</section>
