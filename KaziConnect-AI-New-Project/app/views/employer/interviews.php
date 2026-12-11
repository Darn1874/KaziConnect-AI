
<?php
$totalInterviews = count($interviews);
$pending = 0;
$accepted = 0;
$completed = 0;

foreach ($interviews as $interview) {
    if ($interview['status'] === 'pending') {
        $pending++;
    } elseif ($interview['status'] === 'accepted') {
        $accepted++;
    } elseif ($interview['status'] === 'completed') {
        $completed++;
    }
}
?>

<div class="employer-interviews-page">

    <!-- PAGE HEADER -->
    <section class="interviews-header">
        <div>
            <span class="eyebrow">EMPLOYER WORKSPACE</span>
            <h1>Interview Invitations</h1>
            <p>Invite candidates and manage your recruitment interviews.</p>
        </div>

        <a href="<?= e(url('dashboard')) ?>" class="interview-back-btn">
            ← Dashboard
        </a>
    </section>

    <!-- INTERVIEW STATISTICS -->
    <section class="interview-stats">

        <div class="interview-stat-card">
            <span>Total Interviews</span>
            <strong><?= (int)$totalInterviews ?></strong>
        </div>

        <div class="interview-stat-card">
            <span>Pending</span>
            <strong><?= (int)$pending ?></strong>
        </div>

        <div class="interview-stat-card">
            <span>Accepted</span>
            <strong><?= (int)$accepted ?></strong>
        </div>

        <div class="interview-stat-card">
            <span>Completed</span>
            <strong><?= (int)$completed ?></strong>
        </div>

    </section>

    <!-- SEND INTERVIEW INVITATION -->
    <section class="interview-form-card">

        <?php if (empty($applicants)): ?>

            <h2>Interview Invitations</h2>

            <div class="interview-empty-message">
                <h3>No applicants available yet</h3>
                <p>
                    Once candidates apply for your vacancies,
                    you can invite them for interviews here.
                </p>
            </div>

        <?php else: ?>

            <!-- COLLAPSIBLE INVITATION FORM -->
            <details class="interview-invitation-toggle">

                <summary class="interview-invitation-trigger">

                    <span class="interview-invitation-label">
                        <strong>＋ Invite Applicant</strong>

                        <small>
                            You have <?= count($applicants) ?>
                            applicant(s) available
                        </small>
                    </span>

                    <span class="interview-toggle-arrow">⌄</span>

                </summary>

                <div class="interview-invitation-content">

                    <h2>Send Interview Invitation</h2>

                    <p>
                        Select an applicant and provide the interview details.
                    </p>

                    <form
                        method="POST"
                        action="<?= e(url('employer/interviews/send')) ?>"
                    >

                        <!-- CSRF SECURITY TOKEN -->
                        <input
                            type="hidden"
                            name="_csrf"
                            value="<?= e(csrf_token()) ?>"
                        >

                        <div class="interview-form-grid">

                            <!-- APPLICANT -->
                            <div class="interview-field full">

                                <label for="application_id">
                                    Select Applicant
                                </label>

                                <select
                                    id="application_id"
                                    name="application_id"
                                    required
                                >

                                    <option value="">
                                        Choose an applicant
                                    </option>

                                    <?php foreach ($applicants as $applicant): ?>

                                        <option
                                            value="<?= (int)$applicant['application_id'] ?>"
                                        >
                                            <?= e($applicant['candidate_name']) ?>
                                            - <?= e($applicant['vacancy_title']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <!-- INTERVIEW DATE -->
                            <div class="interview-field">

                                <label for="scheduled_at">
                                    Interview Date and Time
                                </label>

                                <input
                                    type="datetime-local"
                                    id="scheduled_at"
                                    name="scheduled_at"
                                    min="<?= e(date('Y-m-d\TH:i')) ?>"
                                    required
                                >

                            </div>

                            <!-- INTERVIEW TYPE -->
                            <div class="interview-field">

                                <label for="interview_type">
                                    Interview Type
                                </label>

                                <select
                                    id="interview_type"
                                    name="interview_type"
                                    required
                                >
                                    <option value="online">
                                        Online Interview
                                    </option>

                                    <option value="physical">
                                        Physical Interview
                                    </option>

                                    <option value="phone">
                                        Phone Interview
                                    </option>
                                </select>

                            </div>

                            <!-- MEETING DETAILS -->
                            <div class="interview-field full">

                                <label for="meeting_details">
                                    Meeting Details
                                </label>

                                <textarea
                                    id="meeting_details"
                                    name="meeting_details"
                                    rows="3"
                                    placeholder="Enter meeting link, venue or phone instructions..."
                                ></textarea>

                            </div>

                            <!-- INVITATION MESSAGE -->
                            <div class="interview-field full">

                                <label for="message">
                                    Invitation Message
                                </label>

                                <textarea
                                    id="message"
                                    name="message"
                                    rows="3"
                                    placeholder="Write an interview invitation message..."
                                ></textarea>

                            </div>

                        </div>

                        <button
                            type="submit"
                            class="interview-submit-btn"
                        >
                            Send Interview Invitation
                        </button>

                    </form>

                </div>

            </details>

        <?php endif; ?>

    </section>

    <!-- INTERVIEW RECORDS -->
    <section class="interview-list-card">

        <div class="interview-list-heading">

            <div>
                <h2>Interview Records</h2>
                <p>Review your scheduled and previous interviews.</p>
            </div>

        </div>

        <?php if (empty($interviews)): ?>

            <div class="interview-empty-message">
                You have not scheduled any interviews yet.
            </div>

        <?php else: ?>

            <div class="interview-table-wrapper">

                <table class="interview-table">

                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Vacancy</th>
                            <th>Date</th>
                            <th>Interview Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($interviews as $interview): ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?= e($interview['candidate_name']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= e($interview['vacancy_title']) ?>
                                </td>

                                <td>
                                    <?= e($interview['scheduled_at']) ?>
                                </td>

                                <td>
                                    <?= e(ucfirst($interview['interview_type'])) ?>
                                </td>

                                <td>
                                    <span class="interview-status <?= e($interview['status']) ?>">
                                        <?= e(ucfirst($interview['status'])) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

</div>
