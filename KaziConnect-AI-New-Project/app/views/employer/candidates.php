
<div class="employer-candidates-page">

    <!-- PAGE HEADER -->
    <section class="candidates-header">
        <div>
            <span class="eyebrow">EMPLOYER WORKSPACE</span>
            <h1>Find Candidates</h1>
            <p>
                Discover talented job seekers and find the right people
                for your vacancies.
            </p>
        </div>

        <a href="<?= e(url('dashboard')) ?>" class="candidate-back-btn">
            ← Dashboard
        </a>
    </section>

    <!-- SEARCH AND FILTER -->
    <section class="candidate-search-card">

        <form method="GET" action="<?= e(url('employer/candidates')) ?>">

            <div class="candidate-search-fields">

                <div class="candidate-input-group">
                    <label for="candidate-search">Name, skills or education</label>
                    <input
                        type="text"
                        id="candidate-search"
                        name="q"
                        value="<?= e($search) ?>"
                        placeholder="e.g. IT support, networking, programming"
                    >
                </div>

                <div class="candidate-input-group">
                    <label for="candidate-location">Preferred location</label>
                    <input
                        type="text"
                        id="candidate-location"
                        name="location"
                        value="<?= e($location) ?>"
                        placeholder="e.g. Kisumu, Nairobi, Siaya"
                    >
                </div>

                <button type="submit" class="candidate-search-btn">
                    Search Candidates
                </button>

            </div>

        </form>

    </section>

    <!-- RESULTS -->
    <section class="candidate-results-section">

        <div class="candidate-results-heading">
            <div>
                <h2>Available Candidates</h2>
                <p>
                    <?= count($candidates) ?> candidate(s) found
                </p>
            </div>
        </div>

        <?php if (empty($candidates)): ?>

            <div class="candidate-empty-state">
                <div class="candidate-empty-icon">♙</div>
                <h3>No candidates found</h3>
                <p>
                    Try changing your search keywords or preferred location.
                </p>
            </div>

        <?php else: ?>

            <div class="candidate-grid">

                <?php foreach ($candidates as $candidate): ?>

                    <article class="candidate-card">

                        <div class="candidate-card-header">

                            <div class="candidate-avatar">
                                <?= e(strtoupper(substr($candidate['name'], 0, 1))) ?>
                            </div>

                            <div>
                                <h3><?= e($candidate['name']) ?></h3>
                                <span class="candidate-availability">
                                    Registered Job Seeker
                                </span>
                            </div>

                        </div>

                        <div class="candidate-information">

                            <div class="candidate-info-item">
                                <strong>Education</strong>
                                <span>
                                    <?= e($candidate['education_level'] ?: 'Not provided') ?>
                                </span>
                            </div>

                            <div class="candidate-info-item">
                                <strong>Experience</strong>
                                <span>
                                    <?= e((string)($candidate['experience_years'] ?? 0)) ?>
                                    years
                                </span>
                            </div>

                            <div class="candidate-info-item">
                                <strong>Preferred location</strong>
                                <span>
                                    <?= e($candidate['preferred_locations'] ?: 'Not specified') ?>
                                </span>
                            </div>

                        </div>

                        <div class="candidate-skills">
                            <strong>Skills</strong>

                            <p>
                                <?= e($candidate['skills'] ?: 'No skills provided') ?>
                            </p>
                        </div>

                        <div class="candidate-card-footer">

                            <?php if (!empty($candidate['resume_path'])): ?>
                                <span class="candidate-cv-status">
                                    ✓ CV uploaded
                                </span>
                            <?php else: ?>
                                <span class="candidate-no-cv">
                                    CV not uploaded
                                </span>
                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</div>
