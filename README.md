# NDV WordPress Website

A complete, production-ready WordPress website for National Development Volunteers (NDV) - a legal-policy think tank dedicated to restoring Bharat's civilizational, legal, and cultural sovereignty.

## 🎯 Project Overview

This WordPress website features a professional, elegant design with warm yellow-gold accents on a cream/neutral background, embodying a legal-firm aesthetic with heritage undertones. The site is fully responsive and optimized for performance.

## 🏗️ Site Structure

### Pages Created:
1. **Home Page** (`front-page.php`) - Dynamic homepage with all required sections
2. **About Us** (`page-about.php`) - Organization information and team details
3. **Publications** (`page-publications.php`) - Research papers, policy briefs, and books
4. **Initiatives** (`page-initiatives.php`) - DHZ and other policy initiatives
5. **Law Fellowship** (`page-law-fellowship.php`) - Fellowship and mentorship applications
6. **Vidhibodh Journal** (`page-vidhibodh-journal.php`) - Academic journal information
7. **Contact Us** (`page-contact.php`) - Contact forms and information

### Custom Post Types:
- **Publications** - Research papers, policy briefs, articles
- **Events** - Conferences, workshops, book launches
- **Initiatives** - Policy programs and projects

## 🎨 Design Features

### Color Scheme:
- **Primary Gold**: #D4AF37
- **Light Gold**: #F4E4BC
- **Cream**: #FDF6E3
- **Ivory**: #FFFEF7
- **Soft Black**: #2C2C2C

### Typography:
- **Headings**: Playfair Display (serif)
- **Body Text**: Inter (sans-serif)

### Key Design Elements:
- Elegant card layouts with hover animations
- Professional form designs
- Responsive grid systems
- Subtle shadows and rounded corners
- Gold accent highlights

## 🚀 Installation & Setup

### Prerequisites:
- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher
- Web server (Apache/Nginx)

### Installation Steps:

1. **Upload Theme Files**
   ```bash
   # Copy the entire ndv-theme folder to:
   /wp-content/themes/ndv-theme/
   ```

2. **Activate Theme**
   - Go to WordPress Admin → Appearance → Themes
   - Activate "NDV Theme"

3. **Configure Database**
   - Update `wp-config.php` with your database credentials
   - Import any sample data if provided

4. **Set Up Pages**
   - Create pages with the following slugs:
     - `about` (About Us)
     - `publications` (Publications)
     - `initiatives` (Initiatives)
     - `law-fellowship` (Law Fellowship)
     - `vidhibodh-journal` (Vidhibodh Journal)
     - `contact` (Contact Us)

5. **Configure Menus**
   - Go to Appearance → Menus
   - Create Primary Menu with: Home, About, Publications, Initiatives, Fellowship, Journal, Contact
   - Create Footer Menu with quick links

6. **Customize Settings**
   - Go to Appearance → Customize
   - Configure hero section text
   - Set contact email addresses
   - Upload logo

## 📝 Content Guidelines

### Placeholder Content:
The site includes placeholder text marked with brackets like `[Insert content here]`. Replace these with actual content:

- **About NDV**: Add organization history, mission, and team information
- **Publications**: Add actual research papers and policy documents
- **Events**: Add upcoming and past events
- **Team Members**: Add photos and bios of team members
- **Contact Information**: Update with real addresses and phone numbers

### Content Structure:
- Use clear, professional language appropriate for a legal think tank
- Maintain consistent tone across all pages
- Include relevant legal and policy terminology
- Ensure all content aligns with NDV's mission

## 🔧 Customization

### Theme Customizer Options:
- Hero section title and subtitle
- Contact email addresses
- Logo upload
- Color scheme adjustments

### Custom Fields:
- Publication details (author, date, download URL)
- Event details (date, time, location, registration URL)
- Initiative information

### Form Configuration:
- Fellowship application form
- Mentorship program form
- Contact and partnership forms
- Newsletter subscription

## 📱 Responsive Design

The website is fully responsive and optimized for:
- **Desktop**: 1200px and above
- **Tablet**: 768px - 1199px
- **Mobile**: 320px - 767px

### Mobile Features:
- Collapsible navigation menu
- Touch-friendly buttons and forms
- Optimized typography scaling
- Swipe-friendly carousels

## 🎯 SEO & Performance

### SEO Features:
- Semantic HTML structure
- Proper heading hierarchy
- Meta descriptions and titles
- Schema markup ready
- Fast loading times

### Performance Optimizations:
- Optimized CSS and JavaScript
- Image optimization ready
- Caching compatible
- Minimal external dependencies

## 🔒 Security Features

- Sanitized form inputs
- CSRF protection
- Secure file uploads
- WordPress security best practices
- Regular security updates

## 📊 Analytics & Tracking

Ready for integration with:
- Google Analytics
- Google Tag Manager
- Facebook Pixel
- Other tracking services

## 🛠️ Maintenance

### Regular Updates:
- WordPress core updates
- Theme updates
- Plugin updates
- Content updates
- Security patches

### Backup Strategy:
- Regular database backups
- File system backups
- Staging environment for testing

## 📞 Support & Documentation

### File Structure:
```
ndv-theme/
├── style.css (main stylesheet)
├── functions.php (theme functions)
├── index.php (main template)
├── front-page.php (homepage)
├── page-*.php (page templates)
├── single.php (single post)
├── archive.php (archive pages)
├── 404.php (error page)
├── header.php (site header)
├── footer.php (site footer)
├── sidebar.php (sidebar)
├── searchform.php (search form)
├── css/
│   └── page-styles.css (page-specific styles)
└── js/
    └── main.js (JavaScript functionality)
```

### Key Functions:
- Custom post types registration
- Theme customization options
- Form handling
- Security enhancements
- Performance optimizations

## 🎉 Launch Checklist

- [ ] All placeholder content replaced
- [ ] Contact information updated
- [ ] Forms tested and working
- [ ] Images optimized and uploaded
- [ ] SEO settings configured
- [ ] Analytics tracking installed
- [ ] Backup system in place
- [ ] SSL certificate installed
- [ ] Performance testing completed
- [ ] Mobile responsiveness verified


---

**Built for National Development Volunteers**

*Restoring Bharat's Civilizational, Legal, and Cultural Sovereignty*
