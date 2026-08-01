<?php $editing = (bool)$task; ?>
<div class="page-head"><div><h1><?= $editing ? 'Edit Task' : 'Post a Task' ?></h1><p>Use clear details, exact Banda zone, fair budget and completion date.</p></div></div>
<form method="post" action="<?= $editing ? url('tasks/update') : url('tasks') ?>" class="panel row g-3">
    <?= csrf_field() ?><?php if ($editing): ?><input type="hidden" name="id" value="<?= e($task['id']) ?>"><?php endif; ?>
    <div class="col-md-8"><label class="form-label">Title</label><input class="form-control" name="title" value="<?= e($task['title'] ?? '') ?>" required></div>
    <div class="col-md-4"><label class="form-label">Budget</label><input class="form-control" type="number" name="budget" value="<?= e($task['budget'] ?? '') ?>" required></div>
    <div class="col-md-4"><label class="form-label">Category</label><select class="form-select" name="category_id" required><?php foreach ($categories as $c): ?><option value="<?= e($c['id']) ?>" <?= ($task['category_id'] ?? '')==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Community</label><select class="form-select" name="community_id"><option value="">Banda general</option><?php foreach ($communities as $c): ?><option value="<?= e($c['id']) ?>" <?= ($task['community_id'] ?? '')==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Due date</label><input class="form-control" type="datetime-local" name="due_at" value="<?= e(isset($task['due_at']) ? date('Y-m-d\TH:i', strtotime($task['due_at'])) : '') ?>" required></div>
    <div class="col-md-8"><label class="form-label">Location</label><input class="form-control" name="location" value="<?= e($task['location'] ?? '') ?>" required></div>
    <div class="col-md-2"><label class="form-label">Latitude</label><input class="form-control" name="latitude" value="<?= e($task['latitude'] ?? '') ?>"></div>
    <div class="col-md-2"><label class="form-label">Longitude</label><input class="form-control" name="longitude" value="<?= e($task['longitude'] ?? '') ?>"></div>
    <?php if ($editing): ?><div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach (['open','assigned','completed','cancelled','archived'] as $s): ?><option <?= $task['status']===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></div><?php else: ?><input type="hidden" name="status" value="open"><?php endif; ?>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="6" name="description" required><?= e($task['description'] ?? '') ?></textarea></div>
    <div class="col-12"><button class="btn btn-success"><?= $editing ? 'Save Changes' : 'Publish Task' ?></button></div>
</form>
