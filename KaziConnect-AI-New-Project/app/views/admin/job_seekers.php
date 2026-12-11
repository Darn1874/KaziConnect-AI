
<main class="admin-seekers-page">

    <!-- PAGE HEADER -->
    <section class="seekers-page-header">
        <div>
            <span class="eyebrow">ADMINISTRATION / JOB SEEKERS</span>
            <h1>Job Seeker Management</h1>
            <p>Manage accounts, review profiles and monitor registered job seekers.</p>
        </div>

        <div class="seekers-header-icon">♙</div>
    </section>


    <!-- STATISTICS -->
    <section class="seekers-overview">

        <div class="seeker-overview-card">
            <span>Total job seekers</span>
            <strong><?=count($people)?></strong>
        </div>

        <div class="seeker-overview-card">
            <span>Active accounts</span>
            <strong>
                <?=count(array_filter($people, fn($p) => !empty($p['is_active'])))?>
            </strong>
        </div>

        <div class="seeker-overview-card">
            <span>Inactive accounts</span>
            <strong>
                <?=count(array_filter($people, fn($p) => empty($p['is_active'])))?>
            </strong>
        </div>

        <div class="seeker-overview-card">
            <span>Search results</span>
            <strong><?=count($people)?></strong>
        </div>

    </section>


    <!-- JOB SEEKER DIRECTORY -->
    <section class="seekers-directory">

        <div class="seekers-directory-heading">
            <div>
                <h2>Registered job seekers</h2>
                <p>Search and review worker profiles and account information.</p>
            </div>

            <span class="seekers-count">
                <?=count($people)?> Records
            </span>
        </div>


        <!-- SEARCH -->
        <div class="seekers-search-area">

            <form class="seekers-search-form" method="get">

                <div class="seekers-search-input">
                    <span>⌕</span>

                    <input
                        type="text"
                        name="q"
                        value="<?=e($q)?>"
                        placeholder="Search by name, email or skills..."
                    >
                </div>

                <button type="submit">
                    Search users →
                </button>

                <?php if(!empty($q)):?>
                    <a href="<?=e(url('admin/job-seekers'))?>"
                       class="seekers-clear-search">
                        Clear search
                    </a>
                <?php endif;?>

            </form>

        </div>


        <!-- TABLE -->
        <div class="seekers-table-wrapper">

            <table class="seekers-table">

                <thead>
                    <tr>
                        <th>Job seeker</th>
                        <th>Email address</th>
                        <th>Education</th>
                        <th>Skills</th>
                        <th>Preferred location</th>
                        <th>Account status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach($people as $p):?>

                        <tr>

                            <!-- NAME -->
                            <td>
                                <div class="seeker-name-cell">

                                    <div class="seeker-avatar">
                                        <?=e(strtoupper(substr($p['name']??'U',0,1)))?>
                                    </div>

                                    <div>
                                        <strong><?=e($p['name'])?></strong>
                                        <small>Registered job seeker</small>
                                    </div>

                                </div>
                            </td>


                            <!-- EMAIL -->
                            <td>
                                <span class="seeker-email">
                                    <?=e($p['email'])?>
                                </span>
                            </td>


                            <!-- EDUCATION -->
                            <td>
                                <span class="seeker-education">
                                    <?=e(ucfirst($p['education_level']??'none'))?>
                                </span>
                            </td>


                            <!-- SKILLS -->
                            <td>
                                <span class="seeker-skills">
                                    <?=e(excerpt($p['skills']??'',80) ?: 'Not provided')?>
                                </span>
                            </td>


                            <!-- LOCATION -->
                            <td>
                                <span class="seeker-location">
                                    <?=e($p['preferred_locations']??'Not specified')?>
                                </span>
                            </td>


                            <!-- STATUS -->
                            <td>
                                <?php if(!empty($p['is_active'])):?>

                                    <span class="seeker-status active">
                                        <i></i> Active
                                    </span>

                                <?php else:?>

                                    <span class="seeker-status inactive">
                                        <i></i> Inactive
                                    </span>

                                <?php endif;?>
                            </td>

                        </tr>

                    <?php endforeach;?>


                    <?php if(!$people):?>

                        <tr>
                            <td colspan="6">

                                <div class="seekers-empty-state">
                                    <span>♙</span>
                                    <h3>No job seekers found</h3>
                                    <p>
                                        Try another search term or clear
                                        your search to view all registered users.
                                    </p>
                                    <a href="<?=e(url('admin/job-seekers'))?>">
                                        View all job seekers →
                                    </a>
                                </div>

                            </td>
                        </tr>

                    <?php endif;?>

                </tbody>

            </table>

        </div>

    </section>

</main>
