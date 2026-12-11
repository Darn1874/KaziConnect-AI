
<main class="admin-employers-page">

    <!-- PAGE HEADER -->
    <section class="employers-page-header">
        <div>
            <span class="eyebrow">ADMINISTRATION / EMPLOYERS</span>
            <h1>Employer Management</h1>
            <p>Review employer identities and manage company verification.</p>
        </div>

        <div class="employers-header-icon">▦</div>
    </section>


    <!-- EMPLOYER STATISTICS -->
    <section class="employers-overview">

        <div class="employer-overview-card">
            <span>Total employers</span>
            <strong><?=count($people)?></strong>
        </div>

        <div class="employer-overview-card">
            <span>Verified employers</span>
            <strong>
                <?=count(array_filter($people, fn($p) => ($p['verification_status']??'') === 'verified'))?>
            </strong>
        </div>

        <div class="employer-overview-card">
            <span>Pending verification</span>
            <strong>
                <?=count(array_filter($people, fn($p) => in_array(($p['verification_status']??''), ['pending','unverified'], true)))?>
            </strong>
        </div>

        <div class="employer-overview-card">
            <span>Rejected</span>
            <strong>
                <?=count(array_filter($people, fn($p) => ($p['verification_status']??'') === 'rejected'))?>
            </strong>
        </div>

    </section>


    <!-- EMPLOYER DIRECTORY -->
    <section class="employers-directory">

        <div class="employers-directory-heading">
            <div>
                <h2>Registered employers</h2>
                <p>Review company details and update verification status.</p>
            </div>

            <span class="employers-count">
                <?=count($people)?> Employers
            </span>
        </div>


        <div class="employers-table-wrapper">

            <table class="employers-table">

                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Contact email</th>
                        <th>Verification status</th>
                        <th>Update verification</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach($people as $p):?>

                        <tr>

                            <td>
                                <div class="employer-company-cell">
                                    <div class="employer-company-avatar">
                                        <?=e(strtoupper(substr($p['company_name']??'C',0,1)))?>
                                    </div>

                                    <div>
                                        <strong><?=e($p['company_name'])?></strong>
                                        <small>Registered employer</small>
                                    </div>
                                </div>
                            </td>


                            <td>
                                <span class="employer-email">
                                    <?=e($p['email'])?>
                                </span>
                            </td>


                            <td>
                                <span class="verification-badge status-<?=e($p['verification_status'])?>">
                                    <span class="verification-dot"></span>
                                    <?=e(ucfirst($p['verification_status']))?>
                                </span>
                            </td>


                            <td>

                                <form class="employer-verification-form"
                                      method="post"
                                      action="<?=e(url('admin/employers/action'))?>">

                                    <input type="hidden"
                                           name="_csrf"
                                           value="<?=e(csrf_token())?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?=e((string)$p['id'])?>">

                                    <select name="status"
                                            aria-label="Update verification status">

                                        <?php foreach(['unverified','pending','verified','rejected'] as $v):?>

                                            <option value="<?=e($v)?>"
                                                <?=$p['verification_status']===$v?'selected':''?>>
                                                <?=e(ucfirst($v))?>
                                            </option>

                                        <?php endforeach;?>

                                    </select>

                                    <button type="submit">
                                        Save changes
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach;?>


                    <?php if(!$people):?>

                        <tr>
                            <td colspan="4">
                                <div class="employers-empty-state">
                                    <span>▦</span>
                                    <h3>No employers registered</h3>
                                    <p>Registered employers will appear here.</p>
                                </div>
                            </td>
                        </tr>

                    <?php endif;?>

                </tbody>

            </table>

        </div>

    </section>

</main>
