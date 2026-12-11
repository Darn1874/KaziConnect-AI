
<div class="seeker-interviews-page">

    <section class="interviews-header">
        <div>
            <span class="eyebrow">JOB SEEKER WORKSPACE</span>
            <h1>My Interview Invitations</h1>
            <p>View and manage interview invitations from employers.</p>
        </div>

        <a href="<?= e(url('dashboard')) ?>" class="interview-back-btn">
            ← Dashboard
        </a>
    </section>

    <?php if (empty($interviews)): ?>

        <div class="interview-empty-message">
            <h3>No interview invitations yet</h3>
            <p>
                When an employer invites you for an interview,
                the invitation will appear here.
            </p>
            <a href="<?= e(url('jobs')) ?>">Explore available jobs</a>
        </div>

    <?php else: ?>

        <div class="seeker-interview-list">

            <?php foreach ($interviews as $interview): ?>

                <article class="seeker-interview-card">

                    <div class="seeker-interview-heading">
                        <div>
                            <span class="eyebrow">INTERVIEW INVITATION</span>

                            <h2>
                                <?= e($interview['vacancy_title']) ?>
                            </h2>

                            <p>
                                <?= e($interview['employer_name']) ?>
                            </p>
                        </div>

                        <span class="interview-status <?= e($interview['status']) ?>">
                            <?= e(ucfirst($interview['status'])) ?>
                        </span>
                    </div>

                    <div class="seeker-interview-details">

                        <div>
                            <strong>Interview date</strong>
                            <span>
                                <?= e(date(
                                    'd M Y, H:i',
                                    strtotime($interview['scheduled_at'])
                                )) ?>
                            </span>
                        </div>

                        <div>
                            <strong>Interview type</strong>
                            <span>
                                <?= e(ucfirst($interview['interview_type'])) ?>
                            </span>
                        </div>

                    </div>

                    <?php if (!empty($interview['meeting_details'])): ?>
                        <div class="seeker-interview-message">
                            <strong>Meeting details / Venue</strong>
                            <p><?= nl2br(e($interview['meeting_details'])) ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($interview['message'])): ?>
                        <div class="seeker-interview-message">
                            <strong>Message from employer</strong>
                            <p><?= nl2br(e($interview['message'])) ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ($interview['status'] === 'pending'): ?>

                        <div class="seeker-interview-actions">

                            <form
                                method="POST"
                                action="<?= e(url('interviews/respond')) ?>"
                            >
                                <input
                                    type="hidden"
                                    name="_csrf"
                                    value="<?= e(csrf_token()) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="interview_id"
                                    value="<?= (int)$interview['interview_id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="response"
                                    value="accepted"
                                >

                                <button type="submit" class="interview-accept-btn">
                                    Accept Invitation
                                </button>
                            </form>

                            <form
                                method="POST"
                                action="<?= e(url('interviews/respond')) ?>"
                                onsubmit="return confirm('Are you sure you want to decline this interview invitation?');"
                            >
                                <input
                                    type="hidden"
                                    name="_csrf"
                                    value="<?= e(csrf_token()) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="interview_id"
                                    value="<?= (int)$interview['interview_id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="response"
                                    value="declined"
                                >

                                <button type="submit" class="interview-decline-btn">
                                    Decline Invitation
                                </button>
                            </form>

                        </div>

                    <?php else: ?>

                        <div class="interview-response-message">
                            You have <?= e($interview['status']) ?> this invitation.
                        </div>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>
