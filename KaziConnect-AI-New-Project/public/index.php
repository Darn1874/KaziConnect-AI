
<?php

require dirname(__DIR__) . '/app/bootstrap.php';
require BASE_PATH . '/app/Controllers.php';

$routes = [

    'GET' => [

        // General pages
        '/' => 'home',
        '/register' => 'register_page',
        '/login' => 'login_page',
        '/logout' => 'logout_user',
        '/dashboard' => 'dashboard',
        '/profile' => 'profile_page',

        // Job seeker pages
        '/jobs' => 'search_jobs',
        '/job' => 'job_detail',
        '/interviews' => 'seeker_interviews_page',

        // Community pages
        '/community' => 'community_page',

        // Password recovery pages
        '/forgot-password' => 'forgot_password_page',
        '/reset-password' => 'reset_password_page',

        // Admin pages
        '/admin/job-seekers' => 'admin_job_seekers',
        '/admin/employers' => 'admin_employers',
        '/admin/vacancies' => 'admin_vacancies',

        // Employer pages
        '/employer/post' => 'employer_post_page',
        '/employer/vacancies' => 'employer_vacancies',
        '/employer/candidates' => 'employer_candidates',
        '/employer/interviews' => 'employer_interviews_page'
    ],

    'POST' => [

        // Authentication
        '/register' => 'register_user',
        '/login' => 'login_user',

        // Job seeker actions
        '/profile/update' => 'update_profile',
        '/jobs/save' => 'save_job',
        '/jobs/unsave' => 'unsave_job',
        '/jobs/apply' => 'apply_job',
        '/interviews/respond' => 'seeker_respond_interview',

        // Community actions
        '/community/post' => 'community_create_post',
        '/community/like' => 'community_toggle_like',
        '/community/comment' => 'community_add_comment',

        // Password recovery actions
        '/forgot-password' => 'send_reset_link',
        '/reset-password' => 'reset_password',

        // Admin actions
        '/admin/employers/action' => 'admin_employer_action',
        '/admin/vacancies/action' => 'admin_vacancy_action',

        // Employer actions
        '/employer/post' => 'employer_post',
        '/employer/interviews/send' => 'employer_send_interview',
        '/employer/vacancies/action' => 'employer_vacancy_action'
    ]

];

// Get requested URL path
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

// Get application base URL
$base = parse_url(
    envv('APP_URL', 'http://localhost/KaziConnect-AI-New-Project/public'),
    PHP_URL_PATH
) ?: '';

// Remove application base path
if ($base && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base)) ?: '/';
}

// Normalize URL
$path = rtrim($path, '/') ?: '/';

// Find requested controller
$fn = $routes[$_SERVER['REQUEST_METHOD']][$path] ?? null;

// Execute controller
if ($fn && function_exists($fn)) {
    $fn();
    exit;
}

// Page not found
http_response_code(404);
render('404');
