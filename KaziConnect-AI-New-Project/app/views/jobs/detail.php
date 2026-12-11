
<a href="<?=e(url('jobs'))?>" class="back-link">← Back to jobs</a>

<div class="detail">

    <span class="tag">
        <?=e($job['category'] ?? 'Opportunity')?>
    </span>

    <h1><?=e($job['title'])?></h1>

    <h3><?=e($job['company'])?></h3>

    <p>
        <?=e($job['location'] ?: $job['county'] ?: $job['country'])?>
        · <?=e($job['employment_type'])?>
    </p>

    <div class="panel">

        <h2>Job description</h2>
        <p><?=nl2br(e($job['description']))?></p>

        <h3>Requirements</h3>
        <p><?=nl2br(e($job['requirements'] ?? ''))?></p>

        <p>
            Education: <?=e($job['education_requirement'])?>
            <?=!$job['education_required'] ? '(not mandatory)' : ''?>
        </p>

        <p>
            Accommodation:
            <?=$job['accommodation_provided'] ? 'Provided' : 'Not specified'?>
            · Meals:
            <?=$job['meals_provided'] ? 'Provided' : 'Not specified'?>
        </p>

        <!-- APPLY -->
        <a class="button"
           target="_blank"
           rel="noopener"
           href="<?=e($job['application_url'])?>">
            Apply / Contact employer ↗
        </a>

    </div>

    <?php if (current_user() && current_user()['role'] === 'job_seeker'): ?>

        <div class="job-action-buttons">

            <!-- SAVE JOB -->
            <form method="POST" action="<?=e(url('jobs/save'))?>">

                <input type="hidden"
                       name="_csrf"
                       value="<?=e(csrf_token())?>">

                <input type="hidden"
                       name="vacancy_id"
                       value="<?=e((string)$job['id'])?>">

                <button type="submit" class="button secondary">
                    ♡ Save Job
                </button>

            </form>

            <!-- TRACK APPLICATION -->
            <form method="POST" action="<?=e(url('jobs/apply'))?>">

                <input type="hidden"
                       name="_csrf"
                       value="<?=e(csrf_token())?>">

                <input type="hidden"
                       name="vacancy_id"
                       value="<?=e((string)$job['id'])?>">

                <button type="submit" class="button secondary">
                    Track Application
                </button>

            </form>

        </div>

    <?php elseif (!current_user()): ?>

        <p>
            <a href="<?=e(url('login'))?>">Sign in</a>
            to save jobs and track your applications.
        </p>

    <?php endif; ?>

</div>
