<?php
/**
 * Template Name: Law Fellowship Page
 *
 * @package NDV_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="page-header section">
        <div class="container">
            <h1 class="page-title">NDV Law Fellowship</h1>
            <p class="page-subtitle">Advancing Civilizational Law Through Research and Practice</p>
        </div>
    </div>

    <div class="container">
        <!-- Fellowship Overview -->
        <section class="fellowship-overview section">
            <div class="overview-content">
                <h2>About the Fellowship</h2>
                <p class="lead">The NDV Law Fellowship is a prestigious program designed to nurture the next generation of legal scholars and practitioners committed to advancing civilizational law and policy in India.</p>
                
                <div class="fellowship-highlights">
                    <div class="highlight-item">
                        <h3>Duration</h3>
                        <p>12 months (extendable to 24 months)</p>
                    </div>
                    <div class="highlight-item">
                        <h3>Stipend</h3>
                        <p>Competitive monthly stipend</p>
                    </div>
                    <div class="highlight-item">
                        <h3>Location</h3>
                        <p>New Delhi with field work opportunities</p>
                    </div>
                    <div class="highlight-item">
                        <h3>Mentorship</h3>
                        <p>Guidance from leading legal scholars</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Fellowship Program Details -->
        <section class="program-details section">
            <h2 class="section-title">Program Structure</h2>
            <div class="program-content">
                <div class="program-phase">
                    <h3>Phase 1: Foundation (Months 1-3)</h3>
                    <ul>
                        <li>Orientation to civilizational law principles</li>
                        <li>Research methodology training</li>
                        <li>Introduction to NDV's research areas</li>
                        <li>Mentor assignment and project planning</li>
                    </ul>
                </div>
                
                <div class="program-phase">
                    <h3>Phase 2: Research & Practice (Months 4-9)</h3>
                    <ul>
                        <li>Independent research project execution</li>
                        <li>Field work and community engagement</li>
                        <li>Policy analysis and recommendations</li>
                        <li>Publication and presentation opportunities</li>
                    </ul>
                </div>
                
                <div class="program-phase">
                    <h3>Phase 3: Dissemination (Months 10-12)</h3>
                    <ul>
                        <li>Final research paper completion</li>
                        <li>Policy brief development</li>
                        <li>Conference presentations</li>
                        <li>Network building and career guidance</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Research Areas -->
        <section class="research-areas section">
            <h2 class="section-title">Research Focus Areas</h2>
            <div class="research-grid">
                <div class="research-area">
                    <h3>Constitutional Law & Civilizational Values</h3>
                    <p>Exploring how constitutional provisions can be interpreted to support civilizational values and traditional knowledge systems.</p>
                </div>
                <div class="research-area">
                    <h3>Cultural Heritage Protection</h3>
                    <p>Developing legal frameworks for protecting and promoting India's cultural heritage and traditional practices.</p>
                </div>
                <div class="research-area">
                    <h3>Dharma & Modern Legal Systems</h3>
                    <p>Bridging traditional Dharmic principles with contemporary legal frameworks and governance structures.</p>
                </div>
                <div class="research-area">
                    <h3>Policy Innovation</h3>
                    <p>Creating innovative policy solutions that address modern challenges while respecting civilizational values.</p>
                </div>
            </div>
        </section>

        <!-- Eligibility & Requirements -->
        <section class="eligibility-section section">
            <h2 class="section-title">Eligibility & Requirements</h2>
            <div class="eligibility-content">
                <div class="eligibility-criteria">
                    <h3>Eligibility Criteria</h3>
                    <ul>
                        <li>LL.B. or equivalent law degree from a recognized university</li>
                        <li>Strong academic record and research potential</li>
                        <li>Demonstrated interest in civilizational law and policy</li>
                        <li>Excellent written and verbal communication skills</li>
                        <li>Commitment to NDV's mission and values</li>
                        <li>Age limit: 35 years (relaxable for exceptional candidates)</li>
                    </ul>
                </div>
                
                <div class="application-requirements">
                    <h3>Application Requirements</h3>
                    <ul>
                        <li>Completed application form</li>
                        <li>Curriculum Vitae (CV)</li>
                        <li>Statement of Purpose (1000 words)</li>
                        <li>Research Proposal (2000 words)</li>
                        <li>Writing Sample (published or unpublished)</li>
                        <li>Two letters of recommendation</li>
                        <li>Academic transcripts</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Application Form -->
        <section class="application-form-section section">
            <h2 class="section-title">NDV Law Fellowship Application Form</h2>
            <div class="form-container">
                <form class="fellowship-application-form" action="#" method="post" enctype="multipart/form-data">
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h3>Personal Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name" class="form-label">First Name *</label>
                                <input type="text" id="first_name" name="first_name" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name" class="form-label">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" class="form-input" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" id="email" name="email" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" class="form-input" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="date_of_birth" class="form-label">Date of Birth *</label>
                                <input type="date" id="date_of_birth" name="date_of_birth" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="nationality" class="form-label">Nationality *</label>
                                <input type="text" id="nationality" name="nationality" class="form-input" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address" class="form-label">Current Address *</label>
                            <textarea id="address" name="address" class="form-textarea" rows="3" required></textarea>
                        </div>
                    </div>

                    <!-- Educational Background -->
                    <div class="form-section">
                        <h3>Educational Background</h3>
                        <div class="form-group">
                            <label for="law_degree" class="form-label">Law Degree Details *</label>
                            <input type="text" id="law_degree" name="law_degree" class="form-input" placeholder="e.g., LL.B. from XYZ University, 2020" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="graduation_year" class="form-label">Year of Graduation *</label>
                                <input type="number" id="graduation_year" name="graduation_year" class="form-input" min="1990" max="2025" required>
                            </div>
                            <div class="form-group">
                                <label for="cgpa_percentage" class="form-label">CGPA/Percentage *</label>
                                <input type="text" id="cgpa_percentage" name="cgpa_percentage" class="form-input" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="other_qualifications" class="form-label">Other Qualifications</label>
                            <textarea id="other_qualifications" name="other_qualifications" class="form-textarea" rows="3"></textarea>
                        </div>
                    </div>

                    <!-- Professional Experience -->
                    <div class="form-section">
                        <h3>Professional Experience</h3>
                        <div class="form-group">
                            <label for="current_position" class="form-label">Current Position/Organization</label>
                            <input type="text" id="current_position" name="current_position" class="form-input">
                        </div>
                        <div class="form-group">
                            <label for="work_experience" class="form-label">Work Experience (Years)</label>
                            <input type="number" id="work_experience" name="work_experience" class="form-input" min="0" max="20">
                        </div>
                        <div class="form-group">
                            <label for="relevant_experience" class="form-label">Relevant Experience in Law/Policy</label>
                            <textarea id="relevant_experience" name="relevant_experience" class="form-textarea" rows="4"></textarea>
                        </div>
                    </div>

                    <!-- Research Interest -->
                    <div class="form-section">
                        <h3>Research Interest & Proposal</h3>
                        <div class="form-group">
                            <label for="research_interest" class="form-label">Primary Research Interest *</label>
                            <select id="research_interest" name="research_interest" class="form-select" required>
                                <option value="">Select research area</option>
                                <option value="constitutional_law">Constitutional Law & Civilizational Values</option>
                                <option value="cultural_heritage">Cultural Heritage Protection</option>
                                <option value="dharma_legal_systems">Dharma & Modern Legal Systems</option>
                                <option value="policy_innovation">Policy Innovation</option>
                                <option value="other">Other (specify in proposal)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="research_proposal" class="form-label">Research Proposal (2000 words) *</label>
                            <textarea id="research_proposal" name="research_proposal" class="form-textarea" rows="10" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="statement_of_purpose" class="form-label">Statement of Purpose (1000 words) *</label>
                            <textarea id="statement_of_purpose" name="statement_of_purpose" class="form-textarea" rows="8" required></textarea>
                        </div>
                    </div>

                    <!-- Publications & Writing -->
                    <div class="form-section">
                        <h3>Publications & Writing Sample</h3>
                        <div class="form-group">
                            <label for="publications" class="form-label">Publications (if any)</label>
                            <textarea id="publications" name="publications" class="form-textarea" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="writing_sample" class="form-label">Writing Sample *</label>
                            <input type="file" id="writing_sample" name="writing_sample" class="form-input" accept=".pdf,.doc,.docx" required>
                            <small>Upload a published or unpublished writing sample (max 5MB)</small>
                        </div>
                    </div>

                    <!-- References -->
                    <div class="form-section">
                        <h3>References</h3>
                        <div class="reference-group">
                            <h4>Reference 1</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="ref1_name" class="form-label">Name *</label>
                                    <input type="text" id="ref1_name" name="ref1_name" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="ref1_position" class="form-label">Position/Title *</label>
                                    <input type="text" id="ref1_position" name="ref1_position" class="form-input" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="ref1_email" class="form-label">Email *</label>
                                    <input type="email" id="ref1_email" name="ref1_email" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="ref1_phone" class="form-label">Phone</label>
                                    <input type="tel" id="ref1_phone" name="ref1_phone" class="form-input">
                                </div>
                            </div>
                        </div>
                        
                        <div class="reference-group">
                            <h4>Reference 2</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="ref2_name" class="form-label">Name *</label>
                                    <input type="text" id="ref2_name" name="ref2_name" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="ref2_position" class="form-label">Position/Title *</label>
                                    <input type="text" id="ref2_position" name="ref2_position" class="form-input" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="ref2_email" class="form-label">Email *</label>
                                    <input type="email" id="ref2_email" name="ref2_email" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label for="ref2_phone" class="form-label">Phone</label>
                                    <input type="tel" id="ref2_phone" name="ref2_phone" class="form-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="form-section">
                        <h3>Additional Information</h3>
                        <div class="form-group">
                            <label for="additional_info" class="form-label">Any Additional Information</label>
                            <textarea id="additional_info" name="additional_info" class="form-textarea" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="cv_upload" class="form-label">Upload CV *</label>
                            <input type="file" id="cv_upload" name="cv_upload" class="form-input" accept=".pdf,.doc,.docx" required>
                            <small>Upload your detailed CV (max 5MB)</small>
                        </div>
                    </div>

                    <!-- Declaration -->
                    <div class="form-section">
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="declaration" required>
                                <span class="checkmark"></span>
                                I declare that all information provided in this application is true and accurate to the best of my knowledge. I understand that any false information may result in the rejection of my application.
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit Application</button>
                        <button type="reset" class="btn btn-secondary">Reset Form</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Mentorship Program -->
        <section class="mentorship-program-section section">
            <h2 class="section-title">NDV Mentorship Program</h2>
            <div class="mentorship-content">
                <p class="lead">In addition to the fellowship, NDV offers a mentorship program for early-career legal professionals and students interested in civilizational law.</p>
                
                <div class="mentorship-details">
                    <div class="mentorship-benefits">
                        <h3>Program Benefits</h3>
                        <ul>
                            <li>One-on-one mentorship with experienced legal scholars</li>
                            <li>Access to NDV's research resources and network</li>
                            <li>Opportunities to contribute to ongoing research projects</li>
                            <li>Career guidance and professional development</li>
                            <li>Publication and presentation opportunities</li>
                        </ul>
                    </div>
                    
                    <div class="mentorship-eligibility">
                        <h3>Eligibility</h3>
                        <ul>
                            <li>Law students (3rd year onwards) or recent graduates</li>
                            <li>Early-career legal professionals (0-3 years experience)</li>
                            <li>Demonstrated interest in civilizational law</li>
                            <li>Commitment to program duration (6-12 months)</li>
                        </ul>
                    </div>
                </div>
                
                <div class="mentorship-cta">
                    <a href="#mentorship-form" class="btn btn-primary">Apply for Mentorship Program</a>
                </div>
            </div>
        </section>

        <!-- Mentorship Application Form -->
        <section id="mentorship-form" class="mentorship-form-section section">
            <h2 class="section-title">NDV Mentorship Program Application Form</h2>
            <div class="form-container">
                <form class="mentorship-application-form" action="#" method="post" enctype="multipart/form-data">
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h3>Personal Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="mentor_first_name" class="form-label">First Name *</label>
                                <input type="text" id="mentor_first_name" name="mentor_first_name" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="mentor_last_name" class="form-label">Last Name *</label>
                                <input type="text" id="mentor_last_name" name="mentor_last_name" class="form-input" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="mentor_email" class="form-label">Email Address *</label>
                                <input type="email" id="mentor_email" name="mentor_email" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="mentor_phone" class="form-label">Phone Number *</label>
                                <input type="tel" id="mentor_phone" name="mentor_phone" class="form-input" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mentor_address" class="form-label">Current Address *</label>
                            <textarea id="mentor_address" name="mentor_address" class="form-textarea" rows="3" required></textarea>
                        </div>
                    </div>

                    <!-- Educational Background -->
                    <div class="form-section">
                        <h3>Educational Background</h3>
                        <div class="form-group">
                            <label for="mentor_education" class="form-label">Current Education/Qualification *</label>
                            <input type="text" id="mentor_education" name="mentor_education" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="mentor_institution" class="form-label">Institution/University *</label>
                            <input type="text" id="mentor_institution" name="mentor_institution" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="mentor_graduation_year" class="form-label">Expected/Actual Graduation Year</label>
                            <input type="number" id="mentor_graduation_year" name="mentor_graduation_year" class="form-input" min="2020" max="2030">
                        </div>
                    </div>

                    <!-- Professional Background -->
                    <div class="form-section">
                        <h3>Professional Background</h3>
                        <div class="form-group">
                            <label for="mentor_current_role" class="form-label">Current Role/Position</label>
                            <input type="text" id="mentor_current_role" name="mentor_current_role" class="form-input">
                        </div>
                        <div class="form-group">
                            <label for="mentor_experience" class="form-label">Years of Experience</label>
                            <input type="number" id="mentor_experience" name="mentor_experience" class="form-input" min="0" max="10">
                        </div>
                        <div class="form-group">
                            <label for="mentor_background" class="form-label">Professional Background</label>
                            <textarea id="mentor_background" name="mentor_background" class="form-textarea" rows="4"></textarea>
                        </div>
                    </div>

                    <!-- Interest & Goals -->
                    <div class="form-section">
                        <h3>Interest & Goals</h3>
                        <div class="form-group">
                            <label for="mentor_interest" class="form-label">Primary Interest Area *</label>
                            <select id="mentor_interest" name="mentor_interest" class="form-select" required>
                                <option value="">Select interest area</option>
                                <option value="constitutional_law">Constitutional Law & Civilizational Values</option>
                                <option value="cultural_heritage">Cultural Heritage Protection</option>
                                <option value="dharma_legal_systems">Dharma & Modern Legal Systems</option>
                                <option value="policy_innovation">Policy Innovation</option>
                                <option value="research_methodology">Research Methodology</option>
                                <option value="career_guidance">Career Guidance</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="mentor_goals" class="form-label">What do you hope to achieve through this mentorship? *</label>
                            <textarea id="mentor_goals" name="mentor_goals" class="form-textarea" rows="5" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="mentor_commitment" class="form-label">Program Duration Preference *</label>
                            <select id="mentor_commitment" name="mentor_commitment" class="form-select" required>
                                <option value="">Select duration</option>
                                <option value="6_months">6 months</option>
                                <option value="12_months">12 months</option>
                                <option value="flexible">Flexible</option>
                            </select>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="form-section">
                        <h3>Additional Information</h3>
                        <div class="form-group">
                            <label for="mentor_additional" class="form-label">Any Additional Information</label>
                            <textarea id="mentor_additional" name="mentor_additional" class="form-textarea" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="mentor_cv" class="form-label">Upload CV/Resume *</label>
                            <input type="file" id="mentor_cv" name="mentor_cv" class="form-input" accept=".pdf,.doc,.docx" required>
                            <small>Upload your CV/Resume (max 5MB)</small>
                        </div>
                    </div>

                    <!-- Declaration -->
                    <div class="form-section">
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="mentor_declaration" required>
                                <span class="checkmark"></span>
                                I declare that all information provided in this application is true and accurate. I am committed to actively participating in the mentorship program.
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit Mentorship Application</button>
                        <button type="reset" class="btn btn-secondary">Reset Form</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>
