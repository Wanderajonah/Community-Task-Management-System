<?php $stats = $data['stats']; ?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-content">
                    <span class="hero-badge"><i class="bi bi-geo-alt-fill"></i> Banda, Nakawa Division</span>
                    <h1 class="hero-title">Find trusted workers for <span>community jobs</span></h1>
                    <p class="hero-desc">A centralized marketplace for cleaning, gardening, repairs, moving and painting tasks across Banda zones — with verified local workers, ratings and community oversight.</p>
                    <div class="hero-actions">
                        <a class="cp-btn" href="<?= url('register') ?>">
                            <span class="btn-text">Post a Task</span>
                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                        <a class="cp-btn cp-btn-outline" href="<?= url('register') ?>">
                            <span class="btn-text">Become a Worker</span>
                        </a>
                    </div>
                    <div class="hero-stats-wrap">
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
            <div class="col-lg-6">
                <div class="hero-image">
                    <img class="hero-illustration" src="<?= asset('images/hero.jpg') ?>" alt="Community workers in Banda">

                    <div class="hero-card top-right">
                        <div class="card-icon green"><i class="fa-regular fa-bolt"></i></div>
                        <div>
                            <div class="card-label">Real-time Matching</div>
                            <div class="card-value"><?= e($stats['completed']) ?> jobs done</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-stats">
            <div class="hero-stat-card">
                <i class="bi bi-people"></i>
                <div class="hs-number"><?= e($stats['users']) ?>+</div>
                <div class="hs-label">Registered Users</div>
            </div>
            <div class="hero-stat-card">
                <i class="bi bi-person-check"></i>
                <div class="hs-number"><?= e($stats['workers']) ?>+</div>
                <div class="hs-label">Available Workers</div>
            </div>
            <div class="hero-stat-card">
                <i class="bi bi-check2-circle"></i>
                <div class="hs-number"><?= e($stats['completed']) ?>+</div>
                <div class="hs-label">Completed Jobs</div>
            </div>
            <div class="hero-stat-card">
                <i class="bi bi-geo-alt"></i>
                <div class="hs-number"><?= e($stats['communities']) ?></div>
                <div class="hs-label">Communities</div>
            </div>
        </div>
    </div>
</section>

<section id="sides" class="section sides-section">
    <div class="container">
        <div class="section-heading text-center" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">Who It Serves</h4>
            <h2 class="section-title">Job seekers <span style="color:var(--cp-primary)">&amp;</span> job posters</h2>
            <p class="mt-2">The system brings the two sides of Banda's labour market together in one place.</p>
        </div>
        <div class="sides-grid">
            <div class="side-card">
                <div class="side-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                <span class="side-count"><?= e($stats['workers']) ?>+</span>
                <h3>Job Seekers</h3>
                <p>Workers looking for jobs apply with a CV or application letter, bid on paid adverts or join volunteer opportunities across Banda.</p>
                <ul>
                    <li><i class="fa-solid fa-circle-check"></i> Apply with CV &amp; cover letter</li>
                    <li><i class="fa-solid fa-circle-check"></i> Browse paid &amp; volunteer jobs</li>
                    <li><i class="fa-solid fa-circle-check"></i> Get hired, rated and reviewed</li>
                </ul>
                <a class="cp-btn cp-btn-outline" href="<?= url('register') ?>"><span class="btn-text">Register as a Job Seeker</span></a>
            </div>
            <div class="side-card">
                <div class="side-icon"><i class="fa-solid fa-bullhorn"></i></div>
                <span class="side-count"><?= e($stats['clients']) ?>+</span>
                <h3>Job Posters</h3>
                <p>Clients and organisations advertise jobs with standard advert fields — qualifications, required skills, age bracket, pay rate and period.</p>
                <ul>
                    <li><i class="fa-solid fa-circle-check"></i> Advertise through Banda organisations</li>
                    <li><i class="fa-solid fa-circle-check"></i> Shortlist from CVs &amp; letters</li>
                    <li><i class="fa-solid fa-circle-check"></i> Pay a <?= e(config('app.commission_label')) ?> platform fee</li>
                </ul>
                <a class="cp-btn" href="<?= url('register') ?>"><span class="btn-text">Register as a Job Poster</span></a>
            </div>
        </div>
    </div>
</section>

