
<div class="auth wide">
    <h1>Post a vacancy</h1>
    <p>Provide clear, accurate information. Your listing is reviewed before publication.</p>

    <form class="form" method="post" action="<?=e(url('employer/post'))?>">

        <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">

        <label>
            Job title
            <input name="title" required placeholder="Housekeeper, Car Wash Attendant, IT Support...">
        </label>

        <label>
            Category
            <select name="category_id">
                <option value="">Choose category</option>
                <?php foreach($cats as $c):?>
                    <option value="<?=$c['id']?>"><?=e($c['name'])?></option>
                <?php endforeach;?>
            </select>
        </label>

        <label>
            Location
            <input name="location" placeholder="Town / estate">
        </label>

        <label>
            County
            <input name="county">
        </label>

        <label>
            Country
            <input name="country" value="Kenya">
        </label>

        <label>
            Employment type
            <select name="employment_type">
                <?php foreach(['Full-time','Part-time','Casual','Contract','Temporary','Internship','Remote'] as $v):?>
                    <option><?=$v?></option>
                <?php endforeach;?>
            </select>
        </label>

        <label>
            Experience level
            <input name="experience_level" placeholder="No experience / 2 years">
        </label>

        <label>
            Education requirement
            <input name="education_requirement" value="Not specified">
        </label>

        <label class="check">
            <input type="checkbox" name="education_required">
            Education is mandatory
        </label>

        <label>
            Minimum salary
            <input type="number" name="salary_min" min="0">
        </label>

        <label>
            Maximum salary
            <input type="number" name="salary_max" min="0">
        </label>

        <label class="check">
            <input type="checkbox" name="accommodation_provided">
            Accommodation provided
        </label>

        <label class="check">
            <input type="checkbox" name="meals_provided">
            Meals provided
        </label>

        <label>
            Description
            <textarea name="description" rows="5" required></textarea>
        </label>

        <label>
            Requirements
            <textarea name="requirements"></textarea>
        </label>

        <hr>

        <h3>Application instructions</h3>
        <p>Select how job seekers should apply for this vacancy.</p>

        <label>
            Application method
            <select name="application_method" id="application_method" required>
                <option value="internal">Apply through KaziConnect AI</option>
                <option value="website">External application website</option>
                <option value="email">Apply through email</option>
                <option value="whatsapp">Apply through WhatsApp</option>
            </select>
        </label>

        <div id="website_field" style="display:none;">
            <label>
                Application website URL
                <input
                    type="url"
                    name="application_url"
                    id="application_url"
                    placeholder="https://company.com/apply"
                    disabled
                >
            </label>
        </div>

        <div id="contact_field" style="display:none;">
            <label id="contact_label">
                Application contact
                <input
                    type="text"
                    name="application_contact"
                    id="application_contact"
                    disabled
                >
            </label>
            <small id="contact_hint"></small>
        </div>

        <div id="internal_notice">
            <p>
                Job seekers will apply directly through KaziConnect AI.
                You can review their applications from your employer dashboard.
            </p>
        </div>

        <label>
            Application deadline
            <input type="date" name="deadline">
        </label>

        <button class="button" type="submit">Submit for review</button>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const method = document.getElementById('application_method');

    const websiteField = document.getElementById('website_field');
    const contactField = document.getElementById('contact_field');
    const internalNotice = document.getElementById('internal_notice');

    const websiteInput = document.getElementById('application_url');
    const contactInput = document.getElementById('application_contact');

    const contactLabel = document.getElementById('contact_label');
    const contactHint = document.getElementById('contact_hint');

    function updateApplicationFields() {

        const selected = method.value;

        websiteField.style.display = 'none';
        contactField.style.display = 'none';
        internalNotice.style.display = 'none';

        websiteInput.disabled = true;
        websiteInput.required = false;

        contactInput.disabled = true;
        contactInput.required = false;
        contactInput.type = 'text';
        contactInput.placeholder = '';

        if (selected === 'internal') {

            internalNotice.style.display = 'block';

        } else if (selected === 'website') {

            websiteField.style.display = 'block';

            websiteInput.disabled = false;
            websiteInput.required = true;

        } else if (selected === 'email') {

            contactField.style.display = 'block';

            contactInput.disabled = false;
            contactInput.required = true;
            contactInput.type = 'email';
            contactInput.placeholder = 'recruitment@company.com';

            contactLabel.firstChild.textContent = 'Application email address ';

            contactHint.textContent = 'Job seekers will contact the employer through email.';

        } else if (selected === 'whatsapp') {

            contactField.style.display = 'block';

            contactInput.disabled = false;
            contactInput.required = true;
            contactInput.type = 'tel';
            contactInput.placeholder = '+254712345678';

            contactLabel.firstChild.textContent = 'WhatsApp number ';

            contactHint.textContent = 'Include the country code, for example +254712345678.';
        }
    }

    method.addEventListener('change', updateApplicationFields);

    updateApplicationFields();

});
</script>
