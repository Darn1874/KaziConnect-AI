
<main class="jobs-page">

    <!-- PAGE HEADER -->
    <section class="jobs-page-header">
        <span class="eyebrow">JOB MARKETPLACE</span>

        <h1>Find work opportunities</h1>

        <p>
            Search naturally: describe the work you can do
            and where you want to work.
        </p>
    </section>


    <!-- SEARCH SECTION -->
    <section class="jobs-search-section">

        <form class="jobs-search-form"
              action="<?=e(url('jobs'))?>"
              method="get">

            <div class="jobs-search-input">
                <span>⌕</span>
                <input
                    type="text"
                    name="q"
                    value="<?=e($q)?>"
                    placeholder="e.g. Housekeeping jobs in Nakuru, no experience">
            </div>

            <div class="jobs-location-input">
                <span>⌖</span>
                <input
                    type="text"
                    name="location"
                    value="<?=e($location)?>"
                    placeholder="Enter location">
            </div>

            <button type="submit">
                Search jobs →
            </button>

        </form>

    </section>


    <!-- RESULTS HEADER -->
    <section class="jobs-results-heading">
        <div>
            <span class="eyebrow">EXPLORE OPPORTUNITIES</span>
            <h2>Available vacancies</h2>
        </div>
    </section>


    <!-- JOB LISTINGS -->
    <section class="jobs-results-grid">

        <?php foreach($jobs as $j):?>

            <article class="jobs-listing-card">

                <div class="jobs-listing-top">
                    <span class="jobs-category">
                        <?=e($j['category']??'Opportunity')?>
                    </span>
                    <span class="jobs-listing-icon">▣</span>
                </div>

                <h3><?=e($j['title'])?></h3>

                <p class="jobs-company">
                    <?=e($j['company'])?>
                </p>

                <p class="jobs-location">
                    <span>⌖</span>
                    <?=e($j['location']?:$j['county']?:$j['country'])?>
                </p>

                <p class="jobs-description">
                    <?=e(excerpt($j['description']))?>
                </p>

                <div class="jobs-card-footer">
                    <a href="<?=e(url('job?id='.$j['id']))?>">
                        View job details →
                    </a>
                </div>

            </article>

        <?php endforeach; ?>


        <?php if(!$jobs):?>

            <div class="jobs-empty-state">
                <div class="jobs-empty-icon">⌕</div>

                <h3>No matching opportunities found</h3>

                <p>
                    Try a different keyword or broaden your location
                    to discover more opportunities.
                </p>

                <a href="<?=e(url('jobs'))?>">
                    View all opportunities →
                </a>
            </div>

        <?php endif;?>

    </section>

</main>
