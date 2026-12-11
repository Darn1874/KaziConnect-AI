
<?php
$categoryIcons = [
    'briefcase', 'hard-hat', 'truck', 'sprout',
    'house', 'laptop', 'store', 'graduation-cap',
    'utensils', 'wrench', 'shield-check', 'users'
];

$categoryDescriptions = [
    'Find opportunities that match your skills and interests.',
    'Discover opportunities across different industries.'
];
?>

<!-- ================= HERO SECTION ================= -->

<section class="kazi-hero">
    <div class="kazi-hero-image"></div>
    <div class="kazi-hero-overlay"></div>

    <div class="kazi-container kazi-hero-inner">
        <div class="kazi-hero-copy">

            <span class="kazi-pill">
                🇰🇪 Kenya & Global Opportunities
            </span>

            <h1>
                Find the Right Job.
                <span>Build Your Future.</span>
            </h1>

            <p>
                Your skills deserve an opportunity. Discover jobs in
                domestic work, agriculture, construction, transport,
                technology, business and many other industries.
            </p>

            <form class="kazi-hero-search"
                  action="<?=e(url('jobs'))?>"
                  method="get">

                <span class="kazi-search-icon">⌕</span>

                <input
                    type="search"
                    name="q"
                    placeholder="Job title, skill or keyword..."
                    aria-label="Search for jobs"
                >

                <button type="submit">
                    Search Jobs <span>→</span>
                </button>
            </form>

            <div class="kazi-hero-links">
                <a href="<?=e(url('jobs'))?>" class="kazi-btn kazi-btn-primary">
                    Explore Jobs
                </a>

                <a href="<?=e(url('register'))?>" class="kazi-btn kazi-btn-light">
                    Create Free Account
                </a>
            </div>

            <div class="kazi-trust-points">
                <span>✓ Opportunities for everyone</span>
                <span>✓ No degree required for many jobs</span>
                <span>✓ Kenya and international opportunities</span>
            </div>
        </div>
    </div>

    <div class="kazi-hero-label">
        <span class="kazi-label-dot"></span>
        Connecting people to opportunities
    </div>
</section>


<!-- ================= QUICK VALUE SECTION ================= -->

<section class="kazi-value-strip">
    <div class="kazi-container kazi-value-grid">

        <div class="kazi-value-item">
            <div class="kazi-value-icon">✦</div>
            <div>
                <h3>AI-powered discovery</h3>
                <p>Discover opportunities that suit your skills.</p>
            </div>
        </div>

        <div class="kazi-value-item">
            <div class="kazi-value-icon">✓</div>
            <div>
                <h3>Trusted opportunities</h3>
                <p>Review vacancies before applying.</p>
            </div>
        </div>

        <div class="kazi-value-item">
            <div class="kazi-value-icon">◎</div>
            <div>
                <h3>For every worker</h3>
                <p>From entry-level to experienced professionals.</p>
            </div>
        </div>

        <div class="kazi-value-item">
            <div class="kazi-value-icon">🌍</div>
            <div>
                <h3>Local and global</h3>
                <p>Explore opportunities in Kenya and abroad.</p>
            </div>
        </div>

    </div>
</section>


<!-- ================= CATEGORIES ================= -->

<section class="kazi-section kazi-categories">
    <div class="kazi-container">

        <div class="kazi-section-heading">
            <div>
                <span class="kazi-eyebrow">EXPLORE YOUR OPTIONS</span>
                <h2>Opportunities for every skill</h2>
                <p>
                    Whether you have professional qualifications or practical
                    experience, there is a place for you.
                </p>
            </div>

            <a href="<?=e(url('jobs'))?>" class="kazi-text-link">
                Browse all jobs →
            </a>
        </div>

        <div class="kazi-category-grid">

            <?php foreach($cats as $index => $c): ?>

                <a class="kazi-category-card"
                   href="<?=e(url('jobs?q='.urlencode($c['name'])))?>">

                    <div class="kazi-category-icon">
                        <?php
                        $icons = [
                            '💼', '🏗️', '🚚', '🌱',
                            '🏠', '💻', '🏪', '🎓',
                            '🍽️', '🔧', '🛡️', '👥'
                        ];
                        echo $icons[$index % count($icons)];
                        ?>
                    </div>

                    <div class="kazi-category-info">
                        <h3><?=e($c['name'])?></h3>
                        <span>Explore opportunities →</span>
                    </div>

                </a>

            <?php endforeach; ?>

            <?php if(!$cats): ?>
                <p class="kazi-muted">
                    Job categories will appear here.
                </p>
            <?php endif; ?>

        </div>
    </div>
