<?php
function home():void{$jobs=Database::conn()->query("SELECT v.*,c.name category FROM vacancies v LEFT JOIN categories c ON c.id=v.category_id WHERE v.status='published' ORDER BY COALESCE(v.published_at,v.created_at) DESC LIMIT 9")->fetchAll();$cats=Database::conn()->query("SELECT * FROM categories ORDER BY name")->fetchAll();render('home',['jobs'=>$jobs,'cats'=>$cats]);}
function register_page():void{$cats=Database::conn()->query("SELECT * FROM categories ORDER BY name")->fetchAll();render('auth/register',['cats'=>$cats]);}
function register_user():void{
 csrf_check();$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$pass=$_POST['password']??'';$role=$_POST['role']??'job_seeker';
 if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<10||!in_array($role,['job_seeker','employer'])){flash('Check your details. Password must be at least 10 characters.','error');redirect('register');}
 $pdo=Database::conn();try{$s=$pdo->prepare('INSERT INTO users(name,email,phone,password_hash,role) VALUES(?,?,?,?,?)');$s->execute([$name,$email,trim($_POST['phone']??''),password_hash($pass,PASSWORD_DEFAULT),$role]);$id=(int)$pdo->lastInsertId();
 if($role==='job_seeker'){$pdo->prepare('INSERT INTO job_seeker_profiles(user_id,education_level,skills,experience_years,preferred_locations,preferred_categories) VALUES(?,?,?,?,?,?)')->execute([$id,$_POST['education_level']??'none',$_POST['skills']??'',(float)($_POST['experience_years']??0),$_POST['preferred_locations']??'',$_POST['preferred_categories']??'']);}
 else $pdo->prepare('INSERT INTO employers(user_id,company_name) VALUES(?,?)')->execute([$id,trim($_POST['company_name']??$name)]);
 session_regenerate_id(true);$_SESSION['user']=['id'=>$id,'name'=>$name,'email'=>$email,'role'=>$role];redirect('dashboard');
 }catch(PDOException $e){flash('That email is already registered or details are invalid.','error');redirect('register');}
}

function login_page():void{render('auth/login');}
function login_user():void{csrf_check();$s=Database::conn()->prepare('SELECT * FROM users WHERE email=? AND is_active=1');$s->execute([strtolower(trim($_POST['email']??''))]);$u=$s->fetch();if(!$u||!password_verify($_POST['password']??'',$u['password_hash'])){flash('Incorrect email or password.','error');redirect('login');}session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];redirect('dashboard');}
function logout_user():void{session_destroy();redirect('');}

