<div class="dash-hero">
    <div>
        <h1>Community Jobs</h1>
        <p>Browse, search and filter nearby Banda tasks.</p>
    </div>
    <div class="dash-hero-actions">
        <button type="button" class="dash-btn dash-btn-primary" data-post-task data-post-url="<?= url('tasks/create-dialog') ?>"><i class="bi bi-plus-lg"></i> Post a Task</button>
    </div>
</div>

<div class="dash-panel dash-filter-panel">
    <form class="dash-filters" method="get" action="<?= url('tasks') ?>">
        <div class="dash-search">
            <i class="bi bi-search"></i>
            <input type="search" name="q" value="<?= e(Request::input('q', '')) ?>" placeholder="Search title, details or location">
        </div>
        <select class="form-select" name="category_id">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?><option value="<?= e($c['id']) ?>" <?= Request::input('category_id') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
        </select>
        <select class="form-select" name="status">
            <option value="">All statuses</option>
            <?php foreach (['open', 'assigned', 'in_progress', 'completed'] as $s): ?><option <?= Request::input('status') === $s ? 'selected' : '' ?>><?= e(str_replace('_', ' ', $s)) ?></option><?php endforeach; ?>
        </select>
        <button class="dash-btn dash-btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
    </form>
</div>

<div class="dash-panel">
    <div class="dash-panel-head">
        <h3><i class="bi bi-list-task"></i> Jobs <?php if (!empty($tasks)): ?><span class="dash-count"><?= count($tasks) ?></span><?php endif; ?></h3>
        <span class="dash-panel-meta">Latest community tasks</span>
    </div>
    <?php if (empty($tasks)): ?>
        <div class="dash-empty">
            <i class="bi bi-inbox"></i>
            No jobs match your filters. Try widening your search.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table dash-table align-middle">
                <thead>
                    <tr><th>Task</th><th>Category</th><th>Location</th><th>Budget</th><th>Status</th><th>Applications</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td>
                            <div class="dash-task-name">
                                <span class="dash-task-icon-sm"><i class="bi bi-<?= e($task['icon'] ?? 'hammer') ?>"></i></span>
                                <div>
                                    <a href="<?= url('tasks/show?id=' . (int)$task['id']) ?>"><?= e($task['title']) ?></a>
                                    <small>by <?= e($task['client']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?= e($task['category']) ?></td>
                        <td class="dash-loc"><i class="bi bi-geo-alt"></i> <?= e($task['location']) ?></td>
                        <td><span class="dash-budget"><?= money($task['budget']) ?></span></td>
                        <td><span class="dash-pill dash-pill-<?= e($task['status']) ?>"><?= e(str_replace('_', ' ', $task['status'])) ?></span></td>
                        <td><span class="dash-apps"><i class="bi bi-people"></i> <?= (int)($task['applications_count'] ?? 0) ?></span></td>
                        <td><a class="dash-btn dash-btn-ghost dash-btn-sm" href="<?= url('tasks/show?id=' . (int)$task['id']) ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
