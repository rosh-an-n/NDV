<?php
/**
 * Template Name: Contact Us Page
 *
 * @package NDV_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="page-header section">
        <div class="container">
            <h1 class="page-title">Contact Us</h1>
            <p class="page-subtitle">Get in Touch with NDV</p>
        </div>
    </div>

    <div class="container">
        <!-- Contact Information -->
        <section class="contact-info-section section">
            <h2 class="section-title">Contact Information</h2>
            <div class="contact-grid">
                <div class="contact-card">
                    <h3>Collaboration & Partnerships</h3>
                    <div class="contact-details">
                        <p><strong>Email:</strong> <a href="mailto:<?php echo get_theme_mod('ndv_email_collaborate', 'collaborate@ndv.in'); ?>"><?php echo get_theme_mod('ndv_email_collaborate', 'collaborate@ndv.in'); ?></a></p>
                        <p>For research collaborations, institutional partnerships, and joint initiatives.</p>
                    </div>
                </div>
                
                <div class="contact-card">
                    <h3>Media Inquiries</h3>
                    <div class="contact-details">
                        <p><strong>Email:</strong> <a href="mailto:<?php echo get_theme_mod('ndv_email_media', 'media@ndv.in'); ?>"><?php echo get_theme_mod('ndv_email_media', 'media@ndv.in'); ?></a></p>
                        <p>For press releases, media interviews, and public communications.</p>
                    </div>
                </div>
                
                <div class="contact-card">
                    <h3>Public Response</h3>
                    <div class="contact-details">
                        <p><strong>Email:</strong> <a href="mailto:<?php echo get_theme_mod('ndv_email_response', 'response@ndv.in'); ?>"><?php echo get_theme_mod('ndv_email_response', 'response@ndv.in'); ?></a></p>
                        <p>For public feedback, policy responses, and citizen engagement.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Office Information -->
        <section class="office-info-section section">
            <h2 class="section-title">Office Information</h2>
            <div class="office-content">
                <div class="office-details">
                    <h3>NDV Headquarters</h3>
                    <div class="office-address">
                        <p><strong>Address:</strong><br>
                        [Office Address]<br>
                        New Delhi, India<br>
                        [PIN Code]</p>
                        
                        <p><strong>Phone:</strong> [Phone Number]</p>
                        <p><strong>Fax:</strong> [Fax Number]</p>
                    </div>
                </div>
                
                <div class="office-hours">
                    <h3>Office Hours</h3>
                    <div class="hours-list">
                        <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</p>
                        <p><strong>Saturday:</strong> 10:00 AM - 2:00 PM</p>
                        <p><strong>Sunday:</strong> Closed</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- NDV Partnerships & Mentorship Form -->
        <section class="partnership-form-section section">
            <h2 class="section-title">NDV Partnerships & Mentorship Form</h2>
            <div class="form-container">
                <div class="form-intro">
                    <p class="lead">Whether you're a legal professional, researcher, policy maker, or concerned citizen, there are multiple ways to engage with NDV's mission.</p>
                </div>
                
                <form class="ndv-partnership-form" action="#" method="post" enctype="multipart/form-data">
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h3>Personal Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_first_name" class="form-label">First Name *</label>
                                <input type="text" id="contact_first_name" name="contact_first_name" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="contact_last_name" class="form-label">Last Name *</label>
                                <input type="text" id="contact_last_name" name="contact_last_name" class="form-input" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_email" class="form-label">Email Address *</label>
                                <input type="email" id="contact_email" name="contact_email" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="contact_phone" class="form-label">Phone Number *</label>
                                <input type="tel" id="contact_phone" name="contact_phone" class="form-input" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="contact_organization" class="form-label">Organization/Institution</label>
                            <input type="text" id="contact_organization" name="contact_organization" class="form-input">
                        </div>
                        <div class="form-group">
                            <label for="contact_address" class="form-label">Address</label>
                            <textarea id="contact_address" name="contact_address" class="form-textarea" rows="3"></textarea>
                        </div>
                    </div>

                    <!-- Professional Background -->
                    <div class="form-section">
                        <h3>Professional Background</h3>
                        <div class="form-group">
                            <label for="contact_profession" class="form-label">Profession/Field *</label>
                            <select id="contact_profession" name="contact_profession" class="form-select" required>
                                <option value="">Select your profession</option>
                                <option value="legal_practitioner">Legal Practitioner</option>
                                <option value="law_student">Law Student</option>
                                <option value="academic_researcher">Academic Researcher</option>
                                <option value="policy_maker">Policy Maker</option>
                                <option value="government_official">Government Official</option>
                                <option value="ngo_worker">NGO Worker</option>
                                <option value="journalist">Journalist</option>
                                <option value="concerned_citizen">Concerned Citizen</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contact_experience" class="form-label">Years of Experience</label>
                            <select id="contact_experience" name="contact_experience" class="form-select">
                                <option value="">Select experience level</option>
                                <option value="student">Student</option>
                                <option value="0-2">0-2 years</option>
                                <option value="3-5">3-5 years</option>
                                <option value="6-10">6-10 years</option>
                                <option value="10+">10+ years</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contact_background" class="form-label">Professional Background</label>
                            <textarea id="contact_background" name="contact_background" class="form-textarea" rows="4"></textarea>
                        </div>
                    </div>

                    <!-- Engagement Type -->
                    <div class="form-section">
                        <h3>Type of Engagement</h3>
                        <div class="form-group">
                            <label for="contact_engagement_type" class="form-label">How would you like to engage with NDV? *</label>
                            <select id="contact_engagement_type" name="contact_engagement_type" class="form-select" required>
                                <option value="">Select engagement type</option>
                                <option value="research_collaboration">Research Collaboration</option>
                                <option value="law_fellowship">Law Fellowship Application</option>
                                <option value="mentorship_program">Mentorship Program</option>
                                <option value="volunteer">Volunteer</option>
                                <option value="institutional_partnership">Institutional Partnership</option>
                                <option value="media_inquiry">Media Inquiry</option>
                                <option value="public_response">Public Response/Feedback</option>
                                <option value="general_inquiry">General Inquiry</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contact_interest_area" class="form-label">Primary Interest Area</label>
                            <select id="contact_interest_area" name="contact_interest_area" class="form-select">
                                <option value="">Select interest area</option>
                                <option value="constitutional_law">Constitutional Law & Civilizational Values</option>
                                <option value="cultural_heritage">Cultural Heritage Protection</option>
                                <option value="dharma_legal_systems">Dharma & Modern Legal Systems</option>
                                <option value="policy_innovation">Policy Innovation</option>
                                <option value="dhz_initiative">Dharmic Heritage Zones (DHZ)</option>
                                <option value="vidhibodh_journal">Vidhibodh Journal</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="form-section">
                        <h3>Message</h3>
                        <div class="form-group">
                            <label for="contact_message" class="form-label">Please describe your interest and how you would like to engage with NDV *</label>
                            <textarea id="contact_message" name="contact_message" class="form-textarea" rows="6" required></textarea>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="form-section">
                        <h3>Additional Information</h3>
                        <div class="form-group">
                            <label for="contact_previous_engagement" class="form-label">Previous Engagement with NDV</label>
                            <textarea id="contact_previous_engagement" name="contact_previous_engagement" class="form-textarea" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="contact_how_heard" class="form-label">How did you hear about NDV?</label>
                            <select id="contact_how_heard" name="contact_how_heard" class="form-select">
                                <option value="">Select option</option>
                                <option value="website">Website</option>
                                <option value="social_media">Social Media</option>
                                <option value="publication">Publication</option>
                                <option value="conference">Conference/Event</option>
                                <option value="referral">Referral</option>
                                <option value="news_media">News Media</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contact_cv" class="form-label">Upload CV/Resume (Optional)</label>
                            <input type="file" id="contact_cv" name="contact_cv" class="form-input" accept=".pdf,.doc,.docx">
                            <small>Maximum file size: 5MB</small>
                        </div>
                    </div>

                    <!-- Newsletter Subscription -->
                    <div class="form-section">
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter_subscription" checked>
                                <span class="checkmark"></span>
                                Subscribe to NDV newsletter for updates on publications, events, and initiatives
                            </label>
                        </div>
                    </div>

                    <!-- Declaration -->
                    <div class="form-section">
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="contact_declaration" required>
                                <span class="checkmark"></span>
                                I declare that all information provided is true and accurate. I consent to NDV using this information for the purpose of responding to my inquiry and for potential collaboration opportunities.
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit Inquiry</button>
                        <button type="reset" class="btn btn-secondary">Reset Form</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Quick Contact -->
        <section class="quick-contact-section section">
            <h2 class="section-title">Quick Contact</h2>
            <div class="quick-contact-content">
                <div class="quick-contact-grid">
                    <div class="quick-contact-item">
                        <h3>General Inquiries</h3>
                        <p>For general questions about NDV's work and mission</p>
                        <a href="mailto:info@ndv.in" class="btn btn-primary">info@ndv.in</a>
                    </div>
                    
                    <div class="quick-contact-item">
                        <h3>Research Collaboration</h3>
                        <p>For academic and research partnerships</p>
                        <a href="mailto:research@ndv.in" class="btn btn-primary">research@ndv.in</a>
                    </div>
                    
                    <div class="quick-contact-item">
                        <h3>Media & Press</h3>
                        <p>For media inquiries and press releases</p>
                        <a href="mailto:<?php echo get_theme_mod('ndv_email_media', 'media@ndv.in'); ?>" class="btn btn-primary"><?php echo get_theme_mod('ndv_email_media', 'media@ndv.in'); ?></a>
                    </div>
                    
                    <div class="quick-contact-item">
                        <h3>Fellowship Program</h3>
                        <p>For fellowship and mentorship applications</p>
                        <a href="<?php echo get_permalink(get_page_by_path('law-fellowship')); ?>" class="btn btn-primary">Apply Now</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Social Media -->
        <section class="social-media-section section">
            <h2 class="section-title">Follow Us</h2>
            <div class="social-content">
                <p>Stay connected with NDV through our social media channels for the latest updates on our research, publications, and events.</p>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="LinkedIn">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                        LinkedIn
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                        Twitter
                    </a>
                </div>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>