function dashboard(): void
{
    $u = require_login();
    $pdo = Database::conn();

    if ($u['role'] === 'admin') {
        $stats = $pdo->query("
            SELECT
                COUNT(*) total,
                COALESCE(SUM(status='pending'),0) pending,
                COALESCE(SUM(status='published'),0) published
            FROM vacancies
        ")->fetch();

        $users = $pdo->query("
            SELECT COUNT(*) FROM users WHERE role='job_seeker'
        ")->fetchColumn();

        $employers = $pdo->query("
            SELECT COUNT(*) FROM employers
        ")->fetchColumn();

        render('admin/dashboard', [
            'stats' => $stats,
            'users' => $users,
            'employers' => $employers
        ]);
        return;
    }

    if ($u['role'] === 'employer') {
        $s = $pdo->prepare("
            SELECT * FROM employers WHERE user_id=?
        ");
        $s->execute([$u['id']]);

        render('employer/dashboard', [
            'employer' => $s->fetch()
        ]);
        return;
    }

    // Job seeker profile
    $s = $pdo->prepare("
        SELECT * FROM job_seeker_profiles WHERE user_id=?
    ");
    $s->execute([$u['id']]);
    $profile = $s->fetch() ?: [];

    // Latest published vacancies
    $s = $pdo->prepare("
        SELECT v.*, c.name category
        FROM vacancies v
        LEFT JOIN categories c ON c.id = v.category_id
        WHERE v.status = 'published'
        ORDER BY COALESCE(v.published_at, v.created_at) DESC
        LIMIT 10
    ");
    $s->execute();
    $jobs = $s->fetchAll();

    // Jobs saved by this job seeker
    $s = $pdo->prepare("
        SELECT v.*, c.name category, sj.created_at AS saved_at
        FROM saved_jobs sj
        INNER JOIN vacancies v ON v.id = sj.vacancy_id
        LEFT JOIN categories c ON c.id = v.category_id
        WHERE sj.user_id = ?
        ORDER BY sj.created_at DESC
    ");
    $s->execute([$u['id']]);
    $savedJobs = $s->fetchAll();

    // Applications submitted by this job seeker
    $s = $pdo->prepare("
        SELECT
            a.id AS application_id,
            a.status AS application_status,
            a.applied_at,
            a.viewed_at,
            a.updated_at,
            v.id AS vacancy_id,
            v.title,
            v.company,
            v.location,
            v.country,
            v.application_url
        FROM applications a
        INNER JOIN vacancies v ON v.id = a.vacancy_id
        WHERE a.user_id = ?
        ORDER BY a.applied_at DESC
    ");
    $s->execute([$u['id']]);
    $applications = $s->fetchAll();

    render('seeker/dashboard', [
        'profile' => $profile,
        'jobs' => $jobs,
        'savedJobs' => $savedJobs,
        'applications' => $applications
    ]);
}

function profile_page(): void
{
    $u = require_role('job_seeker');

    $stmt = Database::conn()->prepare("
        SELECT *
        FROM job_seeker_profiles
        WHERE user_id = ?
        LIMIT 1
    ");

    $stmt->execute([$u['id']]);
    $profile = $stmt->fetch();

    render('seeker/profile', [
        'profile' => $profile
    ]);
}
function search_jobs():void{$q=trim($_GET['q']??'');$f=AIService::interpret($q);$pdo=Database::conn();$sql="SELECT v.*,c.name category FROM vacancies v LEFT JOIN categories c ON c.id=v.category_id WHERE v.status='published'";$args=[];foreach(array_filter(preg_split('/\s+/',trim($f['keywords']??$q))) as $term){if(strlen($term)<2)continue;$sql.=" AND (v.title LIKE ? OR v.company LIKE ? OR v.description LIKE ? OR v.requirements LIKE ?)";$like='%'.$term.'%';array_push($args,$like,$like,$like,$like);} $loc=$f['location']??($_GET['location']??'');if($loc){$sql.=" AND (v.location LIKE ? OR v.county LIKE ? OR v.country LIKE ?)";array_push($args,'%'.$loc.'%','%'.$loc.'%','%'.$loc.'%');}if(!empty($f['remote']))$sql.=" AND v.employment_type LIKE '%remote%'";$sql.=" ORDER BY v.published_at DESC LIMIT 80";$s=$pdo->prepare($sql);$s->execute($args);render('jobs/index',['jobs'=>$s->fetchAll(),'q'=>$q,'location'=>$loc]);}
function job_detail():void{$s=Database::conn()->prepare("SELECT v.*,c.name category FROM vacancies v LEFT JOIN categories c ON c.id=v.category_id WHERE v.id=? AND v.status='published'");$s->execute([(int)($_GET['id']??0)]);$job=$s->fetch();if(!$job){http_response_code(404);render('404');return;}render('jobs/detail',['job'=>$job]);}

function save_job():void{$u=require_role('job_seeker');csrf_check();Database::conn()->prepare('INSERT IGNORE INTO saved_jobs(user_id,vacancy_id) VALUES(?,?)')->execute([$u['id'],(int)$_POST['vacancy_id']]);flash('Job saved.');redirect('dashboard');}

          
function unsave_job(): void
{
    $u = require_role('job_seeker');
    csrf_check();

    $vacancyId = (int)($_POST['vacancy_id'] ?? 0);

    if ($vacancyId <= 0) {
        flash('Invalid job selected.', 'error');
        redirect('dashboard');
    }

    $stmt = Database::conn()->prepare("
        DELETE FROM saved_jobs
        WHERE user_id = ? AND vacancy_id = ?
    ");

    $stmt->execute([$u['id'], $vacancyId]);

    flash('Job removed from your saved jobs.');

    redirect('dashboard');
}


function apply_job(): void
{
    $u = require_role('job_seeker');
    csrf_check();

    $vacancyId = (int)($_POST['vacancy_id'] ?? 0);

    if ($vacancyId <= 0) {
        flash('Invalid vacancy selected.', 'error');
        redirect('jobs');
    }

    $db = Database::conn();

    // Confirm that the vacancy exists and is published.
    $check = $db->prepare("
        SELECT id
        FROM vacancies
        WHERE id = ? AND status = 'published'
        LIMIT 1
    ");
    $check->execute([$vacancyId]);

    if (!$check->fetch()) {
        flash('This vacancy is unavailable or no longer published.', 'error');
        redirect('jobs');
    }

    // Record the application without resetting existing progress.
    $stmt = $db->prepare("
        INSERT INTO applications (user_id, vacancy_id, status)
        VALUES (?, ?, 'applied')
        ON DUPLICATE KEY UPDATE
            applied_at = IF(
                status = 'saved',
                CURRENT_TIMESTAMP,
                applied_at
            ),
            status = IF(
                status = 'saved',
                'applied',
                status
            )
    ");

    $stmt->execute([$u['id'], $vacancyId]);

    flash('Your application has been recorded successfully.', 'success');

    redirect('job?id=' . $vacancyId);
}

                         
function update_profile(): void
{
    $u = require_role('job_seeker');
    csrf_check();

    $pdo = Database::conn();

    // Get existing uploaded files
    $stmt = $pdo->prepare("
        SELECT resume_path, profile_picture_path
        FROM job_seeker_profiles
        WHERE user_id = ?
        LIMIT 1
    ");
    $stmt->execute([$u['id']]);
    $existing = $stmt->fetch() ?: [];

    $resumePath = null;
    $picturePath = null;

    // Upload directory
    $baseDirectory = dirname(__DIR__) . '/storage';

    /*
     * CV UPLOAD
     */
    if (isset($_FILES['resume']) &&
        $_FILES['resume']['error'] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['resume'];

        if ($file['error'] !== UPLOAD_ERR_OK ||
            $file['size'] > 5 * 1024 * 1024) {
            flash('CV upload failed. Maximum size is 5 MB.', 'error');
            redirect('profile');
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $allowedCV = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if (!isset($allowedCV[$extension]) ||
            $mime !== $allowedCV[$extension]) {
            flash('Only valid PDF, DOC and DOCX files are allowed.', 'error');
            redirect('profile');
        }

        $directory = $baseDirectory . '/resumes';

        if (!is_dir($directory)) {
            mkdir($directory, 0750, true);
        }

        if (!is_writable($directory)) {
            flash('CV upload folder is not writable.', 'error');
            redirect('profile');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;

        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            flash('Unable to save your CV.', 'error');
            redirect('profile');
        }

        $resumePath = 'storage/resumes/' . $filename;
    }

    /*
     * PROFILE PICTURE UPLOAD
     */
    if (isset($_FILES['profile_picture']) &&
        $_FILES['profile_picture']['error'] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['profile_picture'];

        if ($file['error'] !== UPLOAD_ERR_OK ||
            $file['size'] > 2 * 1024 * 1024) {
            flash('Profile picture upload failed. Maximum size is 2 MB.', 'error');
            redirect('profile');
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $allowedImages = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp'
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if (!isset($allowedImages[$extension]) ||
            $mime !== $allowedImages[$extension]) {
            flash('Only valid JPG, PNG and WEBP images are allowed.', 'error');
            redirect('profile');
        }

        $directory = $baseDirectory . '/profile-pictures';

        if (!is_dir($directory)) {
            mkdir($directory, 0750, true);
        }

        if (!is_writable($directory)) {
            flash('Profile picture folder is not writable.', 'error');
            redirect('profile');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;

        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            flash('Unable to save your profile picture.', 'error');
            redirect('profile');
        }

        $picturePath = 'storage/profile-pictures/' . $filename;
    }

    /*
     * UPDATE APPLICANT PROFILE
     */
    $stmt = $pdo->prepare("
        UPDATE job_seeker_profiles
        SET
            education_level = ?,
            education_details = ?,
            skills = ?,
            experience_years = ?,
            experience_summary = ?,
            preferred_locations = ?,
            preferred_categories = ?,
            availability = ?,
            employment_preference = ?,
            remote_only = ?,
            digest_enabled = ?,
            resume_path = COALESCE(?, resume_path),
            profile_picture_path = COALESCE(?, profile_picture_path)
        WHERE user_id = ?
    ");

    $stmt->execute([
        $_POST['education_level'] ?? 'none',
        $_POST['education_details'] ?? '',
        $_POST['skills'] ?? '',
        (float)($_POST['experience_years'] ?? 0),
        $_POST['experience_summary'] ?? '',
        $_POST['preferred_locations'] ?? '',
        $_POST['preferred_categories'] ?? '',
        $_POST['availability'] ?? 'immediately',
        $_POST['employment_preference'] ?? 'any',
        isset($_POST['remote_only']) ? 1 : 0,
        isset($_POST['digest_enabled']) ? 1 : 0,
        $resumePath,
        $picturePath,
        $u['id']
    ]);

    // Remove previous files only after the database update succeeds
    if ($resumePath && !empty($existing['resume_path'])) {
        $oldFile = dirname(__DIR__) . '/' . $existing['resume_path'];

        if (is_file($oldFile)) {
            unlink($oldFile);
        }
    }

    if ($picturePath && !empty($existing['profile_picture_path'])) {
        $oldFile = dirname(__DIR__) . '/' . $existing['profile_picture_path'];

        if (is_file($oldFile)) {
            unlink($oldFile);
        }
    }

    flash('Your profile has been updated successfully.');
    redirect('dashboard');
}


function admin_job_seekers():void{require_role('admin');$q=trim($_GET['q']??'');$sql="SELECT u.*,p.education_level,p.skills,p.preferred_locations FROM users u LEFT JOIN job_seeker_profiles p ON p.user_id=u.id WHERE u.role='job_seeker'";$args=[];if($q){$sql.=" AND (u.name LIKE ? OR u.email LIKE ? OR p.skills LIKE ?)";$x="%$q%";$args=[$x,$x,$x];}$sql.=" ORDER BY u.created_at DESC";$s=Database::conn()->prepare($sql);$s->execute($args);render('admin/job_seekers',['people'=>$s->fetchAll(),'q'=>$q]);}
function admin_employers():void{require_role('admin');$people=Database::conn()->query("SELECT e.*,u.name,u.email,u.is_active FROM employers e JOIN users u ON u.id=e.user_id ORDER BY e.created_at DESC")->fetchAll();render('admin/employers',['people'=>$people]);}
function admin_employer_action():void{require_role('admin');csrf_check();$id=(int)$_POST['id'];$v=$_POST['status']??'unverified';if(!in_array($v,['unverified','pending','verified','rejected']))$v='unverified';Database::conn()->prepare('UPDATE employers SET verification_status=? WHERE id=?')->execute([$v,$id]);flash('Employer verification updated.');redirect('admin/employers');}
function admin_vacancies():void{require_role('admin');$jobs=Database::conn()->query("SELECT * FROM vacancies ORDER BY created_at DESC LIMIT 300")->fetchAll();render('admin/vacancies',['jobs'=>$jobs]);}
function admin_vacancy_action():void{require_role('admin');csrf_check();$id=(int)$_POST['id'];$status=$_POST['status']??'pending';if(!in_array($status,['pending','published','rejected']))$status='pending';Database::conn()->prepare('UPDATE vacancies SET status=? WHERE id=?')->execute([$status,$id]);flash('Vacancy status updated.');redirect('admin/vacancies');}
function employer_post_page():void{require_role('employer');$cats=Database::conn()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
render('employer/post',['cats'=>$cats]);}
function employer_post():void{$u=require_role('employer');csrf_check();$pdo=Database::conn();$s=$pdo->prepare('SELECT id,company_name FROM employers WHERE user_id=?');$s->execute([$u['id']]);$emp=$s->fetch();if(!$emp){flash('Employer profile not found.','error');redirect('dashboard');}$title=trim($_POST['title']??'');$desc=trim($_POST['description']??'');$link=trim($_POST['application_url']??'');if(!$title||!$desc||!filter_var($link,FILTER_VALIDATE_URL)){flash('Enter a title, description and valid application URL.','error');redirect('employer/post');}$hash=hash('sha256',strtolower($title.'|'.$emp['company_name'].'|'.$link));$s=$pdo->prepare("INSERT INTO vacancies(employer_id,category_id,title,company,location,county,country,employment_type,experience_level,education_requirement,education_required,salary_min,salary_max,accommodation_provided,meals_provided,description,requirements,application_url,source_url,deadline,status,content_hash) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'pending',?)");$s->execute([$emp['id'],($_POST['category_id']??'')?:null,$title,$emp['company_name'],$_POST['location']??'',$_POST['county']??'',$_POST['country']??'Kenya',$_POST['employment_type']??'Full-time',$_POST['experience_level']??'',$_POST['education_requirement']??'Not specified',isset($_POST['education_required'])?1:0,($_POST['salary_min']??'')?:null,($_POST['salary_max']??'')?:null,isset($_POST['accommodation_provided'])?1:0,isset($_POST['meals_provided'])?1:0,$desc,$_POST['requirements']??'',$link,$link,($_POST['deadline']??'')?:null,$hash]);flash('Vacancy submitted for administrator review.');redirect('dashboard');}
function admin_dashboard_alias():void{dashboard();}


function forgot_password_page(): void {
    render('auth/forgot_password');
}

function send_reset_link(): void {
    csrf_check();

    $email = strtolower(trim($_POST['email'] ?? ''));

    // Always display the same response to protect account privacy.
    $message = 'If an active account exists with that email, a password reset link will be sent.';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash($message);
        redirect('forgot-password');
    }

    $pdo = Database::conn();

    $stmt = $pdo->prepare(
        'SELECT id, name, email FROM users WHERE email = ? AND is_active = 1 LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Generate a secure random token.
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        // The reset link expires after 30 minutes.
        $stmt = $pdo->prepare(
            'INSERT INTO password_resets (user_id, token_hash, expires_at)
             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))
             ON DUPLICATE KEY UPDATE
                token_hash = VALUES(token_hash),
                expires_at = VALUES(expires_at),
                created_at = CURRENT_TIMESTAMP'
        );

        $stmt->execute([(int)$user['id'], $tokenHash]);

        $baseUrl = rtrim(
            (string)envv('APP_URL', 'http://localhost/kaziconnect-ai/public'),
            '/'
        );

        $resetUrl = $baseUrl . '/reset-password?token=' . urlencode($token);

        $safeName = htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8');
        $safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8');

        $html = "
            <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:25px'>
                <h2>KaziConnect AI Password Reset</h2>
                <p>Hello {$safeName},</p>
                <p>We received a request to reset your KaziConnect AI password.</p>
                <p>
                    <a href='{$safeUrl}'
                       style='display:inline-block;background:#2563eb;color:#fff;
                       padding:12px 20px;text-decoration:none;border-radius:6px'>
                       Reset My Password
                    </a>
                </p>
                <p>This link expires in 30 minutes and can only be used once.</p>
                <p>If you did not request this reset, you can ignore this email.</p>
                <p>KaziConnect AI Team</p>
            </div>
        ";

        Mailer::send(
            $user['email'],
            'Reset Your KaziConnect AI Password',
            $html
        );
    }

    flash($message);
    redirect('forgot-password');
}

function reset_password_page(): void {
    $token = $_GET['token'] ?? '';

    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        flash('This password reset link is invalid or has expired.', 'error');
        redirect('forgot-password');
    }

    $stmt = Database::conn()->prepare(
        'SELECT pr.id
         FROM password_resets pr
         JOIN users u ON u.id = pr.user_id
         WHERE pr.token_hash = ?
           AND pr.expires_at > NOW()
           AND u.is_active = 1
         LIMIT 1'
    );

    $stmt->execute([hash('sha256', $token)]);

    if (!$stmt->fetch()) {
        flash('This password reset link is invalid or has expired.', 'error');
        redirect('forgot-password');
    }

    render('auth/reset_password', ['token' => $token]);
}

function reset_password(): void {
    csrf_check();

    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['password_confirmation'] ?? '';

    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        flash('Invalid or expired password reset link.', 'error');
        redirect('forgot-password');
    }

    if (strlen($password) < 10) {
        flash('Your password must contain at least 10 characters.', 'error');
        redirect('reset-password?token=' . urlencode($token));
    }

    if ($password !== $confirmation) {
        flash('The passwords do not match.', 'error');
        redirect('reset-password?token=' . urlencode($token));
    }

    $pdo = Database::conn();

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT pr.id, pr.user_id
             FROM password_resets pr
             JOIN users u ON u.id = pr.user_id
             WHERE pr.token_hash = ?
               AND pr.expires_at > NOW()
               AND u.is_active = 1
             LIMIT 1
             FOR UPDATE'
        );

        $stmt->execute([hash('sha256', $token)]);
        $reset = $stmt->fetch();

        if (!$reset) {
            $pdo->rollBack();
            flash('This password reset link is invalid or has expired.', 'error');
            redirect('forgot-password');
        }

        $newHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            'UPDATE users SET password_hash = ? WHERE id = ?'
        );
        $stmt->execute([$newHash, (int)$reset['user_id']]);

        // Delete the token so it cannot be reused.
        $stmt = $pdo->prepare(
            'DELETE FROM password_resets WHERE id = ?'
        );
        $stmt->execute([(int)$reset['id']]);

        $pdo->commit();

        flash('Your password has been reset successfully. You can now sign in.');
        redirect('login');

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        flash('Unable to reset your password. Please request a new reset link.', 'error');
        redirect('forgot-password');
    }
}

function community_page(): void
{
    $u = require_login();
    $pdo = Database::conn();

    $stmt = $pdo->query("
        SELECT
            p.*,
            u.name AS author_name,
            (SELECT COUNT(*) FROM community_likes l
             WHERE l.post_id = p.id) AS likes_count,
            (SELECT COUNT(*) FROM community_comments c
             WHERE c.post_id = p.id AND c.status = 'published') AS comments_count
        FROM community_posts p
        INNER JOIN users u ON u.id = p.user_id
        WHERE p.status = 'published'
        ORDER BY p.created_at DESC
        LIMIT 50
    ");

    $posts = $stmt->fetchAll();

    $stmt = $pdo->prepare("
        SELECT post_id
        FROM community_likes
        WHERE user_id = ?
    ");
    $stmt->execute([$u['id']]);
    $likedPosts = array_column($stmt->fetchAll(), 'post_id');

    $stmt = $pdo->query("
        SELECT
            c.*,
            u.name AS author_name
        FROM community_comments c
        INNER JOIN users u ON u.id = c.user_id
        WHERE c.status = 'published'
        ORDER BY c.created_at ASC
    ");
    $comments = $stmt->fetchAll();

    render('community/index', [
        'posts' => $posts,
        'likedPosts' => $likedPosts,
        'comments' => $comments
    ]);
}


function community_create_post(): void
{
    $u = require_login();
    csrf_check();

    $content = trim($_POST['content'] ?? '');

    if ($content === '' || mb_strlen($content) > 5000) {
        flash('Your post must contain between 1 and 5,000 characters.', 'error');
        redirect('community');
    }

    $stmt = Database::conn()->prepare("
        INSERT INTO community_posts (user_id, content)
        VALUES (?, ?)
    ");

    $stmt->execute([$u['id'], $content]);

    flash('Your post has been published.');
    redirect('community');
}


function community_toggle_like(): void
{
    $u = require_login();
    csrf_check();

    $postId = (int)($_POST['post_id'] ?? 0);
    $pdo = Database::conn();

    $stmt = $pdo->prepare("
        SELECT id
        FROM community_posts
        WHERE id = ? AND status = 'published'
        LIMIT 1
    ");
    $stmt->execute([$postId]);

    if (!$stmt->fetch()) {
        flash('Post not found.', 'error');
        redirect('community');
    }

    $stmt = $pdo->prepare("
        SELECT id
        FROM community_likes
        WHERE post_id = ? AND user_id = ?
        LIMIT 1
    ");
    $stmt->execute([$postId, $u['id']]);
    $like = $stmt->fetch();

    if ($like) {
        $stmt = $pdo->prepare("
            DELETE FROM community_likes
            WHERE post_id = ? AND user_id = ?
        ");
        $stmt->execute([$postId, $u['id']]);
    } else {
        $stmt = $pdo->prepare("
            INSERT IGNORE INTO community_likes (post_id, user_id)
            VALUES (?, ?)
        ");
        $stmt->execute([$postId, $u['id']]);
    }

    redirect('community');
}


function community_add_comment(): void
{
    $u = require_login();
    csrf_check();

    $postId = (int)($_POST['post_id'] ?? 0);
    $content = trim($_POST['content'] ?? '');

    if ($postId <= 0 || $content === '' || mb_strlen($content) > 2000) {
        flash('Please enter a valid comment.', 'error');
        redirect('community');
    }

    $pdo = Database::conn();

    $stmt = $pdo->prepare("
        SELECT id
        FROM community_posts
        WHERE id = ? AND status = 'published'
        LIMIT 1
    ");
    $stmt->execute([$postId]);

    if (!$stmt->fetch()) {
        flash('The selected post is unavailable.', 'error');
        redirect('community');
    }

    $stmt = $pdo->prepare("
        INSERT INTO community_comments (post_id, user_id, content)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([$postId, $u['id'], $content]);

    flash('Your comment has been added.');
    redirect('community');
}


function employer_vacancies(): void
{
    $u = require_role('employer');
    $pdo = Database::conn();

    // Find the logged-in employer's company
    $stmt = $pdo->prepare("
        SELECT id, company_name
        FROM employers
        WHERE user_id = ?
        LIMIT 1
    ");

    $stmt->execute([$u['id']]);
    $employer = $stmt->fetch();

    if (!$employer) {
        flash('Employer profile not found.', 'error');
        redirect('dashboard');
    }

    // Fetch non-archived vacancies belonging to this employer
    $stmt = $pdo->prepare("
        SELECT
            v.*,
            (
                SELECT COUNT(*)
                FROM applications a
                WHERE a.vacancy_id = v.id
            ) AS applications_count
        FROM vacancies v
        WHERE v.employer_id = ?
          AND v.archived_at IS NULL
        ORDER BY v.id DESC
    ");

    $stmt->execute([$employer['id']]);
    $vacancies = $stmt->fetchAll();

    // Fetch archived vacancies separately
    $stmt = $pdo->prepare("
        SELECT
            v.*,
            (
                SELECT COUNT(*)
                FROM applications a
                WHERE a.vacancy_id = v.id
            ) AS applications_count
        FROM vacancies v
        WHERE v.employer_id = ?
          AND v.archived_at IS NOT NULL
        ORDER BY v.archived_at DESC
    ");

    $stmt->execute([$employer['id']]);
    $archivedVacancies = $stmt->fetchAll();

    render('employer/vacancies', [
        'employer' => $employer,
        'vacancies' => $vacancies,
        'archivedVacancies' => $archivedVacancies
    ]);
}


function employer_vacancy_action(): void
{
    $u = require_role('employer');
    csrf_check();

    $pdo = Database::conn();

    // Find the logged-in employer
    $stmt = $pdo->prepare("
        SELECT id
        FROM employers
        WHERE user_id = ?
        LIMIT 1
    ");
    $stmt->execute([$u['id']]);
    $employer = $stmt->fetch();

    if (!$employer) {
        flash('Employer profile not found.', 'error');
        redirect('dashboard');
    }

    $vacancyId = (int)($_POST['vacancy_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($vacancyId <= 0) {
        flash('Invalid vacancy selected.', 'error');
        redirect('employer/vacancies');
    }

    // Verify vacancy ownership
    $stmt = $pdo->prepare("
        SELECT id, status, archived_at, previous_status
        FROM vacancies
        WHERE id = ?
          AND employer_id = ?
        LIMIT 1
    ");

    $stmt->execute([$vacancyId, $employer['id']]);
    $vacancy = $stmt->fetch();

    if (!$vacancy) {
        flash('Vacancy not found or you do not have permission to manage it.', 'error');
        redirect('employer/vacancies');
    }

    try {

        // RESTORE AN ARCHIVED VACANCY
        if ($action === 'restore') {

            if ($vacancy['archived_at'] === null) {
                flash('This vacancy is not archived.', 'error');
                redirect('employer/vacancies');
            }

            $restoreStatus = $vacancy['previous_status'] ?: 'expired';

            $allowedStatuses = [
                'pending',
                'published',
                'rejected',
                'expired',
                'filled',
                'closed'
            ];

            if (!in_array($restoreStatus, $allowedStatuses, true)) {
                flash('The previous vacancy status is invalid.', 'error');
                redirect('employer/vacancies');
            }

            $stmt = $pdo->prepare("
                UPDATE vacancies
                SET status = ?,
                    archived_at = NULL,
                    previous_status = NULL
                WHERE id = ?
                  AND employer_id = ?
                  AND archived_at IS NOT NULL
            ");

            $stmt->execute([
                $restoreStatus,
                $vacancyId,
                $employer['id']
            ]);

            flash('Vacancy restored successfully.');

        // UNDO MARK AS FILLED OR CLOSE RECRUITMENT
        } elseif ($action === 'undo') {

            if (
                $vacancy['archived_at'] !== null ||
                !in_array($vacancy['status'], ['filled', 'closed'], true) ||
                empty($vacancy['previous_status'])
            ) {
                flash('This vacancy cannot be undone.', 'error');
                redirect('employer/vacancies');
            }

            $stmt = $pdo->prepare("
                UPDATE vacancies
                SET status = previous_status,
                    previous_status = NULL
                WHERE id = ?
                  AND employer_id = ?
                  AND archived_at IS NULL
            ");

            $stmt->execute([
                $vacancyId,
                $employer['id']
            ]);

            flash('Previous vacancy status restored successfully.');

        // MARK VACANCY AS FILLED
        } elseif ($action === 'mark_filled') {

            if (!in_array(
                $vacancy['status'],
                ['published', 'expired', 'closed'],
                true
            )) {
                flash('This vacancy cannot be marked as filled in its current status.', 'error');
                redirect('employer/vacancies');
            }

            $stmt = $pdo->prepare("
                UPDATE vacancies
                SET previous_status = status,
                    status = 'filled'
                WHERE id = ?
                  AND employer_id = ?
                  AND archived_at IS NULL
            ");

            $stmt->execute([
                $vacancyId,
                $employer['id']
            ]);

            flash('Vacancy marked as filled. You can still undo this action or archive it after review.');

        // CLOSE RECRUITMENT
        } elseif ($action === 'close') {

            if ($vacancy['status'] !== 'published') {
                flash('Only published vacancies can be closed.', 'error');
                redirect('employer/vacancies');
            }

            $stmt = $pdo->prepare("
                UPDATE vacancies
                SET previous_status = status,
                    status = 'closed'
                WHERE id = ?
                  AND employer_id = ?
                  AND archived_at IS NULL
            ");

            $stmt->execute([
                $vacancyId,
                $employer['id']
            ]);

            flash('Recruitment closed. You can undo this action or archive the vacancy after review.');

        // ARCHIVE VACANCY AFTER REVIEW
        } elseif ($action === 'archive') {

            if (!in_array(
                $vacancy['status'],
                ['expired', 'filled', 'closed'],
                true
            )) {
                flash('Only expired, filled or closed vacancies can be archived.', 'error');
                redirect('employer/vacancies');
            }

            $stmt = $pdo->prepare("
                UPDATE vacancies
                SET previous_status = status,
                    archived_at = NOW()
                WHERE id = ?
                  AND employer_id = ?
                  AND archived_at IS NULL
            ");

            $stmt->execute([
                $vacancyId,
                $employer['id']
            ]);

            flash('Vacancy archived successfully. You can restore it later.');

        } else {

            flash('Invalid vacancy action.', 'error');
        }

    } catch (PDOException $e) {

        error_log('Employer vacancy action error: ' . $e->getMessage());

        flash('Unable to update this vacancy. Please try again.', 'error');
    }

    redirect('employer/vacancies');
}

function employer_interviews_page(): void
{
    $u = require_role('employer');
    $pdo = Database::conn();

    // Get the employer's company
    $stmt = $pdo->prepare("
        SELECT id, company_name
        FROM employers
        WHERE user_id = ?
        LIMIT 1
    ");
    $stmt->execute([$u['id']]);
    $employer = $stmt->fetch();

    if (!$employer) {
        flash('Employer profile not found.', 'error');
        redirect('dashboard');
    }

    // Get applicants for this employer's vacancies
    $stmt = $pdo->prepare("
        SELECT
            a.id AS application_id,
            a.status AS application_status,
            a.applied_at,
            u.name AS candidate_name,
            v.title AS vacancy_title
        FROM applications a
        INNER JOIN vacancies v ON v.id = a.vacancy_id
        INNER JOIN users u ON u.id = a.user_id
        WHERE v.employer_id = ?
        ORDER BY a.applied_at DESC
    ");
    $stmt->execute([$employer['id']]);
    $applicants = $stmt->fetchAll();

    // Get interviews belonging to this employer
    $stmt = $pdo->prepare("
        SELECT
            i.*,
            u.name AS candidate_name,
            v.title AS vacancy_title
        FROM employer_interviews i
        INNER JOIN applications a ON a.id = i.application_id
        INNER JOIN vacancies v ON v.id = a.vacancy_id
        INNER JOIN users u ON u.id = a.user_id
        WHERE i.employer_id = ?
        ORDER BY i.scheduled_at DESC
    ");
    $stmt->execute([$employer['id']]);
    $interviews = $stmt->fetchAll();

    render('employer/interviews', [
        'employer' => $employer,
        'applicants' => $applicants,
        'interviews' => $interviews
    ]);
}



function employer_send_interview(): void
{
    $u = require_role('employer');
    csrf_check();

    $pdo = Database::conn();

    // Get employer profile
    $stmt = $pdo->prepare("
        SELECT id, company_name
        FROM employers
        WHERE user_id = ?
        LIMIT 1
    ");
    $stmt->execute([$u['id']]);
    $employer = $stmt->fetch();

    if (!$employer) {
        flash('Employer profile not found.', 'error');
        redirect('employer/interviews');
        return;
    }

    // Collect form data
    $applicationId = (int)($_POST['application_id'] ?? 0);
    $scheduledAt = trim($_POST['scheduled_at'] ?? '');
    $type = $_POST['interview_type'] ?? 'online';
    $meetingDetails = trim($_POST['meeting_details'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate required fields
    if (
        $applicationId <= 0 ||
        $scheduledAt === '' ||
        !in_array($type, ['online', 'physical', 'phone'], true)
    ) {
        flash('Please provide valid interview details.', 'error');
        redirect('employer/interviews');
        return;
    }

    // Validate interview date
    $date = DateTime::createFromFormat('Y-m-d\TH:i', $scheduledAt);

    if (
        !$date ||
        $date->format('Y-m-d\TH:i') !== $scheduledAt ||
        $date <= new DateTime()
    ) {
        flash('Choose a valid future interview date and time.', 'error');
        redirect('employer/interviews');
        return;
    }

    // Retrieve applicant details and verify employer ownership
    $stmt = $pdo->prepare("
        SELECT
            a.id AS application_id,
            a.user_id,
            u.name AS applicant_name,
            u.email AS applicant_email
        FROM applications a
        INNER JOIN vacancies v
            ON v.id = a.vacancy_id
        INNER JOIN users u
            ON u.id = a.user_id
        WHERE a.id = ?
          AND v.employer_id = ?
          AND u.role = 'job_seeker'
          AND u.is_active = 1
        LIMIT 1
    ");

    $stmt->execute([
        $applicationId,
        $employer['id']
    ]);

    $applicant = $stmt->fetch();

    if (!$applicant) {
        flash('The selected application is not available to your company.', 'error');
        redirect('employer/interviews');
        return;
    }

    try {

        $pdo->beginTransaction();

        // Save interview invitation
        $stmt = $pdo->prepare("
            INSERT INTO employer_interviews (
                application_id,
                employer_id,
                scheduled_at,
                interview_type,
                meeting_details,
                message
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $applicationId,
            $employer['id'],
            $date->format('Y-m-d H:i:s'),
            $type,
            $meetingDetails,
            $message
        ]);

        $interviewId = (int)$pdo->lastInsertId();

        // Create in-app notification for the job seeker
        $notificationTitle = 'New Interview Invitation';

        $notificationMessage =
            $employer['company_name'] .
            ' has invited you for an interview scheduled on ' .
            $date->format('d M Y \a\t H:i') .
            '. Interview type: ' . ucfirst($type) . '.';

        if ($message !== '') {
            $notificationMessage .= ' Employer message: ' . $message;
        }

        $stmt = $pdo->prepare("
            INSERT INTO user_notifications (
                user_id,
                title,
                message,
                notification_type,
                related_id,
                is_read,
                created_at
            )
            VALUES (?, ?, ?, ?, ?, 0, NOW())
        ");

        $stmt->execute([
            $applicant['user_id'],
            $notificationTitle,
            $notificationMessage,
            'interview',
            $interviewId
        ]);

        $pdo->commit();

        flash(
            'Interview invitation saved successfully. ' .
            'The job seeker has received an in-app notification. ' .
            'Email delivery is not yet configured.',
            'success'
        );

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        if ($e->getCode() === '23000') {
            flash(
                'An interview invitation already exists for this application.',
                'error'
            );
        } else {
            error_log('Interview invitation error: ' . $e->getMessage());

            flash(
                'Unable to save the interview invitation. Please try again.',
                'error'
            );
        }

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log('Interview notification error: ' . $e->getMessage());

        flash(
            'An unexpected error occurred while creating the invitation.',
            'error'
        );
    }

    redirect('employer/interviews');
}

function seeker_interviews_page(): void
{
    $u = require_role('job_seeker');
    $pdo = Database::conn();

    $stmt = $pdo->prepare("
        SELECT
            i.id AS interview_id,
            i.application_id,
            i.scheduled_at,
            i.interview_type,
            i.meeting_details,
            i.message,
            i.status,
            i.created_at,
            v.title AS vacancy_title,
            v.company AS company_name,
            e.company_name AS employer_name
        FROM employer_interviews i
        INNER JOIN applications a
            ON a.id = i.application_id
        INNER JOIN vacancies v
            ON v.id = a.vacancy_id
        INNER JOIN employers e
            ON e.id = i.employer_id
        WHERE a.user_id = ?
        ORDER BY i.scheduled_at DESC
    ");

    $stmt->execute([$u['id']]);
    $interviews = $stmt->fetchAll();

    render('seeker/interviews', [
        'interviews' => $interviews
    ]);
}


function seeker_respond_interview(): void
{
    $u = require_role('job_seeker');
    csrf_check();

    $pdo = Database::conn();

    $interviewId = (int)($_POST['interview_id'] ?? 0);
    $response = $_POST['response'] ?? '';

    if (
        $interviewId <= 0 ||
        !in_array($response, ['accepted', 'declined'], true)
    ) {
        flash('Invalid interview response.', 'error');
        redirect('interviews');
    }

    try {
        $pdo->beginTransaction();

        // Confirm that this interview belongs to the logged-in job seeker
        $stmt = $pdo->prepare("
            SELECT
                i.id,
                i.status,
                i.scheduled_at,
                e.user_id AS employer_user_id,
                e.company_name
            FROM employer_interviews i
            INNER JOIN applications a
                ON a.id = i.application_id
            INNER JOIN employers e
                ON e.id = i.employer_id
            WHERE i.id = ?
              AND a.user_id = ?
            LIMIT 1
            FOR UPDATE
        ");

        $stmt->execute([$interviewId, $u['id']]);
        $interview = $stmt->fetch();

        if (!$interview) {
            $pdo->rollBack();
            flash('Interview invitation not found.', 'error');
            redirect('interviews');
        }

        if ($interview['status'] !== 'pending') {
            $pdo->rollBack();
            flash('You have already responded to this invitation.', 'error');
            redirect('interviews');
        }

        // Update invitation status
        $stmt = $pdo->prepare("
            UPDATE employer_interviews
            SET status = ?
            WHERE id = ?
        ");

        $stmt->execute([$response, $interviewId]);

        // Notify employer about the candidate's response
        $title = $response === 'accepted'
            ? 'Interview Invitation Accepted'
            : 'Interview Invitation Declined';

        $notificationMessage =
            $u['name'] . ' has ' . $response .
            ' the interview invitation from ' .
            $interview['company_name'] . '.';

        $stmt = $pdo->prepare("
            INSERT INTO user_notifications (
                user_id,
                title,
                message,
                notification_type,
                related_id,
                is_read,
                created_at
            )
            VALUES (?, ?, ?, ?, ?, 0, NOW())
        ");

        $stmt->execute([
            $interview['employer_user_id'],
            $title,
            $notificationMessage,
            'interview_response',
            $interviewId
        ]);

        $pdo->commit();

        flash(
            $response === 'accepted'
                ? 'You have successfully accepted the interview invitation.'
                : 'You have declined the interview invitation.'
        );

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log('Interview response error: ' . $e->getMessage());

        flash('Unable to process your response. Please try again.', 'error');
    }

    redirect('interviews');
}
