<div class="task-dialog" id="taskDialog">
    <div class="td-hero">
        <h1 class="td-title" style="margin-bottom:4px">Post a Task</h1>
        <div class="td-meta"><span><i class="bi bi-info-circle"></i> Use clear details, exact Banda zone, fair budget and completion date.</span></div>
    </div>
    <div class="td-body">
        <form class="td-form" method="post" action="<?= url('tasks') ?>">
            <?= csrf_field() ?>
            <h3>Task details</h3>
            <input class="form-control" name="title" required placeholder="Title — e.g. Clean my compound" maxlength="200">
            <div class="row g-3">
                <div class="col-sm-4">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category_id" data-other-select data-other-input="#postNewCategory" required>
                        <option value="">Select category</option>
                        <?php foreach (array_slice($categories, 0, 5) as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
                        <option value="__other">Other…</option>
                    </select>
                    <input class="form-control mt-2" type="text" id="postNewCategory" name="new_category" placeholder="Type a new category" style="display:none">
                </div>
                <div class="col-sm-4">
                    <label class="form-label">Community</label>
                    <select class="form-select" name="community_id" data-other-select data-other-input="#postNewCommunity">
                        <option value="">Banda general</option>
                        <?php foreach (array_slice($communities, 0, 5) as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
                        <option value="__other">Other…</option>
                    </select>
                    <input class="form-control mt-2" type="text" id="postNewCommunity" name="new_community" placeholder="Type a new community" style="display:none">
                </div>
                <div class="col-sm-4">
                    <label class="form-label">Budget (UGX)</label>
                    <input class="form-control" type="number" name="budget" min="0" required placeholder="e.g. 20000">
                </div>
            </div>
            <input class="form-control" type="datetime-local" name="due_at" required>
            <input class="form-control" name="location" required placeholder="Location — e.g. Banda, Nakawa">
            <textarea class="form-control" name="description" rows="4" required placeholder="Describe the work, requirements and expectations"></textarea>
            <button class="btn btn-success" type="submit"><i class="bi bi-send"></i> Publish Task</button>
        </form>
    </div>
</div>