<section id="about" class="section about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-images">
                <div class="about-img about-img-1">
                    <img src="<?= asset('images/about-1.jpg') ?>" alt="Community worker on a gardening task">
                </div>
                <div class="about-img about-img-2">
                    <img src="<?= asset('images/about-2.jpg') ?>" alt="Banda community members collaborating">
                </div>
                <div class="about-exp">
                    <div class="exp-icon"><i class="fa-regular fa-users"></i></div>
                    <div>
                        <div class="exp-number"><?= e($stats['communities']) ?></div>
                        <div class="exp-label">Active Communities</div>
                    </div>
                </div>
            </div>
            <div class="about-content">
                <div class="section-heading">
                    <h4 class="sub-title">About the System</h4>
                    <h2 class="section-title">Smart matching, <span style="color:var(--cp-primary)">stronger communities</span></h2>
                    <p class="mt-3">The system replaces scattered WhatsApp posts, notice boards and word-of-mouth brokers with one low-cost platform for verified local jobs, worker profiles, ratings and community oversight.</p>
                </div>
                <div class="about-features">
                    <div class="about-feat">
                        <div class="feat-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                        </div>
                        <div>
                            <h4>Fragmented no more</h4>
                            <p>All job information in one place</p>
                        </div>
                    </div>
                    <div class="about-feat">
                        <div class="feat-icon">
                            <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                        </div>
                        <div>
                            <h4>Always up to date</h4>
                            <p>Real-time listings, no outdated posts</p>
                        </div>
                    </div>
                    <div class="about-feat">
                        <div class="feat-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
                        </div>
                        <div>
                            <h4>Trust & safety</h4>
                            <p>Verified workers with community ratings</p>
                        </div>
                    </div>
                    <div class="about-feat">
                        <div class="feat-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        </div>
                        <div>
                            <h4>Hyper-local</h4>
                            <p>Matching within Banda zones</p>
                        </div>
                    </div>
                </div>
                <div class="about-more">
                    <a class="cp-btn cp-btn-outline" href="<?= url('about') ?>">
                        <span class="btn-text">View More About the System</span>
                        <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="categories" class="section services-section">
    <div class="container">
        <div class="section-heading text-center" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">Our Services</h4>
            <h2 class="section-title">Future-ready <span style="color:var(--cp-primary)">service categories</span></h2>
            <p class="mt-2">Common casual jobs requested by households, businesses and landlords in Banda.</p>
        </div>
        <div class="services-grid">
            <?php foreach (array_slice($data['categories'], 0, 4) as $cat): ?>
                <div class="service-card">
                    <div class="svc-icon"><i class="bi <?= e($cat['icon']) ?>"></i></div>
                    <h3><?= e($cat['name']) ?></h3>
                    <p><?= e($cat['description']) ?></p>
                    <a href="<?= url('register') ?>" class="read-link">Find Workers <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a class="cp-btn cp-btn-outline" href="<?= url('register') ?>">
                <span class="btn-text">View All Services</span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>
    </div>
</section>

<section class="section features-section">
    <div class="container">
        <div class="section-heading text-center white-content" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">Platform Features</h4>
            <h2 class="section-title">Everything you need to <span style="color:var(--cp-primary)">get tasks done</span></h2>
        </div>
        <div class="features-row">
            <div class="feature-card">
                <div class="fc-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                <h3>Smart Job Search</h3>
                <p>Find the right tasks or workers quickly with powerful filters, categories and location-based matching across Banda zones.</p>
            </div>
            <div class="feature-card">
                <div class="fc-icon"><i class="fa-solid fa-shield-check"></i></div>
                <h3>Verified Profiles</h3>
                <p>Workers and clients build trust through community verification, ratings, detailed profiles and complete audit trails.</p>
            </div>
            <div class="feature-card">
                <div class="fc-icon"><i class="fa-solid fa-message"></i></div>
                <h3>In-App Chat</h3>
                <p>Discuss task details, negotiate bids and coordinate logistics directly through the platform messaging system.</p>
            </div>
            <div class="feature-card">
                <div class="fc-icon"><i class="fa-solid fa-star"></i></div>
                <h3>Ratings & Reviews</h3>
                <p>Community-driven quality assurance with published ratings, fraud alerts and transparent feedback for every completed task.</p>
            </div>
            <div class="feature-card">
                <div class="fc-icon"><i class="fa-solid fa-bell"></i></div>
                <h3>Real-time Notifications</h3>
                <p>Stay informed with instant alerts for job applications, hires, messages and community announcements.</p>
            </div>
            <div class="feature-card">
                <div class="fc-icon"><i class="fa-solid fa-chart-line"></i></div>
                <h3>Community Oversight</h3>
                <p>Admin oversight ensures fair practices, resolves disputes and maintains a trusted marketplace for everyone.</p>
            </div>
        </div>
    </div>
