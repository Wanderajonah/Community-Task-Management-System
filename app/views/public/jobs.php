<?php $__filters = $filters ?? []; ?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-inner">
            <span class="page-badge"><i class="bi bi-briefcase"></i> Marketplace</span>
            <h1 class="page-title">Find your next <span>community job</span></h1>
            <p class="page-sub">Browse <?= (int)$total ?> open jobs posted by households and organisations across Banda, Nakawa Division.</p>
            <form method="get" action="<?= url('jobs') ?>" class="page-search">
                <div class="page-search-input">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" name="q" value="<?= e($__filters['q'] ?? '') ?>" placeholder="Search by job title, skill or location…">
                </div>
                <button class="cp-btn" type="submit"><span class="btn-text">Search</span><span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span></button>
            </form>
        </div>
    </div>
</section>

<section class="section jobs-page-section">
    <div class="container">
        <div class="jobs-layout">
            <aside class="jobs-sidebar">
                <div class="jobs-filter-card">
                    <h4><i class="fa-solid fa-sliders"></i> Filters</h4>
                    <form method="get" action="<?= url('jobs') ?>" id="jobsFilterForm">
                        <?php if (!empty($__filters['q'])): ?><input type="hidden" name="q" value="<?= e($__filters['q']) ?>"><?php endif; ?>
                        <div class="filter-group">
                            <label>Category</label>
                            <select class="form-select" name="category" onchange="this.form.submit()">
                                <option value="">All categories</option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"<?= (int)($__filters['category_id'] ?? 0) === (int)$c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Job type</label>
                            <select class="form-select" name="job_type" onchange="this.form.submit()">
                                <option value="">All types</option>
                                <option value="paid"<?= ($__filters['job_type'] ?? '') === 'paid' ? ' selected' : '' ?>>Paid job</option>
                                <option value="volunteer"<?= ($__filters['job_type'] ?? '') === 'volunteer' ? ' selected' : '' ?>>Volunteer</option>
                            </select>
                        </div>
                        <a class="filter-clear" href="<?= url('jobs') ?>"><i class="fa-solid fa-rotate-left"></i> Clear filters</a>
                    </form>
                </div>
                <div class="jobs-filter-card jobs-filter-help">
                    <h4><i class="fa-solid fa-circle-question"></i> How to apply</h4>
                    <p>Create a free account, complete your worker profile and hit <strong>Apply</strong> on any open job with your bid, CV and cover letter.</p>
                    <a class="cp-btn cp-btn-sm cp-btn-outline" href="<?= url('register') ?>"><span class="btn-text">Register now</span></a>
                </div>
            </aside>

            <div class="jobs-list">
                <?php if (empty($jobs)): ?>
                    <div class="jobs-empty">
                        <i class="fa-solid fa-inbox"></i>
                        <h3>No jobs found</h3>
                        <p>Try a different search, or check back soon — new jobs are posted regularly.</p>
                        <a class="cp-btn" href="<?= url('jobs') ?>"><span class="btn-text">View all jobs</span></a>
                    </div>
                <?php else: ?>
                    <?php foreach ($jobs as $j): ?>
                        <article class="job-card">
                            <div class="job-card-icon"><i class="bi <?= e($j['icon'] ?? 'bi-briefcase') ?>"></i></div>
                            <div class="job-card-body">
                                <div class="job-card-top">
                                    <div class="job-card-title-wrap">
                                        <span class="job-chip"><?= e($j['category']) ?></span>
                                        <?php if ($j['job_type'] === 'volunteer'): ?><span class="job-chip job-chip-vol">Volunteer</span><?php endif; ?>
                                    </div>
                                    <h3 class="job-card-title"><?= e($j['title']) ?></h3>
                                    <div class="job-card-meta">
                                        <span><i class="fa-solid fa-location-dot"></i> <?= e($j['community'] ?? 'Banda') ?><?= $j['location'] ? ', ' . e($j['location']) : '' ?></span>
                                        <span><i class="fa-regular fa-calendar"></i> Due <?= e(date('M j, Y', strtotime($j['due_at']))) ?></span>
                                        <span><i class="fa-solid fa-user-tie"></i> <?= e($j['client']) ?></span>
                                        <span><i class="fa-solid fa-file-signature"></i> <?= (int)$j['applications_count'] ?> application<?= (int)$j['applications_count'] === 1 ? '' : 's' ?></span>
                                    </div>
                                </div>
                                <div class="job-card-desc"><?= e(mb_strimwidth((string)$j['description'], 0, 180, '…')) ?></div>
                                <?php if ($j['required_skills'] || $j['organization']): ?>
                                    <div class="job-card-tags">
                                        <?php if ($j['organization']): ?><span class="job-tag"><i class="fa-solid fa-building"></i> <?= e($j['organization']) ?></span><?php endif; ?>
                                        <?php foreach (array_slice(array_filter(array_map('trim', explode(',', (string)$j['required_skills']))), 0, 3) as $skill): ?>
                                            <span class="job-tag"><?= e($skill) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="job-card-side">
                                <div class="job-card-pay">
                                    <span>Pay</span>
                                    <strong><?= e(job_pay_short($j)) ?></strong>
                                </div>
                                <div class="job-card-budget">
                                    <span>Budget</span>
                                    <strong><?= money($j['budget']) ?></strong>
                                </div>
                                <a class="cp-btn cp-btn-sm" href="<?= url('register') ?>"><span class="btn-text">Apply</span><span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
