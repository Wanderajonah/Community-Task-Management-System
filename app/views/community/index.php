<div class="dash-hero">
    <div>
        <h1>Community Notice Board</h1>
        <p>Announcements, training, opportunities and local events around Banda.</p>
    </div>
</div>

<div class="dash-grid dash-grid-main">
    <div class="dash-panel">
        <div class="dash-panel-head">
            <h3><i class="bi bi-megaphone"></i> Announcements <?php if (!empty($announcements)): ?><span class="dash-count"><?= count($announcements) ?></span><?php endif; ?></h3>
            <span class="dash-panel-meta">Latest updates</span>
        </div>
        <?php if (empty($announcements)): ?>
            <div class="dash-empty"><i class="bi bi-megaphone"></i>No announcements yet.</div>
        <?php else: ?>
            <?php foreach ($announcements as $a): ?>
                <article class="dash-announcement">
                    <span class="dash-announcement-icon"><i class="bi bi-megaphone"></i></span>
                    <div class="dash-announcement-body">
                        <div class="dash-announcement-top">
                            <span class="dash-pill dash-pill-<?= e($a['type'] === 'training' ? 'accepted' : ($a['type'] === 'opportunity' ? 'pending' : 'default')) ?>"><?= e(ucfirst($a['type'])) ?></span>
                            <time><?= e(date('M j, Y', strtotime($a['published_at'] ?? $a['created_at']))) ?></time>
                        </div>
                        <h4><?= e($a['title']) ?></h4>
                        <p><?= e($a['body']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="dash-panel">
        <div class="dash-panel-head">
            <h3><i class="bi bi-calendar-event"></i> Events &amp; Training <?php if (!empty($events)): ?><span class="dash-count"><?= count($events) ?></span><?php endif; ?></h3>
        </div>
        <?php if (empty($events)): ?>
            <div class="dash-empty"><i class="bi bi-calendar-x"></i>No events scheduled.</div>
        <?php else: ?>
            <?php foreach ($events as $e): ?>
                <article class="dash-event">
                    <div class="dash-event-date">
                        <strong><?= e(date('d', strtotime($e['starts_at']))) ?></strong>
                        <span><?= e(date('M', strtotime($e['starts_at']))) ?></span>
                    </div>
                    <div class="dash-event-body">
                        <h4><?= e($e['title']) ?></h4>
                        <p><?= e($e['body']) ?></p>
                        <small><i class="bi bi-geo-alt"></i> <?= e($e['venue']) ?> · <i class="bi bi-clock"></i> <?= e(date('g:i A', strtotime($e['starts_at']))) ?></small>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
