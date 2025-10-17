<?php
/**
 * Template Name: Publications Page
 *
 * @package NDV_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="page-header section">
        <div class="container">
            <h1 class="page-title">Publications</h1>
            <p class="page-subtitle">Research, Analysis, and Policy Recommendations</p>
        </div>
    </div>

    <div class="container">
        <!-- Publications Navigation -->
        <section class="publications-nav section">
            <div class="publications-tabs">
                <button class="tab-button active" data-tab="policy-briefs">Policy Briefs & Reports</button>
                <button class="tab-button" data-tab="articles">Articles / Blogs</button>
                <button class="tab-button" data-tab="books">Books</button>
            </div>
        </section>

        <!-- Policy Briefs & Reports -->
        <section id="policy-briefs" class="publications-section tab-content active">
            <h2 class="section-title">Policy Briefs & Reports</h2>
            <div class="publications-grid">
                <?php
                $policy_briefs = new WP_Query(array(
                    'post_type' => 'publication',
                    'posts_per_page' => -1,
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'publication_category',
                            'field'    => 'slug',
                            'terms'    => 'policy-briefs',
                        ),
                    ),
                ));

                if ($policy_briefs->have_posts()) :
                    while ($policy_briefs->have_posts()) : $policy_briefs->the_post();
                        $author = get_post_meta(get_the_ID(), '_ndv_publication_author', true);
                        $date = get_post_meta(get_the_ID(), '_ndv_publication_date', true);
                        $download_url = get_post_meta(get_the_ID(), '_ndv_publication_download_url', true);
                        ?>
                        <div class="publication-card">
                            <div class="publication-header">
                                <h3 class="publication-title"><?php the_title(); ?></h3>
                                <?php if ($author) : ?>
                                    <p class="publication-author">By <?php echo esc_html($author); ?></p>
                                <?php endif; ?>
                                <?php if ($date) : ?>
                                    <p class="publication-date"><?php echo date('F j, Y', strtotime($date)); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="publication-content">
                                <?php the_excerpt(); ?>
                            </div>
                            <div class="publication-actions">
                                <a href="<?php the_permalink(); ?>" class="btn btn-secondary">Read More</a>
                                <?php if ($download_url) : ?>
                                    <a href="<?php echo esc_url($download_url); ?>" class="btn btn-primary" target="_blank">Download PDF</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <div class="publication-card">
                        <h3 class="publication-title">NDV Policy Memo No. 2 / 2025</h3>
                        <p class="publication-author">By NDV Research Team</p>
                        <p class="publication-date">January 2025</p>
                        <div class="publication-content">
                            <p>Ideological Motive Coding Framework (IMCF) - A comprehensive approach to understanding policy motivations and their implications for civilizational law.</p>
                        </div>
                        <div class="publication-actions">
                            <a href="#" class="btn btn-secondary">Read More</a>
                            <a href="#" class="btn btn-primary">Download PDF</a>
                        </div>
                    </div>

                    <div class="publication-card">
                        <h3 class="publication-title">Electoral Betrayal of 1946</h3>
                        <p class="publication-author">By NDV Legal Team</p>
                        <p class="publication-date">December 2024</p>
                        <div class="publication-content">
                            <p>An in-depth analysis of the electoral processes and their implications for India's democratic framework and civilizational sovereignty.</p>
                        </div>
                        <div class="publication-actions">
                            <a href="https://linkedin.com/in/ndv" class="btn btn-secondary" target="_blank">Read on LinkedIn</a>
                        </div>
                    </div>
                    <?php
                endif;
                ?>
            </div>
        </section>

        <!-- Articles / Blogs -->
        <section id="articles" class="publications-section tab-content">
            <h2 class="section-title">Articles / Blogs</h2>
            <div class="publications-grid">
                <div class="publication-card">
                    <h3 class="publication-title">The Constitutional Framework for Civilizational Law</h3>
                    <p class="publication-author">By Legal Research Team</p>
                    <p class="publication-date">November 2024</p>
                    <div class="publication-content">
                        <p>Exploring how constitutional provisions can be interpreted to support civilizational values and traditional knowledge systems.</p>
                    </div>
                    <div class="publication-actions">
                        <a href="#" class="btn btn-secondary">Read More</a>
                    </div>
                </div>

                <div class="publication-card">
                    <h3 class="publication-title">Dharma and Modern Legal Systems</h3>
                    <p class="publication-author">By Policy Analysis Team</p>
                    <p class="publication-date">October 2024</p>
                    <div class="publication-content">
                        <p>A comparative analysis of traditional Dharmic principles and their relevance in contemporary legal frameworks.</p>
                    </div>
                    <div class="publication-actions">
                        <a href="#" class="btn btn-secondary">Read More</a>
                    </div>
                </div>

                <div class="publication-card">
                    <h3 class="publication-title">Cultural Heritage Protection Laws</h3>
                    <p class="publication-author">By Heritage Law Team</p>
                    <p class="publication-date">September 2024</p>
                    <div class="publication-content">
                        <p>An examination of existing laws protecting cultural heritage and recommendations for strengthening legal frameworks.</p>
                    </div>
                    <div class="publication-actions">
                        <a href="#" class="btn btn-secondary">Read More</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Books -->
        <section id="books" class="publications-section tab-content">
            <h2 class="section-title">Books</h2>
            <div class="publications-grid">
                <div class="publication-card book-card">
                    <div class="book-cover">
                        <div class="placeholder-image">
                            <p>[Book Cover]</p>
                        </div>
                    </div>
                    <div class="book-info">
                        <h3 class="publication-title">The Ban on Cow Slaughter in India</h3>
                        <p class="publication-author">By NDV Legal Research Team</p>
                        <p class="publication-date">2024</p>
                        <div class="publication-content">
                            <p>A comprehensive legal analysis of cow protection laws and their constitutional implications in modern India. This book examines the historical, cultural, and legal dimensions of cow protection legislation.</p>
                        </div>
                        <div class="publication-actions">
                            <a href="#" class="btn btn-secondary">Read Excerpt</a>
                            <a href="#" class="btn btn-primary">Purchase Book</a>
                        </div>
                    </div>
                </div>

                <div class="publication-card book-card">
                    <div class="book-cover">
                        <div class="placeholder-image">
                            <p>[Book Cover]</p>
                        </div>
                    </div>
                    <div class="book-info">
                        <h3 class="publication-title">Civilizational Law: A Framework for Modern India</h3>
                        <p class="publication-author">By NDV Policy Team</p>
                        <p class="publication-date">2023</p>
                        <div class="publication-content">
                            <p>This foundational work establishes the theoretical framework for civilizational law, bridging traditional wisdom with modern legal systems.</p>
                        </div>
                        <div class="publication-actions">
                            <a href="#" class="btn btn-secondary">Read Excerpt</a>
                            <a href="#" class="btn btn-primary">Purchase Book</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call for Papers -->
        <section class="call-for-papers-section section">
            <div class="cfp-content">
                <h2>Contribute to Our Research</h2>
                <p>We welcome submissions from legal scholars, policy researchers, and practitioners working on issues related to civilizational law and policy.</p>
                <div class="cfp-actions">
                    <a href="<?php echo get_permalink(get_page_by_path('vidhibodh-journal')); ?>" class="btn btn-primary">Submit to Vidhibodh Journal</a>
                    <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-secondary">Contact Research Team</a>
                </div>
            </div>
        </section>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked button and corresponding content
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });
});
</script>

<?php get_footer(); ?>
