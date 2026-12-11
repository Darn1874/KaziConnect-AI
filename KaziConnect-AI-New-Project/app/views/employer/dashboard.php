
<?php
$companyName = $employer['company_name'] ?? 'Employer';
$verificationStatus = strtolower(
    (string)($employer['verification_status'] ?? 'unverified')
);

$statusClass = preg_replace('/[^a-z0-9_-]/', '', $verificationStatus);
?>

<main class="employer-dashboard">

    <!-- DASHBOARD HEADER -->
    <section class="emp-hero">

        <div class="emp-hero-content">
            <span class="emp-eyebrow">EMPLOYER WORKSPACE</span>

            <h1>Welcome, <?=e($companyName)?>!</h1>

            <p>
                Your recruitment workspace is ready.
                Manage vacancies, discover talented candidates
                and build your team with KaziConnect AI.
            </p>

            <div class="emp-hero-actions">
                <a href="<?=e(url('employer/post'))?>" class="emp-btn-primary">
                    <span>＋</span> Post a vacancy
                </a>

                <a href="<?=e(url('employer/vacancies'))?>" class="emp-btn-outline">
                    Manage vacancies
                </a>
            </div>
        </div>

        <div class="emp-hero-decoration">
            <div class="emp-decoration-card">
                <span class="emp-decoration-icon">♙</span>
                <strong>Recruit smarter.</strong>
                <small>Connect with the right talent.</small>
            </div>
            <span class="emp-decoration-circle circle-one"></span>
            <span class="emp-decoration-circle circle-two"></span>
        </div>

    </section>


    <!-- COMPANY VERIFICATION -->
    <section class="emp-verification">

        <div class="emp-verification-left">
            <div class="emp-verification-icon">✓</div>

            <div>
                <span class="emp-small-heading">COMPANY PROFILE</span>
                <h2>Company verification</h2>
                <p>
                    Your verification status helps job seekers
                    understand the credibility of your company.
                </p>
            </div>
        </div>

        <div class="emp-verification-right">
            <span class="emp-status-badge status-<?=e($statusClass)?>">
                <span class="emp-status-dot"></span>
                <?=e(ucfirst($verificationStatus))?>
            </span>
        </div>

    </section>


    <!-- RECRUITMENT MANAGEMENT -->
    <section class="emp-management">

        <div class="emp-section-heading">
            <div>
                <span class="emp-small-heading">YOUR WORKSPACE</span>
                <h2>Recruitment management</h2>
                <p>Everything you need to manage your hiring process.</p>
            </div>
        </div>


        <div class="emp-tools-grid">

            <!-- POST VACANCY -->
            <a href="<?=e(url('employer/post'))?>" class="emp-tool-card">

                <div class="emp-tool-top">
                    <div class="emp-tool-icon icon-blue">＋</div>
                    <span class="emp-tool-arrow">↗</span>
                </div>

                <h3>Post a vacancy</h3>

                <p>
                    Advertise new employment opportunities
                    and attract qualified applicants.
                </p>

                <span class="emp-tool-link">Create vacancy →</span>

            </a>


            <!-- MANAGE VACANCIES -->
            <a href="<?=e(url('employer/vacancies'))?>" class="emp-tool-card">

                <div class="emp-tool-top">
                    <div class="emp-tool-icon icon-purple">▤</div>
                    <span class="emp-tool-arrow">↗</span>
                </div>

                <h3>Manage vacancies</h3>

                <p>
                    Monitor your posted jobs, review their
                    status and manage existing listings.
                </p>

                <span class="emp-tool-link">View vacancies →</span>

            </a>


            <!-- CANDIDATES -->
            <a href="<?=e(url('employer/candidates'))?>" class="emp-tool-card">

                <div class="emp-tool-top">
                    <div class="emp-tool-icon icon-green">♙</div>
                    <span class="emp-tool-arrow">↗</span>
                </div>

                <h3>Find candidates</h3>

                <p>
                    Explore job seekers and identify people
                    with relevant skills and experience.
                </p>

                <span class="emp-tool-link">Explore talent →</span>

            </a>


            <!-- INTERVIEWS -->
            <a href="<?=e(url('employer/interviews'))?>" class="emp-tool-card">

                <div class="emp-tool-top">
                    <div class="emp-tool-icon icon-orange">▣</div>
                    <span class="emp-tool-arrow">↗</span>
                </div>

                <h3>Interview management</h3>

                <p>
                    Send interview invitations and manage
                    your candidate interview schedule.
                </p>

                <span class="emp-tool-link">Manage interviews →</span>

            </a>

        </div>

    </section>


    <!-- RECRUITMENT GUIDE -->
    <section class="emp-recruitment-panel">

        <div class="emp-recruitment-text">
            <span class="emp-small-heading">BUILD YOUR TEAM</span>

            <h2>Great teams start with great recruitment.</h2>

            <p>
                Create clear job advertisements, connect with
                suitable candidates and organize interviews
                from one convenient workspace.
            </p>

            <a href="<?=e(url('employer/candidates'))?>" class="emp-recruitment-link">
                Discover candidates <span>→</span>
            </a>
        </div>

        <div class="emp-recruitment-steps">

            <div class="emp-step">
                <span>01</span>
                <div>
                    <strong>Publish a vacancy</strong>
                    <small>Share your employment opportunity.</small>
                </div>
            </div>

            <div class="emp-step">
                <span>02</span>
                <div>
                    <strong>Discover candidates</strong>
                    <small>Find people who match your requirements.</small>
                </div>
            </div>

            <div class="emp-step">
                <span>03</span>
                <div>
                    <strong>Schedule interviews</strong>
                    <small>Invite and communicate with candidates.</small>
                </div>
            </div>

        </div>

    </section>


    <!-- FOOTER NOTE -->
    <div class="emp-dashboard-footer">
        <span>✦</span>
        Powered by KaziConnect AI
        <span>·</span>
        Connecting employers with talent.
    </div>

</main>