</section>


<!-- ================= LATEST JOBS ================= -->

<section class="kazi-section kazi-jobs-section">
    <div class="kazi-container">

        <div class="kazi-section-heading">
            <div>
                <span class="kazi-eyebrow">DISCOVER OPPORTUNITIES</span>
                <h2>Latest job opportunities</h2>
                <p>
                    Explore available opportunities from employers
                    and organisations.
                </p>
            </div>

            <a href="<?=e(url('jobs'))?>" class="kazi-text-link">
                View all vacancies →
            </a>
        </div>

        <div class="kazi-job-grid">

            <?php foreach($jobs as $j): ?>

                <article class="kazi-job-card">

                    <div class="kazi-job-top">
                        <span class="kazi-job-tag">
                            <?=e($j['category'] ?? 'Opportunity')?>
                        </span>

                        <span class="kazi-job-symbol">↗</span>
                    </div>

                    <h3><?=e($j['title'])?></h3>

                    <p class="kazi-job-company">
                        🏢 <?=e($j['company'])?>
                    </p>

                    <div class="kazi-job-location">
                        📍 <?=e($j['location'] ?: $j['county'] ?: $j['country'])?>
                    </div>

                    <p class="kazi-job-description">
                        <?=e(excerpt($j['description']))?>
                    </p>

                    <div class="kazi-job-footer">
                        <span>Explore this opportunity</span>

                        <a href="<?=e(url('job?id='.$j['id']))?>">
                            View Details →
                        </a>
                    </div>

                </article>

            <?php endforeach; ?>

            <?php if(!$jobs): ?>
                <div class="kazi-empty-jobs">
                    <div>🔎</div>
                    <h3>New opportunities are coming</h3>
                    <p>
                        Approved vacancies will appear here.
                        Check back soon to discover new opportunities.
                    </p>
                    <a href="<?=e(url('jobs'))?>" class="kazi-btn kazi-btn-primary">
                        Explore Jobs
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>


<!-- ================= HOW IT WORKS ================= -->

<section class="kazi-section kazi-how">
    <div class="kazi-container">

        <div class="kazi-centered-heading">
            <span class="kazi-eyebrow">SIMPLE AND ACCESSIBLE</span>
            <h2>Your next opportunity starts here</h2>
            <p>
                A straightforward way to connect job seekers and employers.
            </p>
        </div>

        <div class="kazi-steps-grid">

            <div class="kazi-step-card">
                <div class="kazi-step-number">01</div>
                <div class="kazi-step-icon">👤</div>
                <h3>Create your account</h3>
                <p>
                    Register as a job seeker and build your profile
                    with your skills and experience.
                </p>
            </div>

            <div class="kazi-step-card">
                <div class="kazi-step-number">02</div>
                <div class="kazi-step-icon">🔍</div>
                <h3>Discover opportunities</h3>
                <p>
                    Search vacancies by job title, skills, category
                    and location.
                </p>
            </div>

            <div class="kazi-step-card">
                <div class="kazi-step-number">03</div>
                <div class="kazi-step-icon">🚀</div>
                <h3>Apply and progress</h3>
                <p>
                    Explore suitable opportunities and follow
                    the employer's application instructions.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- ================= JOB SEEKERS / EMPLOYERS ================= -->

<section class="kazi-section kazi-audience">
    <div class="kazi-container kazi-audience-grid">

        <div class="kazi-audience-card kazi-seeker-card">
            <div class="kazi-audience-icon">👩🏽‍💻</div>

            <span class="kazi-eyebrow">FOR JOB SEEKERS</span>

            <h2>Your next opportunity could be one search away.</h2>

            <p>
                Create your profile, showcase your skills,
                discover vacancies and connect with employers.
            </p>

            <a href="<?=e(url('register'))?>" class="kazi-btn kazi-btn-primary">
                Find Work Today →
            </a>
        </div>

        <div class="kazi-audience-card kazi-employer-card">
            <div class="kazi-audience-icon">🏢</div>

            <span class="kazi-eyebrow">FOR EMPLOYERS</span>

            <h2>Find the people who can move your business forward.</h2>

            <p>
                Connect with skilled workers, professionals
                and potential employees across different industries.
            </p>

            <a href="<?=e(url('register'))?>" class="kazi-btn kazi-btn-dark">
                Join as an Employer →
            </a>
        </div>

    </div>
</section>


<!-- ================= FINAL CTA ================= -->

