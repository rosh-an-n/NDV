/**
 * NDV Theme JavaScript
 * 
 * @package NDV_Theme
 */

(function($) {
    'use strict';

    // Document ready
    $(document).ready(function() {
        
        // Initialize all functions
        initMobileMenu();
        initSmoothScrolling();
        initFormValidation();
        initTabSwitching();
        initAnimations();
        initNewsletterForm();
        initFileUploads();
        
    });

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        $('.menu-toggle').on('click', function() {
            $(this).toggleClass('active');
            $('.main-navigation').toggleClass('active');
            $('body').toggleClass('menu-open');
        });

        // Close menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.main-navigation, .menu-toggle').length) {
                $('.menu-toggle').removeClass('active');
                $('.main-navigation').removeClass('active');
                $('body').removeClass('menu-open');
            }
        });

        // Close menu when clicking on a link
        $('.main-navigation a').on('click', function() {
            $('.menu-toggle').removeClass('active');
            $('.main-navigation').removeClass('active');
            $('body').removeClass('menu-open');
        });
    }

    /**
     * Smooth Scrolling for Anchor Links
     */
    function initSmoothScrolling() {
        $('a[href*="#"]:not([href="#"])').on('click', function() {
            if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 1000);
                    return false;
                }
            }
        });
    }

    /**
     * Form Validation
     */
    function initFormValidation() {
        // Real-time validation
        $('.form-input, .form-textarea, .form-select').on('blur', function() {
            validateField($(this));
        });

        // Form submission validation
        $('form').on('submit', function(e) {
            var isValid = true;
            var $form = $(this);
            
            // Validate all required fields
            $form.find('[required]').each(function() {
                if (!validateField($(this))) {
                    isValid = false;
                }
            });

            if (!isValid) {
                e.preventDefault();
                showNotification('Please fill in all required fields correctly.', 'error');
            }
        });
    }

    /**
     * Validate individual field
     */
    function validateField($field) {
        var value = $field.val().trim();
        var isValid = true;
        var errorMessage = '';

        // Remove existing error styling
        $field.removeClass('error');
        $field.siblings('.error-message').remove();

        // Check if required field is empty
        if ($field.prop('required') && !value) {
            isValid = false;
            errorMessage = 'This field is required.';
        }

        // Email validation
        if ($field.attr('type') === 'email' && value) {
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid email address.';
            }
        }

        // Phone validation
        if ($field.attr('type') === 'tel' && value) {
            var phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
            if (!phoneRegex.test(value.replace(/\s/g, ''))) {
                isValid = false;
                errorMessage = 'Please enter a valid phone number.';
            }
        }

        // URL validation
        if ($field.attr('type') === 'url' && value) {
            try {
                new URL(value);
            } catch (e) {
                isValid = false;
                errorMessage = 'Please enter a valid URL.';
            }
        }

        // Show error if invalid
        if (!isValid) {
            $field.addClass('error');
            $field.after('<span class="error-message">' + errorMessage + '</span>');
        }

        return isValid;
    }

    /**
     * Tab Switching
     */
    function initTabSwitching() {
        $('.tab-button').on('click', function() {
            var targetTab = $(this).data('tab');
            
            // Remove active class from all buttons and contents
            $('.tab-button').removeClass('active');
            $('.tab-content').removeClass('active');
            
            // Add active class to clicked button and corresponding content
            $(this).addClass('active');
            $('#' + targetTab).addClass('active');
        });
    }

    /**
     * Animations on Scroll
     */
    function initAnimations() {
        // Fade in animation for cards
        $(window).on('scroll', function() {
            $('.card, .stat-item, .publication-card').each(function() {
                var elementTop = $(this).offset().top;
                var elementBottom = elementTop + $(this).outerHeight();
                var viewportTop = $(window).scrollTop();
                var viewportBottom = viewportTop + $(window).height();

                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $(this).addClass('fade-in-up');
                }
            });
        });
    }

    /**
     * Newsletter Form
     */
    function initNewsletterForm() {
        $('.newsletter-form').on('submit', function(e) {
            e.preventDefault();
            
            var email = $(this).find('input[name="newsletter_email"]').val();
            
            if (!email) {
                showNotification('Please enter your email address.', 'error');
                return;
            }

            // Simulate form submission
            var $button = $(this).find('button[type="submit"]');
            var originalText = $button.text();
            
            $button.text('Subscribing...').prop('disabled', true);
            
            setTimeout(function() {
                $button.text(originalText).prop('disabled', false);
                showNotification('Thank you for subscribing to our newsletter!', 'success');
                $('.newsletter-form')[0].reset();
            }, 2000);
        });
    }

    /**
     * File Upload Handling
     */
    function initFileUploads() {
        $('input[type="file"]').on('change', function() {
            var file = this.files[0];
            var $input = $(this);
            var maxSize = 5 * 1024 * 1024; // 5MB
            
            if (file && file.size > maxSize) {
                showNotification('File size must be less than 5MB.', 'error');
                $input.val('');
                return;
            }

            // Show file name
            if (file) {
                var fileName = file.name;
                var $label = $input.siblings('label');
                if ($label.length) {
                    $label.append('<span class="file-name">Selected: ' + fileName + '</span>');
                }
            }
        });
    }

    /**
     * Show notification
     */
    function showNotification(message, type) {
        var $notification = $('<div class="notification notification-' + type + '">' + message + '</div>');
        
        $('body').append($notification);
        
        setTimeout(function() {
            $notification.addClass('show');
        }, 100);
        
        setTimeout(function() {
            $notification.removeClass('show');
            setTimeout(function() {
                $notification.remove();
            }, 300);
        }, 5000);
    }

    /**
     * Header scroll effect
     */
    $(window).on('scroll', function() {
        var scrollTop = $(window).scrollTop();
        
        if (scrollTop > 100) {
            $('.site-header').addClass('scrolled');
        } else {
            $('.site-header').removeClass('scrolled');
        }
    });

    /**
     * Back to top button
     */
    function initBackToTop() {
        // Create back to top button
        $('body').append('<button id="back-to-top" class="back-to-top" aria-label="Back to top"><span>↑</span></button>');
        
        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 300) {
                $('#back-to-top').addClass('show');
            } else {
                $('#back-to-top').removeClass('show');
            }
        });
        
        $('#back-to-top').on('click', function() {
            $('html, body').animate({
                scrollTop: 0
            }, 800);
        });
    }

    // Initialize back to top
    initBackToTop();

    /**
     * Lazy loading for images
     */
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }

    // Initialize lazy loading
    initLazyLoading();

    /**
     * Search functionality
     */
    function initSearch() {
        $('.search-form').on('submit', function(e) {
            var query = $(this).find('input[name="s"]').val().trim();
            
            if (!query) {
                e.preventDefault();
                showNotification('Please enter a search term.', 'error');
            }
        });
    }

    // Initialize search
    initSearch();

    /**
     * Accordion functionality
     */
    function initAccordion() {
        $('.accordion-header').on('click', function() {
            var $accordion = $(this).parent();
            var $content = $accordion.find('.accordion-content');
            
            // Close other accordions
            $('.accordion').not($accordion).removeClass('active');
            $('.accordion-content').not($content).slideUp();
            
            // Toggle current accordion
            $accordion.toggleClass('active');
            $content.slideToggle();
        });
    }

    // Initialize accordion
    initAccordion();

    /**
     * Modal functionality
     */
    function initModal() {
        // Open modal
        $('[data-modal]').on('click', function(e) {
            e.preventDefault();
            var modalId = $(this).data('modal');
            $('#' + modalId).addClass('show');
            $('body').addClass('modal-open');
        });

        // Close modal
        $('.modal-close, .modal-overlay').on('click', function() {
            $('.modal').removeClass('show');
            $('body').removeClass('modal-open');
        });

        // Close modal with escape key
        $(document).on('keydown', function(e) {
            if (e.keyCode === 27) { // Escape key
                $('.modal').removeClass('show');
                $('body').removeClass('modal-open');
            }
        });
    }

    // Initialize modal
    initModal();

})(jQuery);

