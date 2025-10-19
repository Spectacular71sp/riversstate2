# Admin Backend - Quick Start Guide

Welcome! This is a complete WordPress-style admin dashboard for managing the Rivers State Government website.

## 🚀 Quick Setup (5 Minutes)

### Step 1: Initialize Database
1. Visit: `http://localhost/admin/db-setup.php`
2. The script will create all tables and a default admin account

### Step 2: Login
1. Go to: `http://localhost/admin/login.php`
2. Use credentials:
   - **Username:** `admin`
   - **Password:** `admin123`

### Step 3: Change Password
1. Click your username in the top-right corner
2. Click "Change Password"
3. Enter a strong new password

## 📋 What You Can Manage

### ✅ Projects
- Add infrastructure, education, healthcare, security projects
- Upload project images
- Set start and completion dates
- Mark projects as featured
- Manage status (Draft, Active, Inactive)

### ✅ News & Media
- Create and publish news articles
- Add featured images
- Categorize articles (General, Governance, Projects, Events)
- Schedule publication dates
- Feature important articles

### ✅ Ministries
- Add government ministries
- Include minister information
- Upload minister photos
- Add contact details
- Manage office addresses

### ✅ Executives
- Add government officials and executives
- Include biographical information
- Upload official photos
- Add contact information
- Organize by position

### ✅ Media Gallery
- Upload photos and videos
- Organize by category
- Add descriptions
- Manage visibility

### ✅ Dynamic Pages
- Create custom pages (About, Contact, etc.)
- Add featured images
- Manage page content
- Use custom URLs (slugs)

### ✅ Site Settings
- Configure site title and description
- Update contact information
- Manage office address
- Store global settings

## 🔧 Admin Panel URLs

| Section | URL |
|---------|-----|
| Dashboard | `/admin/index.php` |
| Projects | `/admin/projects.php` |
| News | `/admin/news.php` |
| Ministries | `/admin/ministries.php` |
| Executives | `/admin/executives.php` |
| Media Gallery | `/admin/media-gallery.php` |
| Pages | `/admin/pages.php` |
| Settings | `/admin/settings.php` |
| Profile | `/admin/profile.php` |
| Change Password | `/admin/change-password.php` |
| Logout | `/admin/logout.php` |

## 🔌 API Integration with React

Your React frontend can fetch data from these endpoints:

```javascript
// Get all projects
fetch('/api/projects.php?request=')

// Get news articles
fetch('/api/news.php?request=&limit=10')

// Get ministries
fetch('/api/ministries.php?request=')

// Get executives
fetch('/api/executives.php?request=')

// Get media gallery
fetch('/api/media-gallery.php?request=')

// Get specific page
fetch('/api/pages.php?request=about')
```

See `API_DOCUMENTATION.md` for complete API documentation.

## 🔐 Security

1. ✅ Change default password immediately
2. ✅ Use strong passwords (min 8 characters recommended)
3. ✅ Regular database backups
4. ✅ Keep PHP updated
5. ✅ Use HTTPS in production
6. ✅ Monitor admin access logs

## 📁 File Structure

```
/admin/                    # Admin dashboard
  ├── login.php           # Login page
  ├── index.php           # Dashboard
  ├── projects.php        # Manage projects
  ├── news.php            # Manage news
  ├── ministries.php      # Manage ministries
  ├── executives.php      # Manage executives
  ├── media-gallery.php   # Manage media
  ├─��� pages.php           # Manage pages
  ├── settings.php        # Site settings
  ├── config.php          # Database config
  ├── db-setup.php        # Database setup
  ├── templates/          # Page templates
  ├── assets/             # CSS/JS
  └── uploads/            # User uploads

/api/                      # API endpoints
  ├── projects.php
  ├── news.php
  ├── ministries.php
  ├── executives.php
  ├── media-gallery.php
  └── pages.php

/uploads/                  # Upload storage
  ├── projects/
  ├── news/
  ├── ministries/
  ├── executives/
  ├── media/
  └── pages/
```

## 🐛 Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check credentials in `/admin/config.php`
- Ensure database name is correct

### File Upload Issues
- Check directory permissions (should be 755 or 777)
- Verify file size limits
- Use valid image formats (JPG, PNG, GIF)

### Login Issues
- Clear browser cookies
- Check admin status is 'active'
- Verify password is correct

### Blank Admin Pages
- Check PHP error logs
- Verify database connection
- Clear browser cache

## 📖 Documentation

- **Setup Guide:** See `ADMIN_SETUP_INSTRUCTIONS.md`
- **API Documentation:** See `API_DOCUMENTATION.md`
- **React Integration:** See `API_DOCUMENTATION.md` examples

## 🎯 Recommended Workflow

1. **First Login:**
   - Change your password
   - Update site settings
   - Add your contact information

2. **Add Content:**
   - Create government ministries
   - Add executive profiles
   - Create projects
   - Add news articles
   - Upload media

3. **Configure Frontend:**
   - Connect React to API endpoints
   - Test data display
   - Set up dynamic pages

4. **Maintain:**
   - Regular content updates
   - Database backups
   - Monitor user activity
   - Update security settings

## 💡 Tips

- **Use descriptive titles** for better organization
- **Upload high-quality images** (recommended 1600x900px minimum)
- **Keep descriptions concise** but informative
- **Test links** before publishing
- **Schedule news** for automatic publishing
- **Use featured flag** to highlight important items
- **Create pages** for static content (About, Services, Contact)

## 🆘 Support & Help

For common issues:
1. Check the troubleshooting section above
2. Review API documentation for integration
3. Verify file permissions on server
4. Check PHP error logs
5. Ensure MySQL is running

## 🔑 Default Credentials

**IMPORTANT:** Change these after first login!

- **Username:** admin
- **Password:** admin123

## 🚀 Next Steps

1. Complete the database setup
2. Login with default credentials
3. Change your password
4. Configure site settings
5. Start adding content
6. Test with your React frontend

Enjoy managing your Rivers State Government website!
