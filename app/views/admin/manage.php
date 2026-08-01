<?php $fields = $rows ? array_keys($rows[0]) : ['name','description','status']; ?>
<?php $formFields = array_filter($fields, fn($f) => !in_array($f, ['id','created_at','updated_at'], true)); ?>
<div class="page-head"><div><h1><?= e(ucfirst(str_replace('_',' ',$table))) ?></h1><p>Database-driven CMS and reference data management.</p></div><button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#manageDialog"><i class="bi bi-plus-lg"></i> Add Record</button></div>
<div class="panel">
    <div class="panel-head">
        <div><h3>Records</h3><span class="panel-sub">All <?= e(ucfirst(str_replace('_',' ',$table))) ?> on the platform</span></div>
        <span class="tk-count-chip"><i class="bi bi-database"></i> <?= count($rows) ?> records</span>
    </div>
    <div class="panel-body panel-body-flush table-responsive">
        <table class="table data-table">
            <thead><tr><?php foreach ($fields as $f): ?><th><?= e(ucfirst(str_replace('_',' ',$f))) ?></th><?php endforeach; ?><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <?php foreach ($fields as $f): ?>
                        <td><?= e(mb_strimwidth((string)$r[$f],0,80,'...')) ?></td>
                    <?php endforeach; ?>
                    <td class="text-end">
                        <form method="post" action="<?= url('admin/manage/delete') ?>" data-confirm="Delete this record?" class="d-inline-flex">
                            <?= csrf_field() ?>
                            <input type="hidden" name="table" value="<?= e($table) ?>">
                            <input type="hidden" name="id" value="<?= e($r['id']) ?>">
                            <button class="tk-icon-btn" title="Delete record"><i class="bi bi-trash3"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade task-dialog-modal" id="manageDialog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <div class="task-dialog">
                    <div class="td-hero">
                        <div class="td-hero-top"><span class="td-chip"><i class="bi bi-database-add"></i> New record</span></div>
                        <h2 class="td-title">Add <?= e(ucfirst(str_replace('_',' ',$table))) ?></h2>
                        <div class="td-meta"><span><i class="bi bi-info-circle"></i> ID blank for a new record, or set it to update an existing one.</span></div>
                    </div>
                    <div class="td-body">
                        <form method="post" action="<?= url('admin/manage/save') ?>" class="td-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="table" value="<?= e($table) ?>">
                            <div class="mb-1">
                                <label class="form-label mb-1">ID</label>
                                <input class="form-control" name="id" placeholder="Blank for new, set for edit">
                            </div>
                            <?php foreach ($formFields as $f): ?>
                                <div class="mb-1">
                                    <label class="form-label mb-1"><?= e(ucfirst(str_replace('_',' ',$f))) ?></label>
                                    <?php if (in_array($f, ['body','description','quote'], true)): ?>
                                        <textarea class="form-control" name="<?= e($f) ?>" rows="4"></textarea>
                                    <?php else: ?>
                                        <input class="form-control" name="<?= e($f) ?>">
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            <button class="btn btn-success">Save Record</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
