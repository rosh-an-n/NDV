<?php
/**
 * The front page template file
 *
 * @package NDV_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <?php echo get_theme_mod('ndv_hero_title', 'Restoring Bharat\'s Civilizational, Legal, and Cultural Sovereignty.'); ?>
                </h1>
                <p class="hero-subtitle">
                    <?php echo get_theme_mod('ndv_hero_subtitle', 'National Development Volunteers - A legal-policy think tank dedicated to preserving and promoting India\'s civilizational heritage through law and policy.'); ?>
                </p>
                <div class="hero-actions">
                    <a href="#about" class="btn btn-primary">Learn More</a>
                    <a href="#initiatives" class="btn btn-secondary">Our Initiatives</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section A: Dynamic 3 Flash Cards -->
    <section class="flash-cards-section section">
        <div class="container">
            <h2 class="section-title">Explore the Latest from NDV</h2>
            <div class="cards-grid">
                <div class="card flash-card">
                    <div class="card-type">Article / Blog</div>
                    <h3 class="card-title">Electoral Betrayal of 1946</h3>
                    <div class="card-content">
                        <p>A reflection on the constitutional missteps of 1946 and the civilizational lessons for Bharat's democratic future.</p>
                    </div>
                    <a href="https://linkedin.com/in/ndv" target="_blank" class="btn btn-primary">Read Full Article</a>
                </div>

                <div class="card flash-card">
                    <div class="card-type">Policy Memo</div>
                    <h3 class="card-title">NDV Policy Memo No. 2 / 2025 — Ideological Motive Coding Framework (IMCF) for Law and National Security</h3>
                    <div class="card-date">26 June 2025</div>
                    <div class="card-content">
                        <p>A civilizational and constitutional protocol proposing the IMCF for India's legal and national-security apparatus.</p>
                    </div>
                    <a href="<?php echo get_permalink(get_page_by_path('publications')); ?>" class="btn btn-primary">Read Policy Memo</a>
                </div>

                <div class="card flash-card">
                    <div class="card-type">Book Publication</div>
                    <h3 class="card-title">The Ban on Cow Slaughter in India</h3>
                    <div class="card-content">
                        <p>Tracing the legal, historical, and moral foundations of Gau protection across India.</p>
                    </div>
                    <a href="<?php echo get_permalink(get_page_by_path('publications')); ?>" class="btn btn-primary">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section B: About NDV (Context Section) -->
    <section id="about" class="about-section section">
        <div class="container">
            <h2 class="section-title">Who We Are</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>NDV is a national legal-policy think tank restoring Bharat's civilizational, legal, and cultural sovereignty. We harmonize ancient Dharmic jurisprudence with modern governance, ensuring that India's laws serve Dharma, justice, and societal integrity.</p>
                </div>
                <div class="about-cta">
                    <a href="<?php echo get_permalink(get_page_by_path('about')); ?>" class="btn btn-primary">Learn More About NDV</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section C: Events Section -->
    <section class="events-section section">
        <div class="container">
            <h2 class="section-title">Upcoming & Featured Events</h2>
            <div class="cards-grid">
                <div class="card event-card">
                    <div class="event-type">Book Launch</div>
                    <h3 class="card-title">The Ban on Cow Slaughter in India</h3>
                    <div class="event-meta">
                        <span class="event-date">Date / Venue: TBD</span>
                    </div>
                    <div class="card-content">
                        <p>Join NDV for the inaugural presentation of this landmark publication, exploring the convergence of law, culture, and civilization.</p>
                    </div>
                    <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-primary">Register / Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section D: Initiatives Section -->
    <section id="initiatives" class="initiatives-section section">
        <div class="container">
            <h2 class="section-title">Our Initiatives — Shaping India's Civilizational Law</h2>
            <div class="initiatives-content">
                <div class="featured-initiative">
                    <div class="initiative-header">
                        <h3>Featured Initiative — Dharmic Heritage Zones (DHZ):</h3>
                    </div>
                    <div class="initiative-description">
                        <p>Legally and institutionally restoring India's temple towns and sacred corridors as self-governing, constitutionally protected civilizational ecosystems. NDV's model law empowers Local Dharmic Boards, protects ritual sanctity, ensures transparent funding, and safeguards against political interference.</p>
                    </div>
                    <a href="<?php echo get_permalink(get_page_by_path('initiatives')); ?>" class="btn btn-primary">Learn About DHZ</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section E: Vidhibodh Journal — Call for Papers -->
    <section class="journal-section section">
        <div class="container">
            <h2 class="section-title">Vidhibodh: Journal of Dharm and Law — Call for Papers</h2>
            <div class="journal-content">
                <div class="journal-intro">
                    <p>Contribute to India's first journal exploring the interplay of Dharma and Law. Share research on constitutional philosophy, temple governance, sacred property, or ethical foundations of legislation. Your scholarship shapes a civilizational jurisprudence for Bharat.</p>
                </div>
                <div class="journal-actions">
                    <a href="<?php echo get_permalink(get_page_by_path('vidhibodh-journal')); ?>" class="btn btn-primary">Submit Your Paper</a>
                    <a href="<?php echo get_permalink(get_page_by_path('vidhibodh-journal')); ?>" class="btn btn-secondary">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section F: Public Right Response (PRR) -->
    <section class="public-response-section section">
        <div class="container">
            <h2 class="section-title">When Law Fails Dharma, Citizens Must Speak</h2>
            <div class="response-content">
                <div class="response-text">
                    <p>NDV's Public Right Response documents citizen voices on issues of justice, sacred spaces, and civilizational integrity. Every submission strengthens research, informs policy, and shapes legal interventions.</p>
                </div>
                <div class="response-cta">
                    <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-primary">Submit Your View</a>
                    <p class="response-note">→ Google Form / Email</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section G: Contact / Partnerships Section -->
    <section class="contact-section section">
        <div class="container">
            <h2 class="section-title">Connect. Contribute. Collaborate.</h2>
            <div class="contact-content">
                <div class="contact-intro">
                    <p>Guide NDV Fellows, partner on directive projects, or support national initiatives. Your engagement strengthens India's civilizational legal architecture.</p>
                </div>
                <div class="partnership-form">
                    <h3>Unified NDV Partnerships & Mentorship Form</h3>
                    <form class="ndv-partnership-form" action="#" method="post" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="partnership_name" class="form-label">Name / Organization Name</label>
                                <input type="text" id="partnership_name" name="partnership_name" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="partnership_email" class="form-label">Email / Contact Number</label>
                                <input type="text" id="partnership_email" name="partnership_email" class="form-input" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="partnership_type" class="form-label">Type of Engagement</label>
                            <select id="partnership_type" name="partnership_type" class="form-select" required>
                                <option value="">Select engagement type</option>
                                <option value="mentorship">Mentorship</option>
                                <option value="institutional_partnership">Institutional Partnership</option>
                                <option value="financial_support">Financial / Philanthropic Support</option>
                                <option value="research_collaboration">Research Collaboration</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="partnership_message" class="form-label">Short Message / Proposal</label>
                            <textarea id="partnership_message" name="partnership_message" class="form-textarea" rows="4" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="partnership_cv" class="form-label">Upload File (optional – CV or proposal)</label>
                            <input type="file" id="partnership_cv" name="partnership_cv" class="form-input" accept=".pdf,.doc,.docx">
                        </div>
                        <button type="submit" class="btn btn-primary">Join the NDV Network</button>
                    </form>
                    <div class="confirmation-text">
                        <p><strong>Thank you for reaching out to NDV. Our Secretariat will review your message and respond within 3–5 working days.</strong></p>
                    </div>
                </div>
                <div class="email-contacts">
                    <h3>Email Contacts:</h3>
                    <ul>
                        <li><strong>Collaboration & Contributions</strong> — <a href="mailto:collaborate@ndv.in">collaborate@ndv.in</a></li>
                        <li><strong>Media & Press</strong> — <a href="mailto:media@ndv.in">media@ndv.in</a></li>
                        <li><strong>Public Right Response</strong> — <a href="mailto:response@ndv.in">response@ndv.in</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
