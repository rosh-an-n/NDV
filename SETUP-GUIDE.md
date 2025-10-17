# NDV WordPress Website Setup Guide

## 🚀 Quick Start Guide

### Step 1: WordPress Installation
1. Download and install WordPress 5.0+ on your server
2. Create a MySQL database for the website
3. Configure `wp-config.php` with your database credentials

### Step 2: Theme Installation
1. Upload the `ndv-theme` folder to `/wp-content/themes/`
2. Activate the theme in WordPress Admin → Appearance → Themes

### Step 3: Page Setup
Create the following pages in WordPress Admin → Pages → Add New:

#### Required Pages:
1. **Home** (set as front page)
   - Title: "Home"
   - Slug: "home" (or leave empty for front page)

2. **About Us**
   - Title: "About NDV"
   - Slug: "about"
   - Template: "About Us Page"

3. **Publications**
   - Title: "Publications"
   - Slug: "publications"
   - Template: "Publications Page"

4. **Initiatives**
   - Title: "Our Initiatives"
   - Slug: "initiatives"
   - Template: "Initiatives Page"

5. **Law Fellowship**
   - Title: "NDV Law Fellowship"
   - Slug: "law-fellowship"
   - Template: "Law Fellowship Page"

6. **Vidhibodh Journal**
   - Title: "Vidhibodh: Journal of Dharm and Law"
   - Slug: "vidhibodh-journal"
   - Template: "Vidhibodh Journal Page"

7. **Contact Us**
   - Title: "Contact Us"
   - Slug: "contact"
   - Template: "Contact Us Page"

### Step 4: Menu Configuration
1. Go to Appearance → Menus
2. Create a new menu called "Primary Menu"
3. Add the following pages to the menu:
   - Home
   - About NDV
   - Publications
   - Initiatives
   - Law Fellowship
   - Vidhibodh Journal
   - Contact Us
4. Assign the menu to "Primary Menu" location

### Step 5: Customization
1. Go to Appearance → Customize
2. Configure the following settings:

#### Site Identity:
- Upload your logo
- Set site title: "National Development Volunteers"
- Set tagline: "Restoring Bharat's Civilizational, Legal, and Cultural Sovereignty"

#### NDV Settings:
- **Hero Section**:
  - Title: "Restoring Bharat's Civilizational, Legal, and Cultural Sovereignty."
  - Subtitle: "National Development Volunteers - A legal-policy think tank dedicated to preserving and promoting India's civilizational heritage through law and policy."

- **Contact Information**:
  - Collaboration Email: "collaborate@ndv.in"
  - Media Email: "media@ndv.in"
  - Response Email: "response@ndv.in"

### Step 6: Content Population

#### Replace Placeholder Content:
1. **About Page**: Replace `[Insert paragraph from About NDV here]` with actual content
2. **Team Section**: Add real team member photos and bios
3. **Publications**: Add actual research papers and policy documents
4. **Events**: Add real events and their details
5. **Contact Information**: Update with real addresses and phone numbers

#### Add Sample Content:
1. Create sample publications using the "Publications" post type
2. Add sample events using the "Events" post type
3. Create sample initiatives using the "Initiatives" post type

### Step 7: Form Configuration

#### Install Form Plugin (Recommended):
1. Install "Forminator" or "WPForms" plugin
2. Create forms for:
   - Fellowship Application
   - Mentorship Program Application
   - Contact/Partnership Form
   - Newsletter Subscription

#### Form Integration:
- Replace form action URLs in the templates with actual form shortcodes
- Configure email notifications
- Set up form validation

### Step 8: Media Setup

#### Upload Images:
1. **Logo**: Upload NDV logo to Media Library
2. **Hero Images**: Add background images for hero sections
3. **Team Photos**: Upload team member photos
4. **Publication Covers**: Add book and paper cover images
5. **Event Images**: Upload event photos

#### Image Optimization:
- Use WebP format when possible
- Optimize images for web (compress without losing quality)
- Use appropriate image sizes for different sections

### Step 9: SEO Configuration

#### Install SEO Plugin:
1. Install "Yoast SEO" or "RankMath" plugin
2. Configure basic SEO settings
3. Add meta descriptions for all pages
4. Set up XML sitemap

#### SEO Settings:
- Set focus keywords for each page
- Configure social media sharing
- Set up Google Analytics integration

### Step 10: Performance Optimization

#### Caching:
1. Install caching plugin (WP Rocket, W3 Total Cache, or WP Super Cache)
2. Configure caching settings
3. Enable GZIP compression

#### CDN Setup:
1. Consider using a CDN service (Cloudflare, MaxCDN)
2. Configure CDN for static assets

### Step 11: Security Setup

#### Security Plugin:
1. Install security plugin (Wordfence, Sucuri, or iThemes Security)
2. Configure firewall settings
3. Set up malware scanning

#### Basic Security:
- Change default admin username
- Use strong passwords
- Enable two-factor authentication
- Regular security updates

### Step 12: Testing

#### Functionality Testing:
- [ ] All pages load correctly
- [ ] Forms submit successfully
- [ ] Navigation works properly
- [ ] Mobile responsiveness verified
- [ ] Cross-browser compatibility tested

#### Content Testing:
- [ ] All placeholder content replaced
- [ ] Images display correctly
- [ ] Links work properly
- [ ] Contact information accurate

### Step 13: Launch Preparation

#### Pre-Launch Checklist:
- [ ] SSL certificate installed
- [ ] Backup system configured
- [ ] Analytics tracking installed
- [ ] Search console configured
- [ ] Social media integration
- [ ] Newsletter signup working
- [ ] Contact forms tested

#### Launch Steps:
1. Point domain to new server
2. Update DNS settings
3. Test live site thoroughly
4. Submit sitemap to search engines
5. Announce launch on social media

## 🔧 Troubleshooting

### Common Issues:

#### Theme Not Activating:
- Check file permissions (755 for folders, 644 for files)
- Ensure all theme files are uploaded correctly
- Check for PHP errors in error logs

#### Pages Not Displaying:
- Verify page templates are assigned correctly
- Check if pages are published (not draft)
- Ensure menu is assigned to correct location

#### Forms Not Working:
- Install and configure form plugin
- Check form action URLs
- Verify email settings in WordPress

#### Styling Issues:
- Clear any caching
- Check for plugin conflicts
- Verify CSS files are loading

### Support Resources:
- WordPress Codex: https://codex.wordpress.org/
- Theme documentation
- Plugin documentation
- WordPress support forums

## 📞 Getting Help

If you encounter issues during setup:
1. Check the troubleshooting section above
2. Review WordPress and plugin documentation
3. Contact your hosting provider for server-related issues
4. Reach out to the development team for theme-specific problems

---

**Note**: This setup guide assumes basic familiarity with WordPress. If you're new to WordPress, consider hiring a developer or taking a WordPress course before attempting the setup.
