
<div class="profile-page">
    <div class="profile-page-heading">
        <div>
            <h1>My Profile</h1>
            <p>Manage your professional information and job preferences.</p>
        </div>
        <a href="<?=e(url('dashboard'))?>" class="button secondary">Back to Dashboard</a>
    </div>

    <section class="panel">
        <h2>Professional Information</h2>

        <form method="POST"
      action="<?=e(url('profile/update'))?>"
      enctype="multipart/form-data">

            <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
               
<!-- PROFILE PICTURE -->
<div class="profile-picture-upload">

    <h3>Profile Picture</h3>

    <?php if (!empty($profile['profile_picture_path'])): ?>
        <img
            src="<?=e(url($profile['profile_picture_path']))?>"
            alt="Profile picture"
            class="profile-picture-preview">
    <?php else: ?>
        <div class="profile-picture-placeholder">👤</div>
    <?php endif; ?>

    <label for="profile_picture">Upload or replace picture</label>

    <input
        type="file"
        name="profile_picture"
        id="profile_picture"
        accept=".jpg,.jpeg,.png,.webp">

    <small>JPG, PNG or WEBP. Maximum size: 2 MB.</small>

</div>

                 
<div class="resume-upload-section">

    <h3>Resume / CV</h3>

    <p>Upload your latest CV to help employers understand your qualifications.</p>

    <?php if (!empty($profile['resume_path'])): ?>
        <div class="resume-current">
            <span>✓ CV uploaded</span>
            <small>You can upload a new version to replace it.</small>
        </div>
    <?php else: ?>
        <p class="resume-empty">You have not uploaded a CV yet.</p>
    <?php endif; ?>

    <label for="resume">Choose your CV</label>

    <input
        type="file"
        name="resume"
        id="resume"
        accept=".pdf,.doc,.docx"
    >

    <small>Accepted formats: PDF, DOC and DOCX. Maximum size: 5 MB.</small>

</div>


            <label>Education Level</label>
            <input name="education_level"
                   value="<?=e($profile['education_level'] ?? '')?>"
                   placeholder="e.g. Bachelor's Degree">

            <label>Education Details</label>
            <textarea name="education_details" rows="3"
                placeholder="Describe your qualifications"><?=e($profile['education_details'] ?? '')?></textarea>

            <label>Skills</label>
            <textarea name="skills" rows="3"
                placeholder="e.g. IT Support, Networking, Windows, Troubleshooting"><?=e($profile['skills'] ?? '')?></textarea>

            <label>Years of Experience</label>
            <input type="number" min="0" step="1" name="experience_years"
                   value="<?=e($profile['experience_years'] ?? '0')?>">

            <label>Experience Summary</label>
            <textarea name="experience_summary" rows="4"
                placeholder="Describe your work experience or industrial attachment"><?=e($profile['experience_summary'] ?? '')?></textarea>

            <label>Preferred Job Categories</label>
            <input name="preferred_categories"
                   value="<?=e($profile['preferred_categories'] ?? '')?>"
                   placeholder="e.g. IT Support, Networking, Technical Support">

            <label>Preferred Locations</label>
            <input name="preferred_locations"
                   value="<?=e($profile['preferred_locations'] ?? '')?>"
                   placeholder="e.g. Kisumu, Siaya, Remote">

            <label>Availability</label>
            <input name="availability"
                   value="<?=e($profile['availability'] ?? '')?>"
                   placeholder="e.g. Immediately">

            <label>Employment Preference</label>
            <select name="employment_preference">
                <?php
                $employmentOptions = ['Any', 'Full-time', 'Part-time', 'Contract', 'Internship'];
                $selectedEmployment = $profile['employment_preference'] ?? 'Any';
                foreach ($employmentOptions as $option):
                ?>
                    <option value="<?=e($option)?>"
                        <?=$selectedEmployment === $option ? 'selected' : ''?>>
                        <?=e($option)?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label class="profile-checkbox">
                <input type="checkbox" name="remote_only" value="1"
                    <?=!empty($profile['remote_only']) ? 'checked' : ''?>>
                I prefer remote jobs only
            </label>

            <label class="profile-checkbox">
                <input type="checkbox" name="digest_enabled" value="1"
                    <?=!empty($profile['digest_enabled']) ? 'checked' : ''?>>
                Receive job recommendation updates
            </label>

            <button type="submit" class="button">Save Profile</button>
        </form>
    </section>
</div>
