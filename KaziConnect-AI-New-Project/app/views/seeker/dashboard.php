
<?php
$savedCount = count($savedJobs ?? []);
$applicationCount = count($applications ?? []);
?>

<main class="professional-dashboard">

    <!-- WELCOME HERO -->
    <section class="dashboard-hero">

        <div class="dashboard-hero-content">

            <span class="dashboard-eyebrow">
                YOUR CAREER. YOUR NEXT OPPORTUNITY.
            </span>

            <h1>
                Welcome back,
                <?= e(current_user()['name']) ?>!
            </h1>

            <p>
                Manage your professional profile, track applications
                and discover opportunities that match your ambitions.
            </p>

            <div class="dashboard-hero-actions">

                <a href="<?= e(url('jobs')) ?>"
                   class="dashboard-hero-primary">
                    <span>⌕</span> Explore Available Jobs
                </a>

                <a href="<?= e(url('profile')) ?>"
                   class="dashboard-hero-secondary">
                    Update My Profile
                </a>

            </div>

        </div>

        <div class="dashboard-hero-decoration">
            <div class="hero-decoration-circle">K</div>
            <div class="hero-decoration-small">AI</div>
        </div>

    </section>

    <!-- QUICK STATISTICS -->
    <section class="dashboard-stats">

        <a href="<?= e(url('jobs')) ?>"
           class="dashboard-stat-card">

            <div class="dashboard-stat-icon blue">▣</div>

            <div>
                <span>Saved Jobs</span>
                <strong><?= $savedCount ?></strong>
                <small>Bookmarked opportunities</small>
            </div>

        </a>

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-icon green">▤</div>

            <div>
                <span>Applications</span>
                <strong><?= $applicationCount ?></strong>
                <small>Submitted applications</small>
            </div>

        </div>

        <a href="<?= e(url('interviews')) ?>"
           class="dashboard-stat-card">

            <div class="dashboard-stat-icon purple">▦</div>

            <div>
                <span>My Interviews</span>
                <strong>View</strong>
                <small>Interview invitations</small>
            </div>

        </a>

    </section>

    <!-- CAREER MANAGEMENT -->
    <section class="dashboard-section">

        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-section-label">
                    CAREER MANAGEMENT
                </span>
                <h2>Your Career Centre</h2>
                <p>Everything you need to manage your job search.</p>
            </div>
        </div>

        <div class="dashboard-tools-grid">

            <!-- PROFILE -->
            <a href="<?= e(url('profile')) ?>"
               class="dashboard-tool-card">

                <div class="dashboard-tool-icon blue">👤</div>

                <div class="dashboard-tool-content">
                    <h3>Professional Profile</h3>
                    <p>
                        Manage your personal information, education,
                        skills and work experience.
                    </p>
                    <span>Manage Profile →</span>
                </div>

            </a>

            <!-- SAVED JOBS -->
            <a href="<?= e(url('jobs')) ?>"
               class="dashboard-tool-card">

                <div class="dashboard-tool-icon orange">🔖</div>

                <div class="dashboard-tool-content">
                    <h3>Saved Jobs</h3>
                    <p>
                        Keep track of opportunities you have
                        bookmarked for future applications.
                    </p>
                    <span>Explore Saved Opportunities →</span>
                </div>

            </a>

            <!-- APPLICATION TRACKER -->
            <a href="#application-tracker"
               class="dashboard-tool-card">

                <div class="dashboard-tool-icon green">📋</div>

                <div class="dashboard-tool-content">
                    <h3>Application Tracker</h3>
                    <p>
                        Follow your submitted applications and
                        check whether employers have viewed them.
                    </p>
                    <span>View Applications →</span>
                </div>

            </a>

            <!-- INTERVIEWS -->
            <a href="<?= e(url('interviews')) ?>"
               class="dashboard-tool-card">

                <div class="dashboard-tool-icon purple">📅</div>

                <div class="dashboard-tool-content">
                    <h3>My Interviews</h3>
                    <p>
                        View interview invitations and manage
                        your scheduled interviews.
                    </p>
                    <span>Manage Interviews →</span>
                </div>

            </a>

        </div>

    </section>

    <!-- JOB DISCOVERY -->
    <section class="dashboard-discovery">

        <div class="dashboard-discovery-content">

            <span class="dashboard-section-label">
                EXPLORE OPPORTUNITIES
            </span>

            <h2>Find Your Next Opportunity</h2>

            <p>
                Discover vacancies across Kenya and international
                opportunities. Search by job title, skills,
                location or employment category.
            </p>

            <a href="<?= e(url('jobs')) ?>"
               class="dashboard-discovery-button">
                Check Available Jobs →
            </a>

        </div>

        <div class="dashboard-discovery-art">
            <span>🔎</span>
        </div>

    </section>

    <!-- APPLICATION TRACKER -->
    <section class="dashboard-section"
             id="application-tracker">

        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-section-label">
                    APPLICATION MANAGEMENT
                </span>
                <h2>Recent Applications</h2>
                <p>Monitor the progress of your job applications.</p>
            </div>
        </div>

        <div class="dashboard-panel">

            <?php if (!empty($applications)): ?>

                <?php foreach ($applications as $application): ?>

                    <article class="dashboard-application">

                        <div class="dashboard-application-icon">
                            📄
                        </div>

                        <div class="dashboard-application-info">

                            <h3><?= e($application['title']) ?></h3>

                            <p><?= e($application['company']) ?></p>

                            <small>
                                Applied:
                                <?= e(date(
                                    'd M Y',
                                    strtotime($application['applied_at'])
                                )) ?>
                            </small>

                            <div class="dashboard-application-status">

                                <?php if (!empty($application['viewed_at'])): ?>

                                    <span class="application-viewed">
                                        ✓ Employer viewed
                                    </span>

                                <?php else: ?>

                                    <span class="application-waiting">
                                        Waiting for employer to view
                                    </span>

                                <?php endif; ?>

                                <span>
                                    <?= e(ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $application['application_status']
                                    ))) ?>
                                </span>

                            </div>

                        </div>

                        <a href="<?= e(url(
                            'job?id='.$application['vacancy_id']
                        )) ?>"
                           class="dashboard-details-link">
                            Details →
                        </a>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="dashboard-empty">

                    <div>📋</div>

                    <h3>No applications yet</h3>

                    <p>
                        When you apply for vacancies, your
                        application records will appear here.
                    </p>

                    <a href="<?= e(url('jobs')) ?>">
                        Find Opportunities →
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>

    <!-- SAVED JOBS -->
    <section class="dashboard-section">

        <div class="dashboard-section-heading">

            <div>
                <span class="dashboard-section-label">
                    YOUR BOOKMARKS
                </span>
                <h2>Saved Opportunities</h2>
                <p>Return to opportunities you have saved.</p>
            </div>

        </div>

        <div class="dashboard-panel">

            <?php if (!empty($savedJobs)): ?>

                <?php foreach ($savedJobs as $saved): ?>

                    <article class="dashboard-application">

                        <div class="dashboard-application-icon">
                            🔖
                        </div>

                        <div class="dashboard-application-info">

                            <h3><?= e($saved['title']) ?></h3>

                            <p><?= e($saved['company']) ?></p>

                            <small>
                                <?= e($saved['location'] ?: $saved['country']) ?>
                            </small>

                        </div>

                        <div class="dashboard-saved-actions">

                            <a href="<?= e(url('job?id='.$saved['id'])) ?>"
                               class="dashboard-details-link">
                                View Job →
                            </a>

                            <form method="POST"
                                  action="<?= e(url('jobs/unsave')) ?>"
                                  onsubmit="return confirm('Remove this saved job?')">

                                <input type="hidden"
                                       name="_csrf"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden"
                                       name="vacancy_id"
                                       value="<?= (int)$saved['id'] ?>">

                                <button type="submit"
                                        class="dashboard-remove-button">
                                    Remove
                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="dashboard-empty">

                    <div>🔖</div>

                    <h3>No saved jobs yet</h3>

                    <p>
                        Save interesting vacancies to review
                        and apply for them later.
                    </p>

                    <a href="<?= e(url('jobs')) ?>">
                        Explore Jobs →
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>

    <!-- FOOTER CTA -->
    <section class="dashboard-bottom-cta">

        <div>
            <h2>Ready for your next career opportunity?</h2>
            <p>Explore available vacancies and take your next step.</p>
        </div>

        <a href="<?= e(url('jobs')) ?>">
            Browse Opportunities →
        </a>

    </section>

</main>
