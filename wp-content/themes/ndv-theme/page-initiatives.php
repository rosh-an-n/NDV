<?php
/**
 * Template Name: Initiatives Page
 *
 * @package NDV_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="page-header section">
        <div class="container">
            <h1 class="page-title">Our Initiatives</h1>
            <p class="page-subtitle">Shaping India's Civilizational Law</p>
        </div>
    </div>

    <div class="container">
        <!-- Featured Initiative: DHZ -->
        <section class="featured-initiative-section section">
            <div class="initiative-header">
                <h2>Dharmic Heritage Zones (DHZ)</h2>
                <blockquote class="initiative-quote">
                    "Law exists to protect Dharma, not rule over it."
                </blockquote>
            </div>

            <div class="initiative-content">
                <div class="initiative-overview">
                    <p class="lead">Dharmic Heritage Zones represent a revolutionary approach to preserving and promoting India's civilizational heritage through legal and policy frameworks that honor traditional wisdom while ensuring constitutional compliance.</p>
                </div>

                <div class="initiative-sections">
                    <div class="initiative-section">
                        <h3>Model Law</h3>
                        <div class="section-content">
                            <p>Our comprehensive model legislation framework for establishing Dharmic Heritage Zones provides a legal structure that:</p>
                            <ul>
                                <li>Protects traditional cultural practices and knowledge systems</li>
                                <li>Ensures constitutional compliance and fundamental rights</li>
                                <li>Establishes governance mechanisms rooted in civilizational values</li>
                                <li>Creates sustainable development frameworks</li>
                                <li>Promotes inter-generational knowledge transfer</li>
                            </ul>
                            <p>The model law serves as a template that can be adapted by different states and regions based on their specific cultural and legal contexts.</p>
                        </div>
                    </div>

                    <div class="initiative-section">
                        <h3>Civilizational Purpose</h3>
                        <div class="section-content">
                            <p>DHZ aims to create spaces where traditional knowledge systems, cultural practices, and civilizational values can flourish within the framework of modern governance. The initiative serves multiple purposes:</p>
                            <ul>
                                <li><strong>Cultural Preservation:</strong> Protecting endangered cultural practices and traditional knowledge</li>
                                <li><strong>Legal Innovation:</strong> Developing new legal frameworks that honor civilizational wisdom</li>
                                <li><strong>Community Empowerment:</strong> Enabling local communities to govern according to their values</li>
                                <li><strong>Policy Research:</strong> Creating evidence-based policy recommendations</li>
                                <li><strong>Educational Outreach:</strong> Promoting understanding of civilizational law</li>
                            </ul>
                        </div>
                    </div>

                    <div class="initiative-section">
                        <h3>Implementation Framework</h3>
                        <div class="section-content">
                            <p>The DHZ implementation follows a structured approach:</p>
                            <div class="implementation-steps">
                                <div class="step">
                                    <h4>1. Community Consultation</h4>
                                    <p>Engaging with local communities to understand their needs and aspirations</p>
                                </div>
                                <div class="step">
                                    <h4>2. Legal Framework Development</h4>
                                    <p>Creating customized legal frameworks based on local contexts</p>
                                </div>
                                <div class="step">
                                    <h4>3. Policy Advocacy</h4>
                                    <p>Working with policymakers to implement DHZ frameworks</p>
                                </div>
                                <div class="step">
                                    <h4>4. Monitoring & Evaluation</h4>
                                    <p>Ensuring effective implementation and continuous improvement</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="initiative-resources">
                    <h3>Resources & Documentation</h3>
                    <div class="resources-grid">
                        <div class="resource-card">
                            <h4>DHZ Model Law Document</h4>
                            <p>Complete legal framework for establishing Dharmic Heritage Zones</p>
                            <a href="#" class="btn btn-primary">Download PDF</a>
                        </div>
                        <div class="resource-card">
                            <h4>Implementation Guidelines</h4>
                            <p>Step-by-step guide for implementing DHZ in your region</p>
                            <a href="#" class="btn btn-primary">Download PDF</a>
                        </div>
                        <div class="resource-card">
                            <h4>Case Studies</h4>
                            <p>Real-world examples of DHZ implementation</p>
                            <a href="#" class="btn btn-primary">View Cases</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Other Initiatives -->
        <section class="other-initiatives-section section">
            <h2 class="section-title">Other Initiatives</h2>
            <div class="initiatives-grid">
                <?php
                $initiatives = new WP_Query(array(
                    'post_type' => 'initiative',
                    'posts_per_page' => -1,
                    'post__not_in' => array(), // Exclude featured initiative if needed
                ));

                if ($initiatives->have_posts()) :
                    while ($initiatives->have_posts()) : $initiatives->the_post();
                        ?>
                        <div class="initiative-card">
                            <h3 class="initiative-title"><?php the_title(); ?></h3>
                            <div class="initiative-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn btn-primary">Learn More</a>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <div class="initiative-card">
                        <h3 class="initiative-title">Legal Education Reform</h3>
                        <div class="initiative-excerpt">
                            <p>Promoting civilizational law education in law schools and legal institutions across India.</p>
                        </div>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>

                    <div class="initiative-card">
                        <h3 class="initiative-title">Heritage Protection Network</h3>
                        <div class="initiative-excerpt">
                            <p>Building a network of legal professionals dedicated to protecting India's cultural heritage.</p>
                        </div>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>

                    <div class="initiative-card">
                        <h3 class="initiative-title">Policy Research Center</h3>
                        <div class="initiative-excerpt">
                            <p>Conducting research on civilizational law and policy frameworks for modern India.</p>
                        </div>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>

                    <div class="initiative-card">
                        <h3 class="initiative-title">Community Legal Aid</h3>
                        <div class="initiative-excerpt">
                            <p>Providing legal assistance to communities working to preserve their cultural heritage.</p>
                        </div>
                        <a href="#" class="btn btn-primary">Learn More</a>
                    </div>
                    <?php
                endif;
                ?>
            </div>
        </section>

        <!-- Get Involved Section -->
        <section class="get-involved-section section">
            <div class="involvement-content">
                <h2>Get Involved with Our Initiatives</h2>
                <p>Join us in shaping India's civilizational law through research, advocacy, and community engagement.</p>
                <div class="involvement-options">
                    <div class="involvement-option">
                        <h3>Research Collaboration</h3>
                        <p>Partner with us on research projects related to civilizational law and policy.</p>
                        <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-secondary">Contact Research Team</a>
                    </div>
                    <div class="involvement-option">
                        <h3>Community Partnership</h3>
                        <p>Work with us to implement DHZ or other initiatives in your community.</p>
                        <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-secondary">Become a Partner</a>
                    </div>
                    <div class="involvement-option">
                        <h3>Legal Fellowship</h3>
                        <p>Join our fellowship program to contribute to civilizational law research and advocacy.</p>
                        <a href="<?php echo get_permalink(get_page_by_path('law-fellowship')); ?>" class="btn btn-primary">Apply for Fellowship</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>