</section>

<section id="jobs" class="section jobs-section">
    <div class="container">
        <div class="section-heading">
            <h4 class="sub-title">Marketplace</h4>
            <h2 class="section-title">Latest community jobs & popular workers</h2>
        </div>
        <div class="jobs-grid">
            <div>
                <div class="jobs-panel-title">
                    <span class="panel-icon"><i class="fa-solid fa-briefcase"></i></span>
                    <h3>Latest Jobs</h3>
                </div>
                <?php foreach ($data['jobs'] as $job): ?>
                    <div class="job-item">
                        <div class="job-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <div class="job-info">
                            <strong><?= e($job['title']) ?></strong>
                            <span><i class="fa-solid fa-location-dot"></i> <?= e($job['community'] ?? 'Banda') ?> · <?= e($job['category']) ?></span>
                        </div>
                        <div class="job-budget"><?= money($job['budget']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div>
                <div class="jobs-panel-title">
                    <span class="panel-icon"><i class="fa-solid fa-users"></i></span>
                    <h3>Popular Workers</h3>
                </div>
                <?php foreach ($data['workers'] as $worker): ?>
                    <?php
                        $parts = explode(' ', e($worker['name']));
                        $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
                        $status = strtolower(e($worker['availability_status']));
                        $rating = (float)$worker['rating'];
                    ?>
                    <div class="worker-item">
                        <div class="worker-avatar"><?= $initials ?></div>
                        <div class="worker-info">
                            <strong><?= e($worker['name']) ?></strong>
                            <span class="worker-status"><i class="fa-solid fa-circle <?= $status === 'available' ? '' : 'offline' ?>"></i><?= e($worker['availability_status']) ?> · <?= e($worker['community'] ?? 'Banda') ?></span>
                        </div>
                        <?php if ($rating > 0): ?>
                            <div class="worker-rating"><i class="fa-solid fa-star"></i> <?= number_format($rating, 1) ?></div>
                        <?php else: ?>
                            <div class="worker-rating new"><i class="fa-solid fa-plus"></i> New</div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="jobs-more">
            <a class="cp-btn" href="<?= url('jobs') ?>">
                <span class="btn-text">View All Jobs</span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>
    </div>
</section>

<section id="announcements" class="section announcements-section">
    <div class="container">
        <div class="section-heading">
            <h4 class="sub-title">Stay Informed</h4>
            <h2 class="section-title">Community announcements <span style="color:var(--cp-primary)">&amp;</span> organisations</h2>
            <p class="mt-3">Recent notices and the Banda organisations that advertise jobs through the system.</p>
        </div>
        <div class="announce-org-grid">
            <div>
                <div class="jobs-panel-title">
                    <span class="panel-icon"><i class="fa-solid fa-bullhorn"></i></span>
                    <h3>Latest Announcements</h3>
                </div>
                <?php if ($data['announcements']): ?>
                    <?php foreach ($data['announcements'] as $a): ?>
                        <div class="announcement-item">
                            <div class="announcement-icon"><i class="fa-regular fa-bell"></i></div>
                            <div class="announcement-info">
                                <strong><?= e($a['title']) ?></strong>
                                <span><?= e($a['published_at'] ? date('M j, Y', strtotime($a['published_at'])) : '') ?></span>
                                <p><?= e(mb_strimwidth($a['body'], 0, 110, '…')) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="td-empty"><i class="bi bi-inbox"></i> No announcements yet.</p>
                <?php endif; ?>
            </div>
            <div>
                <div class="jobs-panel-title">
                    <span class="panel-icon"><i class="fa-solid fa-building"></i></span>
                    <h3>Organisations &amp; Locations</h3>
                </div>
                <?php if ($data['organizations']): ?>
                    <?php foreach ($data['organizations'] as $o): ?>
                        <div class="org-item">
                            <div class="org-avatar"><?= e(strtoupper(substr($o['name'], 0, 1))) ?></div>
                            <div class="org-info">
                                <strong><?= e($o['name']) ?></strong>
                                <span><i class="fa-solid fa-location-dot"></i> <?= e($o['location']) ?><?= $o['sector'] ? ' &middot; ' . e($o['sector']) : '' ?></span>
                            </div>
                            <div class="org-jobs"><?= (int)$o['jobs_count'] ?> jobs</div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="td-empty"><i class="bi bi-inbox"></i> No organisations yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section commission-section">
    <div class="container">
        <div class="commission-box">
            <div class="commission-icon"><i class="fa-solid fa-percent"></i></div>
            <div class="commission-text">
                <h4 class="sub-title">Sustainable &amp; affordable</h4>
                <h2 class="section-title">A small <?= e(config('app.commission_label')) ?> platform commission keeps it running</h2>
                <p>When a client pays for a completed job, the system keeps a <?= e(config('app.commission_label')) ?> platform fee and the rest goes to the worker. This is far cheaper than a broker's cut, so the community task management system stays self-sustaining while keeping jobs affordable for households.</p>
            </div>
            <div class="commission-note">
                <div><span>Platform keeps</span><strong><?= e(config('app.commission_label')) ?> per payment</strong></div>
                <div><span>Charged only on</span><strong>Completed jobs</strong></div>
            </div>
        </div>
    </div>
</section>

<section id="how" class="section">
    <div class="container">
        <div class="section-heading text-center" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">How It Works</h4>
            <h2 class="section-title">Simple <span style="color:var(--cp-primary)">4-step</span> process</h2>
            <p class="mt-2">From applying for a job to advertising one — here's how the Community Task Management System (CTMS) works.</p>
        </div>
        <div class="how-grid">
            <div class="how-card">
                <span class="step-number">01</span>
                <div class="how-icon"><i class="fa-solid fa-bullhorn"></i></div>
                <h3>Post</h3>
                <p>Providers post a nearby task with budget, description and location.</p>
            </div>
            <div class="how-card">
                <span class="step-number">02</span>
                <div class="how-icon"><i class="fa-solid fa-handshake"></i></div>
                <h3>Match</h3>
                <p>Workers apply, bid or receive instant nearby opportunities matching their skills.</p>
            </div>
            <div class="how-card">
                <span class="step-number">03</span>
                <div class="how-icon"><i class="fa-solid fa-circle-check"></i></div>
                <h3>Verify</h3>
                <p>Community ratings, reviews and verification reduce fraud and build trust.</p>
            </div>
            <div class="how-card">
                <span class="step-number">04</span>
                <div class="how-icon"><i class="fa-solid fa-square-check"></i></div>
                <h3>Complete</h3>
                <p>Payments and reviews close the job record. Ratings help the community.</p>
            </div>
        </div>
    </div>
</section>

<section class="section testimonials-section">
    <div class="container">
        <div class="section-heading text-center" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">Testimonials</h4>
            <h2 class="section-title">What our <span style="color:var(--cp-primary)">community says</span></h2>
            <p class="mt-2">Hear from the people who use the Community Task Management System every day.</p>
        </div>
        <div class="row g-4">
            <?php $names = explode(' ', $t['name'] ?? 'U U'); $initials = strtoupper(substr($names[0]??'',0,1).substr($names[1]??'',0,1)); ?>
            <?php foreach ($data['testimonials'] as $t): ?>
                <?php $parts = explode(' ', $t['name']); $initials = strtoupper(substr($parts[0]??'',0,1).substr($parts[1]??'',0,1)); ?>
                <div class="col-md-4">
                    <div class="testimonial-card h-100">
                        <div class="stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                        <blockquote>"<?= e($t['quote']) ?>"</blockquote>
                        <div class="testimonial-author">
                            <div class="avatar"><?= $initials ?></div>
                            <div class="author-info">
                                <strong><?= e($t['name']) ?></strong>
                                <span><?= e($t['role']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="faq" class="section faq-section">
    <div class="container">
        <div class="section-heading text-center" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">FAQ</h4>
            <h2 class="section-title">Frequently asked <span style="color:var(--cp-primary)">questions</span></h2>
            <p class="mt-2">Quick answers to common questions about the Community Task Management System.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="faq-list">
                    <?php foreach ($data['faqs'] as $i => $faq): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f<?= $i ?>">
                                    <?= e($faq['title']) ?>
                                </button>
                            </h2>
                            <div id="f<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body"><?= e($faq['body']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="section contact-section">
    <div class="container">
        <div class="section-heading text-center" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">Contact</h4>
            <h2 class="section-title">Get in <span style="color:var(--cp-primary)">touch</span></h2>
            <p class="mt-2">Have a question or want to partner with us? Send us a message.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="contact-card">
                    <form method="post" action="<?= url('contact') ?>" class="contact-form">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input id="name" class="form-control" name="name" placeholder="e.g. John Mukasa" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input id="email" class="form-control" name="email" type="email" placeholder="e.g. john@example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" class="form-control" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button class="cp-btn" style="justify-content:center;"><span class="btn-text">Send Message</span> <span class="btn-icon"><i class="fa-regular fa-paper-plane"></i></span></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