// Additional CSS for JavaScript functionality
var additionalCSS = `
<style>
/* Mobile Menu Styles */
.menu-toggle {
    display: none;
    flex-direction: column;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0.5rem;
}

.menu-toggle span {
    display: block;
    width: 25px;
    height: 3px;
    background: var(--soft-black);
    margin: 3px 0;
    transition: var(--transition);
}

.menu-toggle.active span:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
}

.menu-toggle.active span:nth-child(2) {
    opacity: 0;
}

.menu-toggle.active span:nth-child(3) {
    transform: rotate(-45deg) translate(7px, -6px);
}

@media (max-width: 768px) {
    .menu-toggle {
        display: flex;
    }
    
    .main-navigation {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: var(--white);
        box-shadow: var(--box-shadow);
        transform: translateY(-100%);
        opacity: 0;
        visibility: hidden;
        transition: var(--transition);
    }
    
    .main-navigation.active {
        transform: translateY(0);
        opacity: 1;
        visibility: visible;
    }
    
    .main-navigation ul {
        flex-direction: column;
        padding: 1rem;
    }
    
    .main-navigation a {
        display: block;
        padding: 1rem;
        border-bottom: 1px solid var(--light-gray);
    }
}

/* Form Validation Styles */
.form-input.error,
.form-textarea.error,
.form-select.error {
    border-color: #e74c3c;
    box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
}

.error-message {
    display: block;
    color: #e74c3c;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

/* Notification Styles */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 1rem 1.5rem;
    border-radius: var(--border-radius);
    color: white;
    font-weight: 500;
    z-index: 10000;
    transform: translateX(100%);
    transition: var(--transition);
    max-width: 400px;
}

.notification.show {
    transform: translateX(0);
}

.notification-success {
    background: #27ae60;
}

.notification-error {
    background: #e74c3c;
}

/* Back to Top Button */
.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: var(--primary-gold);
    color: var(--soft-black);
    border: none;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.2rem;
    font-weight: bold;
    opacity: 0;
    visibility: hidden;
    transition: var(--transition);
    z-index: 1000;
}

.back-to-top.show {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    background: var(--soft-black);
    color: var(--white);
    transform: translateY(-3px);
}

/* Header Scroll Effect */
.site-header.scrolled {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
}

/* Accordion Styles */
.accordion-header {
    cursor: pointer;
    padding: 1rem;
    background: var(--light-gold);
    border-radius: var(--border-radius);
    margin-bottom: 0.5rem;
    transition: var(--transition);
}

.accordion-header:hover {
    background: var(--primary-gold);
    color: var(--soft-black);
}

.accordion-content {
    display: none;
    padding: 1rem;
    background: var(--white);
    border-radius: var(--border-radius);
    margin-bottom: 1rem;
}

.accordion.active .accordion-header {
    background: var(--primary-gold);
    color: var(--soft-black);
}

/* Modal Styles */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: var(--transition);
    z-index: 10000;
}

.modal.show {
    opacity: 1;
    visibility: visible;
}

.modal-content {
    background: var(--white);
    padding: 2rem;
    border-radius: var(--border-radius);
    max-width: 500px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
    position: relative;
}

.modal-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: var(--dark-gray);
}

.modal-close:hover {
    color: var(--soft-black);
}

/* Lazy Loading */
img.lazy {
    opacity: 0;
    transition: opacity 0.3s;
}

img.lazy.loaded {
    opacity: 1;
}

/* File Upload Styles */
.file-name {
    display: block;
    font-size: 0.875rem;
    color: var(--primary-gold);
    margin-top: 0.25rem;
}

/* Body Modal Open */
body.modal-open {
    overflow: hidden;
}

body.menu-open {
    overflow: hidden;
}
</style>
`;

// Inject additional CSS
document.head.insertAdjacentHTML('beforeend', additionalCSS);
