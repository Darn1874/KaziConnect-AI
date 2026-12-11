
<div class="admin-vacancies-page">

    <div class="vacancies-header">
        <div>
            <span class="eyebrow">ADMIN CONTROL CENTRE</span>
            <h1>Vacancy moderation</h1>
            <p>Review job opportunities and approve suitable vacancies before publication.</p>
        </div>
    </div>

    <div class="vacancies-summary">
        <div class="vacancy-summary-card">
            <span>Total vacancies</span>
            <strong><?= count($jobs) ?></strong>
        </div>

        <div class="vacancy-summary-card">
            <span>Pending review</span>
            <strong><?= count(array_filter($jobs, fn($j) => $j['status'] === 'pending')) ?></strong>
        </div>

        <div class="vacancy-summary-card">
            <span>Published</span>
            <strong><?= count(array_filter($jobs, fn($j) => $j['status'] === 'published')) ?></strong>
        </div>

        <div class="vacancy-summary-card">
            <span>Rejected</span>
            <strong><?= count(array_filter($jobs, fn($j) => $j['status'] === 'rejected')) ?></strong>
        </div>
    </div>

    <section class="vacancies-panel">

        <div class="vacancies-panel-heading">
            <div>
                <h2>Job listings</h2>
                <p>Review and update vacancy publication status.</p>
            </div>
        </div>

        <div class="table-wrap vacancies-table-wrap">
            <table class="vacancies-table">
                <thead>
                    <tr>
                        <th>Job opportunity</th>
                        <th>Company</th>
                        <th>Current status</th>
                        <th>Update status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($jobs as $j): ?>
                    <tr>
                        <td>
                            <div class="vacancy-job-title">
                                <?= e($j['title']) ?>
                            </div>
                            <small class="vacancy-location">
                                <span>📍</span>
                                <?= e($j['location'] ?? 'Location not specified') ?>
                            </small>
                        </td>

                        <td>
                            <strong><?= e($j['company']) ?></strong>
                        </td>

                        <td>
                            <span class="vacancy-status status-<?= e(strtolower($j['status'])) ?>">
                                <?= e(ucfirst($j['status'])) ?>
                            </span>
                        </td>

                        <td>
                            <form class="vacancy-action-form"
                                  method="post"
                                  action="<?= e(url('admin/vacancies/action')) ?>">

                                <input type="hidden" name="_csrf"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden" name="id"
                                       value="<?= (int)$j['id'] ?>">

                                <select name="status" aria-label="Select vacancy status">
                                    <?php foreach(['pending','published','rejected'] as $v): ?>
                                        <option value="<?= e($v) ?>"
                                            <?= $j['status'] === $v ? 'selected' : '' ?>>
                                            <?= e(ucfirst($v)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <button type="submit" class="smallbtn">
                                    Save
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if(empty($jobs)): ?>
                    <tr>
                        <td colspan="4" class="vacancies-empty">
                            <strong>No vacancies available</strong>
                            <p>New job submissions will appear here for moderation.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>
</div>
