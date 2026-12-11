
<?php
$flash = $_SESSION['_flash'] ?? null;
unset($_SESSION['_flash']);

$user = current_user();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e(envv('APP_NAME', 'KaziConnect AI')) ?></title>

    <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>

<body>

<header class="top">

    <a class="brand" href="<?= e(url()) ?>">
        KaziConnect<span> AI</span>
    </a>

    <nav>

        <!-- FIND JOBS: HIDDEN FROM EMPLOYERS -->
        <?php if (!$user || $user['role'] !== 'employer'): ?>
            <a href="<?= e(url('jobs')) ?>">Find jobs</a>
        <?php endif; ?>

        <?php if ($user): ?>

            <!-- DASHBOARD -->
            <a href="<?= e(url('dashboard')) ?>">Dashboard</a>

            <!-- COMMUNITY -->
            <a href="<?= e(url('community')) ?>">Community</a>

            <!-- ADMIN NAVIGATION -->
            <?php if ($user['role'] === 'admin'): ?>

                <a href="<?= e(url('admin/job-seekers')) ?>">Job seekers</a>

                <a href="<?= e(url('admin/employers')) ?>">Employers</a>

                <a href="<?= e(url('admin/vacancies')) ?>">Vacancies</a>

                <a href="<?= e(url('logout')) ?>">Logout</a>

            <!-- EMPLOYER NAVIGATION -->
            <?php elseif ($user['role'] === 'employer'): ?>

                <div class="profile-dropdown">

                    <button
                        type="button"
                        class="profile-menu-button"
                        aria-haspopup="true"
                        aria-expanded="false"
                        onclick="
                            this.parentElement.classList.toggle('active');
                            this.setAttribute(
                                'aria-expanded',
                                this.parentElement.classList.contains('active')
                            );
                        "
                    >

                        <span class="profile-avatar">
                            <?= e(strtoupper(substr($user['name'], 0, 1))) ?>
                        </span>

                        <span class="profile-menu-name">
                            <?= e($user['name']) ?>
                        </span>

                        <span class="profile-arrow">⌄</span>

                    </button>

                    <div class="profile-dropdown-content">

                        <div class="profile-dropdown-header">

                            <strong><?= e($user['name']) ?></strong>

                            <small>Employer Account</small>

                        </div>

                        <a href="<?= e(url('employer/post')) ?>">
                            <span>➕</span> Post a Job
                        </a>

                        <a href="<?= e(url('employer/vacancies')) ?>">
                            <span>💼</span> My Vacancies
                        </a>

                        <a href="<?= e(url('employer/candidates')) ?>">
                            <span>👥</span> Find Candidates
                        </a>

                        <a href="<?= e(url('employer/interviews')) ?>">
                            <span>📅</span> Interview Management
                        </a>

                        <a href="<?= e(url('logout')) ?>" class="profile-logout">
                            <span>↪</span> Logout
                        </a>

                    </div>

                </div>

            <!-- JOB SEEKER NAVIGATION -->
            <?php else: ?>

                <div class="profile-dropdown">

                    <button
                        type="button"
                        class="profile-menu-button"
                        aria-haspopup="true"
                        aria-expanded="false"
                        onclick="
                            this.parentElement.classList.toggle('active');
                            this.setAttribute(
                                'aria-expanded',
                                this.parentElement.classList.contains('active')
                            );
                        "
                    >

                        <span class="profile-avatar">
                            <?= e(strtoupper(substr($user['name'], 0, 1))) ?>
                        </span>

                        <span class="profile-menu-name">
                            <?= e($user['name']) ?>
                        </span>

                        <span class="profile-arrow">⌄</span>

                    </button>

                    <div class="profile-dropdown-content">

                        <div class="profile-dropdown-header">

                            <strong><?= e($user['name']) ?></strong>

                            <small><?= e($user['email']) ?></small>

                        </div>

                        <a href="<?= e(url('profile')) ?>">
                            <span>👤</span> My Profile
                        </a>

                        <a href="<?= e(url('profile')) ?>">
                            <span>✏️</span> Update Profile
                        </a>

                        <a href="<?= e(url('interviews')) ?>">
                            <span>📅</span> My Interviews
                        </a>

                        <a href="<?= e(url('logout')) ?>" class="profile-logout">
                            <span>↪</span> Logout
                        </a>

                    </div>

                </div>

            <?php endif; ?>

        <?php else: ?>

            <!-- GUEST NAVIGATION -->
            <a href="<?= e(url('login')) ?>">Login</a>

            <a class="navbtn" href="<?= e(url('register')) ?>">
                Join free
            </a>

        <?php endif; ?>

    </nav>

</header>

<main class="container">

    <?php if ($flash): ?>
        <div class="alert">
            <?= e($flash['msg']) ?>
        </div>
    <?php endif; ?>

    <?php require BASE_PATH . '/app/views/' . $view . '.php'; ?>

</main>

<footer>
    KaziConnect AI · Every Skill Deserves an Opportunity.
</footer>

</body>
</html>
