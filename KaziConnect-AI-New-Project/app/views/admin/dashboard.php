
<?php
$totalVacancies = (int)($stats['total'] ?? 0);
$pendingVacancies = (int)($stats['pending'] ?? 0);
$publishedVacancies = (int)($stats['published'] ?? 0);
$totalUsers = (int)($users ?? 0);
$totalEmployers = (int)($employers ?? 0);
?>

<main class="ka-admin">

    <!-- WELCOME HEADER -->
    <section class="ka-admin-hero">

        <div class="ka-admin-hero-content">
            <span class="ka-admin-eyebrow">
                <span class="ka-admin-live-dot"></span>
                ADMINISTRATION / OVERVIEW
            </span>

            <h1>Platform control centre</h1>

            <p>
                Welcome to KaziConnect AI administration.
                Monitor platform activity, manage accounts and
                maintain quality employment opportunities.
            </p>

            <div class="ka-admin-hero-actions">
                <a href="<?=e(url('admin/vacancies'))?>" class="ka-admin-primary-btn">
                    Review vacancies <span>→</span>
                </a>

                <a href="<?=e(url('admin/job-seekers'))?>" class="ka-admin-outline-btn">
                    Manage users
                </a>
            </div>
        </div>

        <div class="ka-admin-hero-art">
            <div class="ka-admin-art-circle"></div>
            <div class="ka-admin-art-card">
                <span class="ka-admin-art-icon">✦</span>
                <strong>Platform management</strong>
                <small>One workspace. Complete oversight.</small>
                <div class="ka-admin-art-line"></div>
                <div class="ka-admin-art-line short"></div>
            </div>
        </div>

    </section>


    <!-- PAGE HEADING -->
    <section class="ka-admin-section-heading">
        <div>
            <span class="ka-admin-section-label">PLATFORM PERFORMANCE</span>
            <h2>Overview at a glance</h2>
            <p>Key figures from your employment marketplace.</p>
        </div>

        <a href="<?=e(url('admin/vacancies'))?>" class="ka-admin-view-link">
            View all vacancies →
        </a>
    </section>


    <!-- STATISTICS -->
    <section class="ka-admin-stats">

        <article class="ka-admin-stat">
            <div class="ka-admin-stat-top">
                <div class="ka-admin-stat-icon stat-blue">▣</div>
                <span class="ka-admin-stat-caption">ALL LISTINGS</span>
            </div>
            <h3><?=number_format($totalVacancies)?></h3>
            <p>Total vacancies</p>
            <div class="ka-admin-stat-bottom">
                <span>Platform inventory</span>
            </div>
        </article>

        <article class="ka-admin-stat">
            <div class="ka-admin-stat-top">
                <div class="ka-admin-stat-icon stat-orange">◷</div>
                <span class="ka-admin-stat-caption">ACTION REQUIRED</span>
            </div>
            <h3><?=number_format($pendingVacancies)?></h3>
            <p>Pending review</p>
            <div class="ka-admin-stat-bottom">
                <a href="<?=e(url('admin/vacancies'))?>">Review submissions →</a>
            </div>
        </article>

        <article class="ka-admin-stat">
            <div class="ka-admin-stat-top">
                <div class="ka-admin-stat-icon stat-green">✓</div>
                <span class="ka-admin-stat-caption">PUBLISHED</span>
            </div>
            <h3><?=number_format($publishedVacancies)?></h3>
            <p>Live opportunities</p>
            <div class="ka-admin-stat-bottom">
                <span>Visible to job seekers</span>
            </div>
        </article>

        <article class="ka-admin-stat">
            <div class="ka-admin-stat-top">
                <div class="ka-admin-stat-icon stat-purple">♙</div>
                <span class="ka-admin-stat-caption">JOB SEEKERS</span>
            </div>
            <h3><?=number_format($totalUsers)?></h3>
            <p>Registered job seekers</p>
            <div class="ka-admin-stat-bottom">
                <a href="<?=e(url('admin/job-seekers'))?>">Manage job seekers →</a>
            </div>
        </article>

        <article class="ka-admin-stat">
            <div class="ka-admin-stat-top">
                <div class="ka-admin-stat-icon stat-teal">▦</div>
                <span class="ka-admin-stat-caption">EMPLOYERS</span>
            </div>
            <h3><?=number_format($totalEmployers)?></h3>
            <p>Registered employers</p>
            <div class="ka-admin-stat-bottom">
                <a href="<?=e(url('admin/employers'))?>">Manage employers →</a>
            </div>
        </article>

    </section>


    <!-- PENDING REVIEW ALERT -->
    <?php if($pendingVacancies > 0): ?>
        <section class="ka-admin-pending-notice">
            <div class="ka-admin-pending-icon">!</div>
            <div class="ka-admin-pending-copy">
                <strong>
                    <?=number_format($pendingVacancies)?>
                    vacancy<?= $pendingVacancies === 1 ? '' : 'ies' ?>
                    awaiting review
                </strong>
                <p>
                    Review submitted opportunities to keep the
                    platform's job listings up to date.
                </p>
            </div>
            <a href="<?=e(url('admin/vacancies'))?>">
                Review now →
            </a>
        </section>
    <?php endif; ?>


    <!-- MANAGEMENT CENTRE -->
    <section class="ka-admin-management">

        <div class="ka-admin-section-heading">
            <div>
                <span class="ka-admin-section-label">ADMINISTRATION TOOLS</span>
                <h2>Management centre</h2>
                <p>Manage the main areas of your platform.</p>
            </div>
        </div>


        <div class="ka-admin-tools-grid">

            <a href="<?=e(url('admin/job-seekers'))?>" class="ka-admin-tool-card">
                <div class="ka-admin-tool-top">
                    <div class="ka-admin-tool-icon tool-blue">♙</div>
                    <span>↗</span>
                </div>
                <h3>Job seekers</h3>
                <p>
                    View and manage registered job seeker
                    accounts and their profiles.
                </p>
                <div class="ka-admin-tool-footer">
                    <span>Registered accounts</span>
                    <strong>Manage users →</strong>
                </div>
            </a>


            <a href="<?=e(url('admin/employers'))?>" class="ka-admin-tool-card">
                <div class="ka-admin-tool-top">
                    <div class="ka-admin-tool-icon tool-purple">▦</div>
                    <span>↗</span>
                </div>
                <h3>Employers</h3>
                <p>
                    Manage employer accounts, company information
                    and verification activities.
                </p>
                <div class="ka-admin-tool-footer">
                    <span>Business accounts</span>
                    <strong>Manage employers →</strong>
                </div>
            </a>


            <a href="<?=e(url('admin/vacancies'))?>" class="ka-admin-tool-card">
                <div class="ka-admin-tool-top">
                    <div class="ka-admin-tool-icon tool-orange">▣</div>
                    <span>↗</span>
                </div>
                <h3>Vacancy management</h3>
                <p>
                    Review job submissions, publish suitable
                    opportunities and manage listings.
                </p>
                <div class="ka-admin-tool-footer">
                    <span>Job advertisements</span>
                    <strong>Manage vacancies →</strong>
                </div>
            </a>

        </div>

    </section>


    <!-- ADMIN RESPONSIBILITY -->
    <section class="ka-admin-guidance">

        <div class="ka-admin-guidance-icon">✓</div>

        <div>
            <span class="ka-admin-section-label">PLATFORM GOVERNANCE</span>
            <h3>Maintain a trusted employment marketplace</h3>
            <p>
                Regularly review vacancy submissions, monitor employer
                accounts and help ensure that opportunities published
                on KaziConnect AI are clear and trustworthy.
            </p>
        </div>

    </section>


    <footer class="ka-admin-footer">
        <span>KaziConnect AI Administration</span>
        <span>Platform management workspace</span>
    </footer>

</main>