<section class="kazi-final-cta">
    <div class="kazi-container kazi-final-inner">

        <div>
            <span class="kazi-eyebrow">YOUR FUTURE STARTS NOW</span>
            <h2>Every skill deserves an opportunity.</h2>
            <p>
                Join KaziConnect AI and take the next step
                in your employment journey.
            </p>
        </div>

        <a href="<?=e(url('register'))?>" class="kazi-btn kazi-btn-white">
            Get Started Today →
        </a>

    </div>
</section>


<!-- ================= FOOTER ================= -->

<footer class="kazi-footer">

    <div class="kazi-container">

        <div class="kazi-footer-main">

            <div class="kazi-footer-brand">
                <a href="<?=e(url(''))?>" class="kazi-logo">
                    <span class="kazi-logo-icon">K</span>
                    <span>KaziConnect <b>AI</b></span>
                </a>

                <p>
                    Connecting people to opportunities.
                    A smarter employment marketplace for Kenya
                    and the world.
                </p>

                <div class="kazi-footer-social">
                    <a href="#" aria-label="Facebook">f</a>
                    <a href="#" aria-label="LinkedIn">in</a>
                    <a href="#" aria-label="Instagram">◎</a>
                    <a href="#" aria-label="X">𝕏</a>
                </div>
            </div>

            <div class="kazi-footer-column">
                <h3>Explore</h3>
                <a href="<?=e(url('jobs'))?>">Find Jobs</a>
                <a href="<?=e(url('jobs'))?>">Browse Categories</a>
                <a href="<?=e(url('jobs'))?>">Latest Opportunities</a>
            </div>

            <div class="kazi-footer-column">
                <h3>For Employers</h3>
                <a href="<?=e(url('register'))?>">Create Employer Account</a>
                <a href="<?=e(url('login'))?>">Employer Login</a>
                <a href="<?=e(url('register'))?>">Post an Opportunity</a>
            </div>

            <div class="kazi-footer-column">
                <h3>For Job Seekers</h3>
                <a href="<?=e(url('register'))?>">Create Account</a>
                <a href="<?=e(url('login'))?>">Sign In</a>
                <a href="<?=e(url('jobs'))?>">Search Opportunities</a>
            </div>

        </div>

        <div class="kazi-footer-bottom">
            <p>
                © <?=date('Y')?> KaziConnect AI. All rights reserved.
            </p>

            <p>
                Every Skill Deserves an Opportunity.
            </p>
        </div>

    </div>


<!-- KAZICONNECT AI FLOATING CHAT -->

<div id="kazi-chat-widget">

    <button id="kazi-chat-toggle" type="button"
            aria-label="Open KaziConnect AI chat"
            aria-expanded="false">
        <span class="kazi-chat-icon">✦</span>
        <span class="kazi-chat-notification"></span>
    </button>

    <section id="kazi-chat-window"
             data-endpoint="<?=e(url('ai-chat.php'))?>"
             aria-label="KaziConnect AI assistant"
             aria-hidden="true">

        <div class="kazi-chat-header">
            <div class="kazi-chat-profile">
                <div class="kazi-chat-avatar">K</div>
                <div>
                    <strong>KaziConnect AI</strong>
                    <span><i></i> Your employment assistant</span>
                </div>
            </div>
            <button id="kazi-chat-close" type="button">×</button>
        </div>

        <div id="kazi-chat-messages" aria-live="polite">
            <div class="kazi-message assistant">
                <div class="kazi-message-avatar">K</div>
                <div class="kazi-message-content">
                    Hello! 👋 Welcome to KaziConnect AI.

                    I can help you find jobs, prepare your CV,
                    write cover letters and understand job requirements.

                    How can I help you today?
                </div>
            </div>
        </div>

        <div class="kazi-chat-suggestions">
            <button type="button" data-question="How can I find jobs in Kenya?">
                Find jobs in Kenya
            </button>
            <button type="button" data-question="Help me prepare a professional CV.">
                Prepare my CV
            </button>
            <button type="button" data-question="How do I register as an employer?">
                Employer registration
            </button>
        </div>

        <form id="kazi-chat-form">
            <input type="text" id="kazi-chat-input"
                   placeholder="Ask me anything..."
                   maxlength="2000" required>
            <button type="submit" id="kazi-chat-send">➤</button>
        </form>

        <div class="kazi-chat-footer">
            Powered by KaziConnect AI
        </div>

    </section>
</div>

<script src="<?=e(url('assets/ai-chat.js'))?>"></script>
</footer>
