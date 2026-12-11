
<?php
$totalVacancies = count($vacancies);
$published = 0;
$pending = 0;
$expired = 0;
$filled = 0;
$closed = 0;

foreach ($vacancies as $vacancy) {
    if ($vacancy['status'] === 'published') {
        $published++;
    } elseif ($vacancy['status'] === 'pending') {
        $pending++;
    } elseif ($vacancy['status'] === 'expired') {
        $expired++;
    } elseif ($vacancy['status'] === 'filled') {
        $filled++;
    } elseif ($vacancy['status'] === 'closed') {
        $closed++;
    }
}

$archivedVacancies = $archivedVacancies ?? [];
?>

<div class="employer-vacancies-page">

    <!-- PAGE HEADER -->
    <div class="vacancies-header">
        <div>
            <span class="eyebrow">EMPLOYER WORKSPACE</span>
            <h1>Manage Vacancies</h1>
            <p>
                Manage recruitment opportunities posted by
                <?= e($employer['company_name']) ?>.
            </p>
        </div>

        <a href="<?= e(url('employer/post')) ?>" class="vacancy-primary-btn">
            + Post New Job
        </a>
    </div>

    <!-- STATISTICS -->
    <div class="vacancy-stats">

        <div class="vacancy-stat-card">
            <span>Total Vacancies</span>
            <strong><?= (int)$totalVacancies ?></strong>
        </div>

        <div class="vacancy-stat-card">
            <span>Published</span>
            <strong><?= (int)$published ?></strong>
        </div>

        <div class="vacancy-stat-card">
            <span>Pending Review</span>
            <strong><?= (int)$pending ?></strong>
        </div>

        <div class="vacancy-stat-card">
            <span>Expired</span>
            <strong><?= (int)$expired ?></strong>
        </div>

    </div>

    <!-- ACTIVE VACANCIES -->
    <section class="vacancy-list-section">

        <div class="vacancy-list-heading">
            <div>
                <h2>Your Job Listings</h2>
                <p>Manage your recruitment opportunities.</p>
            </div>
        </div>

        <?php if (empty($vacancies)): ?>

            <div class="vacancy-empty-state">
                <div class="vacancy-empty-icon">▤</div>
                <h3>No vacancies posted yet</h3>
                <p>
                    Create your first opportunity to start attracting candidates.
                </p>

                <a href="<?= e(url('employer/post')) ?>"
                   class="vacancy-primary-btn">
                    Post Your First Job
                </a>
            </div>

        <?php else: ?>

            <div class="vacancy-table-wrapper">

                <table class="employer-vacancy-table">

                    <thead>
                        <tr>
                            <th>Vacancy</th>
                            <th>Location</th>
                            <th>Applications</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($vacancies as $vacancy): ?>

                        <tr>

                            <td>
                                <strong><?= e($vacancy['title']) ?></strong>
                                <small>
                                    <?= e($vacancy['employment_type'] ?? 'Not specified') ?>
                                </small>
                            </td>

                            <td>
                                <?= e($vacancy['location'] ?: 'Not specified') ?>
                            </td>

                            <td>
                                <strong><?= (int)$vacancy['applications_count'] ?></strong>
                            </td>

                            <td>
                                <?= !empty($vacancy['deadline'])
                                    ? e($vacancy['deadline'])
                                    : 'Not specified' ?>
                            </td>

                            <td>
                                <span class="vacancy-status <?= e($vacancy['status']) ?>">
                                    <?= e(ucfirst($vacancy['status'])) ?>
                                </span>
                            </td>

                            <td>

                                <div class="vacancy-action-buttons">

                                    <!-- CLOSE RECRUITMENT -->
                                    <?php if ($vacancy['status'] === 'published'): ?>

                                        <form method="POST"
                                              action="<?= e(url('employer/vacancies/action')) ?>"
                                              onsubmit="return confirm('Close recruitment for this vacancy?')">

                                            <input type="hidden" name="_csrf"
                                                   value="<?= e(csrf_token()) ?>">

                                            <input type="hidden" name="vacancy_id"
                                                   value="<?= (int)$vacancy['id'] ?>">

                                            <input type="hidden" name="action"
                                                   value="close">

                                            <button type="submit" class="vacancy-action-btn close">
                                                Close Recruitment
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                    <!-- MARK AS FILLED -->
                                    <?php if (in_array($vacancy['status'], ['published', 'expired', 'closed'], true)): ?>

                                        <form method="POST"
                                              action="<?= e(url('employer/vacancies/action')) ?>"
                                              onsubmit="return confirm('Mark this vacancy as filled? You can undo this action later.')">

                                            <input type="hidden" name="_csrf"
                                                   value="<?= e(csrf_token()) ?>">

                                            <input type="hidden" name="vacancy_id"
                                                   value="<?= (int)$vacancy['id'] ?>">

                                            <input type="hidden" name="action"
                                                   value="mark_filled">

                                            <button type="submit" class="vacancy-action-btn filled">
                                                Mark as Filled
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                    <!-- UNDO STATUS CHANGE -->
                                    <?php if (
                                        in_array($vacancy['status'], ['filled', 'closed'], true)
                                        && !empty($vacancy['previous_status'])
                                    ): ?>

                                        <form method="POST"
                                              action="<?= e(url('employer/vacancies/action')) ?>"
                                              onsubmit="return confirm('Undo this action and restore the previous vacancy status?')">

                                            <input type="hidden" name="_csrf"
                                                   value="<?= e(csrf_token()) ?>">

                                            <input type="hidden" name="vacancy_id"
                                                   value="<?= (int)$vacancy['id'] ?>">

                                            <input type="hidden" name="action"
                                                   value="undo">

                                            <button type="submit" class="vacancy-action-btn undo">
                                                ↶ Undo
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                    <!-- ARCHIVE -->
                                    <?php if (in_array($vacancy['status'], ['expired', 'filled', 'closed'], true)): ?>

                                        <form method="POST"
                                              action="<?= e(url('employer/vacancies/action')) ?>"
                                              onsubmit="return confirm('Review this vacancy before archiving. Archive it now? Its applications and interview history will be preserved.')">

                                            <input type="hidden" name="_csrf"
                                                   value="<?= e(csrf_token()) ?>">

                                            <input type="hidden" name="vacancy_id"
                                                   value="<?= (int)$vacancy['id'] ?>">

                                            <input type="hidden" name="action"
                                                   value="archive">

                                            <button type="submit" class="vacancy-action-btn archive">
                                                Archive
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                    <?php if (in_array($vacancy['status'], ['pending', 'rejected'], true)): ?>
                                        <span class="vacancy-no-action">
                                            Awaiting review
                                        </span>
                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

    <!-- ARCHIVED VACANCIES -->
    <section class="vacancy-list-section archived-vacancy-section">

        <div class="vacancy-list-heading">
            <div>
                <h2>Archived Vacancies</h2>
                <p>Restore previously archived recruitment opportunities.</p>
            </div>

            <span class="career-summary-count">
                <?= count($archivedVacancies) ?>
            </span>
        </div>

        <?php if (empty($archivedVacancies)): ?>

            <div class="vacancy-empty-message">
                <p>You have no archived vacancies yet.</p>
            </div>

        <?php else: ?>

            <div class="vacancy-table-wrapper">

                <table class="employer-vacancy-table">

                    <thead>
                        <tr>
                            <th>Vacancy</th>
                            <th>Location</th>
                            <th>Applications</th>
                            <th>Previous Status</th>
                            <th>Archived On</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($archivedVacancies as $vacancy): ?>

                        <tr>

                            <td>
                                <strong><?= e($vacancy['title']) ?></strong>
                                <small>
                                    <?= e($vacancy['employment_type'] ?? 'Not specified') ?>
                                </small>
                            </td>

                            <td>
                                <?= e($vacancy['location'] ?: 'Not specified') ?>
                            </td>

                            <td>
                                <?= (int)$vacancy['applications_count'] ?>
                            </td>

                            <td>
                                <span class="vacancy-status <?= e($vacancy['previous_status'] ?? '') ?>">
                                    <?= e(ucfirst($vacancy['previous_status'] ?? 'Unknown')) ?>
                                </span>
                            </td>

                            <td>
                                <?= e($vacancy['archived_at'] ?? '') ?>
                            </td>

                            <td>

                                <form method="POST"
                                      action="<?= e(url('employer/vacancies/action')) ?>"
                                      onsubmit="return confirm('Restore this vacancy to its previous status?')">

                                    <input type="hidden" name="_csrf"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden" name="vacancy_id"
                                           value="<?= (int)$vacancy['id'] ?>">

                                    <input type="hidden" name="action"
                                           value="restore">

                                    <button type="submit" class="vacancy-action-btn restore">
                                        ↶ Restore
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

    <a href="<?= e(url('dashboard')) ?>" class="vacancy-back-link">
        ← Back to Employer Dashboard
    </a>

</div>
