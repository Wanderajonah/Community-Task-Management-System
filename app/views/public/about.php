<?php $stats = $data['stats']; ?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-inner">
            <span class="page-badge"><i class="bi bi-info-circle"></i> About the Platform</span>
            <h1 class="page-title">Connecting Banda's <span>workers</span> &amp; <span>households</span></h1>
            <p class="page-sub">The Community-Based Task Management System (CTMS) is a local marketplace that brings jobs and trusted, verified workers together in one low-cost place.</p>
            <a class="cp-btn" href="<?= url('jobs') ?>"><span class="btn-text">Browse Jobs</span><span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span></a>
        </div>
    </div>
</section>

<section class="section about-section">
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
                    <h4 class="sub-title">Our Story</h4>
                    <h2 class="section-title">From notice boards to a <span style="color:var(--cp-primary)">trusted marketplace</span></h2>
                    <p class="mt-3">Banda relied on scattered WhatsApp posts, notice boards and word-of-mouth brokers. That made it hard to know who to trust, what to charge and whether the work was real. CTMS replaces that with one central platform for verified local jobs, worker profiles, ratings and community oversight.</p>
                    <p class="mt-3">Our mission is to make earning and hiring simple, fair and affordable for every household, business and worker in the community — while keeping a <?= e(config('app.commission_label')) ?> platform commission instead of a broker's cut.</p>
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
                            <h4>Trust &amp; safety</h4>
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
            </div>
        </div>
    </div>
</section>

<section class="section features-section">
    <div class="container">
        <div class="section-heading text-center white-content" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">Platform Features</h4>
            <h2 class="section-title">Everything you need to <span style="color:var(--cp-primary)">get tasks done</span></h2>
            <p class="mt-2 white-content">Built for the community, the system packs the tools that make hiring and working local, transparent and safe.</p>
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
                <h3>Ratings &amp; Reviews</h3>
                <p>Community-driven quality assurance with published ratings and transparent feedback for every completed task.</p>
            </div>
            <div class="feature-card">
                <div class="fc-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Escrow Protection</h3>
                <p>Job money is held safely in escrow and released automatically only once both the client and worker confirm the work is done.</p>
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
            <div class="feature-card">
                <div class="fc-icon"><i class="fa-solid fa-wallet"></i></div>
                <h3>Secure Wallet</h3>
                <p>Clients top up a wallet to fund jobs and workers withdraw earnings straight to mobile money or bank.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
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
                <p>Workers build a profile, get verified, apply to jobs with their CV and earn through a transparent escrow and wallet system.</p>
                <ul>
                    <li><i class="fa-solid fa-circle-check"></i> Verified worker profiles</li>
                    <li><i class="fa-solid fa-circle-check"></i> Bid and apply with CV</li>
                    <li><i class="fa-solid fa-circle-check"></i> Withdraw earnings anytime</li>
                </ul>
                <a class="cp-btn" href="<?= url('register') ?>"><span class="btn-text">Register as a Worker</span></a>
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

<section class="section" style="background:var(--cp-bg-1);">
    <div class="container">
        <div class="section-heading text-center" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">How It Works</h4>
            <h2 class="section-title">Simple <span style="color:var(--cp-primary)">4-step</span> process</h2>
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
                <p>Workers apply, bid or receive nearby opportunities matching their skills.</p>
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
                <p>Escrow is released when both parties confirm; reviews close the job record.</p>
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

<section class="section testimonials-section">
    <div class="container">
        <div class="section-heading text-center" style="justify-items:center;">
            <h4 class="sub-title" style="justify-content:center;">Testimonials</h4>
            <h2 class="section-title">What our <span style="color:var(--cp-primary)">community says</span></h2>
        </div>
        <div class="row g-4">
            <?php foreach ($data['testimonials'] as $t): ?>
                <?php $parts = explode(' ', $t['name']); $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1)); ?>
                <div class="col-md-4">
                    <div class="testimonial-card h-100">
                        <div class="stars">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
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

<section class="section cta-section">
    <div class="container">
        <div class="cta-box">
            <div>
                <h4 class="sub-title">Ready to get started?</h4>
                <h2 class="section-title">Join <?= e($stats['users']) ?>+ community members today</h2>
                <p>Create a free account and start posting tasks or earning from jobs in Banda.</p>
            </div>
            <div class="cta-actions">
                <a class="cp-btn" href="<?= url('register') ?>"><span class="btn-text">Create Account</span><span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span></a>
                <a class="cp-btn cp-btn-outline" href="<?= url('login') ?>"><span class="btn-text">Login</span></a>
            </div>
        </div>
    </div>
</section>
