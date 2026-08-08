<div class="task-dialog" id="taskDialog">
    <div class="td-hero">
        <h1 class="td-title" style="margin-bottom:6px">Advertise a Job</h1>
        <div class="td-meta"><span>Publish a clear advert so the right job seekers in Banda can apply with their CV or an application letter.</span></div>
    </div>
    <div class="td-body">
        <h3 class="td-section-title"><i class="bi bi-briefcase"></i> Job details</h3>
        <form class="td-form" method="post" action="<?= url('tasks') ?>">
            <?= csrf_field() ?>
            <div>
                <label class="form-label">Job title</label>
                <input class="form-control" name="title" required placeholder="e.g. Clean the market stalls" maxlength="200">
            </div>
            <div class="row g-3">
                <div class="col-sm-4">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category_id" data-other-select data-other-input="#postNewCategory" required>
                        <option value="">Select category</option>
                        <?php foreach (array_slice($categories, 0, 6) as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
                        <option value="__other">Other…</option>
                    </select>
                    <input class="form-control mt-2" type="text" id="postNewCategory" name="new_category" placeholder="Type a new category" style="display:none">
                </div>
                <div class="col-sm-4">
                    <label class="form-label">Community / zone</label>
                    <select class="form-select" name="community_id" data-other-select data-other-input="#postNewCommunity">
                        <option value="">Banda general</option>
                        <?php foreach (array_slice($communities, 0, 5) as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
                        <option value="__other">Other…</option>
                    </select>
                    <input class="form-control mt-2" type="text" id="postNewCommunity" name="new_community" placeholder="Type a new community" style="display:none">
                </div>
                <div class="col-sm-4">
                    <label class="form-label">Advertising organisation</label>
                    <select class="form-select" name="organization_id">
                        <option value="">Individual / household</option>
                        <?php foreach (array_slice($organizations, 0, 8) as $o): ?><option value="<?= e($o['id']) ?>"><?= e($o['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
            </div>

            <h3 class="td-section-title" style="margin-top:1.2rem"><i class="bi bi-currency-exchange"></i> Pay &amp; conditions</h3>
            <div class="row g-3">
                <div class="col-sm-4">
                    <label class="form-label">Job type</label>
                    <select class="form-select" name="job_type" data-pay-type>
                        <option value="paid">Paid job</option>
                        <option value="volunteer">Volunteer / unpaid</option>
                    </select>
                </div>
                <div class="col-sm-4" data-pay-fields>
                    <label class="form-label">Pay rate (UGX)</label>
                    <input class="form-control" type="number" min="0" name="pay_rate" placeholder="e.g. 20000">
                </div>
                <div class="col-sm-4" data-pay-fields>
                    <label class="form-label">Pay period</label>
                    <select class="form-select" name="pay_period">
                        <option value="per_hour">Per hour</option>
                        <option value="per_day">Per day</option>
                        <option value="per_week">Per week</option>
                        <option value="per_month">Per month</option>
                        <option value="per_square_metre">Per square metre</option>
                        <option value="lump_sum">One-off payment</option>
                        <option value="negotiable">Negotiable</option>
                    </select>
                </div>
                <div class="col-sm-4">
                    <label class="form-label">Total budget (UGX)</label>
                    <input class="form-control" type="number" name="budget" min="0" required placeholder="e.g. 20000">
                </div>
                <div class="col-sm-4">
                    <label class="form-label">Minimum age</label>
                    <input class="form-control" type="number" name="min_age" min="14" max="70" placeholder="e.g. 18">
                </div>
                <div class="col-sm-4">
                    <label class="form-label">Maximum age</label>
                    <input class="form-control" type="number" name="max_age" min="14" max="70" placeholder="e.g. 40">
                </div>
                <div class="col-sm-4">
                    <label class="form-label">Completion date</label>
                    <input class="form-control" type="datetime-local" name="due_at" required>
                </div>
                <div class="col-sm-8">
                    <label class="form-label">Location</label>
                    <input class="form-control" name="location" required placeholder="e.g. Banda Market, Banda Zone B5">
                </div>
            </div>

            <h3 class="td-section-title" style="margin-top:1.2rem"><i class="bi bi-list-check"></i> Requirements</h3>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Qualifications</label>
                    <textarea class="form-control" name="qualifications" rows="2" placeholder="e.g. S4 certificate minimum; 2 years experience preferred"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Required skills</label>
                    <textarea class="form-control" name="required_skills" rows="2" placeholder="e.g. Cleaning, team work, physical fitness"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Job description</label>
                    <textarea class="form-control" name="description" rows="4" required placeholder="Describe the work, duties and what applicants should know"></textarea>
                    <div class="form-text">The clearer your advert, the faster suitable job seekers apply with their CV or an application letter.</div>
                </div>
            </div>
            <button class="btn btn-success" type="submit"><i class="bi bi-send"></i> Publish Job Advert</button>
        </form>
    </div>
</div>