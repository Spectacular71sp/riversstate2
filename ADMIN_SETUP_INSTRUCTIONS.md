# Rivers State Government - Admin Backend Setup Instructions

This admin backend allows you to easily manage all sections of the Rivers State Government website.

## Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- A local development environment or shared hosting with PHP/MySQL support

## Installation Steps

### 1. Set Up Local MySQL Database

#### On Windows:
```bash
# Install MySQL if not already installed
# Download from: https://dev.mysql.com/downloads/mysql/

# Open MySQL Command Prompt or MySQL Shell
mysql -u root -p

# Then run:
CREATE DATABASE rivers_state_portal;
CREATE USER 'root'@'localhost' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON rivers_state_portal.* TO 'root'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### On macOS:
```bash
# Using Homebrew
brew install mysql
brew services start mysql
mysql -u root
# Then run the above SQL commands
```

#### On Linux:
```bash
sudo apt-get install mysql-server
sudo mysql -u root
# Then run the above SQL commands
```

### 2. Initialize Database Schema

1. Access the admin folder in your browser:
   ```
   http://localhost/admin/db-setup.php
   ```

2. The script will:
   - Create the database (if not exists)
   - Create all necessary tables
   - Create a default admin user
   - Save default settings

### 3. Access the Admin Dashboard

1. Navigate to: `http://localhost/admin/login.php`
2. Login with default credentials:
   - **Username:** `admin`
   - **Password:** `admin123`

3. **IMPORTANT:** Change the default password immediately
   - Click your username in the top-right corner
   - Select "Change Password"
   - Enter a strong new password

## Admin Dashboard Features

### Sections You Can Manage:

#### 1. **Projects** (`/admin/projects.php`)
   - Add, edit, delete projects
   - Organize by category (Infrastructure, Education, Healthcare, Security)
   - Set featured projects
   - Upload project images
   - Set project status (Draft, Active, Inactive)

#### 2. **News & Media** (`/admin/news.php`)
   - Create and publish news articles
   - Add featured images
   - Categorize articles
   - Schedule publication dates
   - Mark articles as featured

#### 3. **Ministries** (`/admin/ministries.php`)
   - Manage government ministries
   - Add minister information
   - Upload minister photos
   - Add contact details
   - List office addresses

#### 4. **Executives** (`/admin/executives.php`)
   - Manage government officials
   - Add biographical information
   - Upload executive photos
   - Add contact information

#### 5. **Media Gallery** (`/admin/media-gallery.php`)
   - Upload photos and images
   - Organize media by category
   - Add descriptions
   - Manage visibility

#### 6. **Pages** (`/admin/pages.php`)
   - Create dynamic pages (About, Contact, etc.)
   - Use custom slugs for URLs
   - Add featured images
   - Manage page content

#### 7. **Settings** (`/admin/settings.php`)
   - Configure site title and description
   - Update contact information
   - Manage office address
   - Store global site settings

## Database Schema

### Tables Created:

- **admins** - Admin user accounts
- **projects** - Project listings
- **news** - News articles
- **ministries** - Government ministries
- **executives** - Government officials
- **media_gallery** - Photo/media gallery
- **pages** - Dynamic pages
- **site_settings** - Global site configuration

## File Organization

```
/admin/
├── config.php              # Database connection & configuration
├── db-setup.php            # Database initialization
├── login.php               # Admin login
├── index.php               # Dashboard
├── projects.php            # Projects management
├── add-project.php         # Add/edit project form
├── news.php                # News management
├── add-news.php            # Add/edit news form
├── ministries.php          # Ministries management
├── add-ministry.php        # Add/edit ministry form
├── executives.php          # Executives management
├── add-executive.php       # Add/edit executive form
├── media-gallery.php       # Media gallery management
├── add-media.php           # Add/edit media form
├── pages.php               # Pages management
├── edit-page.php           # Add/edit page form
├── profile.php             # Admin profile
├── change-password.php     # Change password
├── logout.php              # Logout handler
├── templates/
│   ├── header.php          # Page header template
│   ├── sidebar.php         # Navigation sidebar
│   ├── topbar.php          # Top navigation bar
│   └── footer.php          # Page footer
├── assets/
│   └── style.css           # Admin dashboard styles
└── uploads/                # File storage
    ├── projects/           # Project images
    ├── news/               # News images
    ├── ministries/         # Ministry images
    ├── executives/         # Executive photos
    ├── media/              # Gallery media
    └── pages/              # Page images

/api/
├── projects.php            # Projects API endpoint
├── news.php                # News API endpoint
├── ministries.php          # Ministries API endpoint
├── executives.php          # Executives API endpoint
├── media-gallery.php       # Media gallery API endpoint
└── pages.php               # Pages API endpoint
```

## API Endpoints

The React frontend can consume data from these API endpoints:

### Projects
```
GET /api/projects.php?request=
GET /api/projects.php?request=123  (specific project)
GET /api/projects.php?request=&category=infrastructure
GET /api/projects.php?request=&featured=1
```

### News
```
GET /api/news.php?request=
GET /api/news.php?request=123  (specific article)
GET /api/news.php?request=&category=general
GET /api/news.php?request=&featured=1
GET /api/news.php?request=&limit=10
```

### Ministries
```
GET /api/ministries.php?request=
GET /api/ministries.php?request=123  (specific ministry)
```

### Executives
```
GET /api/executives.php?request=
GET /api/executives.php?request=123  (specific executive)
```

### Media Gallery
```
GET /api/media-gallery.php?request=
GET /api/media-gallery.php?request=&category=projects
```

### Pages
```
GET /api/pages.php?request=
GET /api/pages.php?request=about  (by slug)
```

## File Upload

All file uploads are stored in the `/uploads/` directory. Ensure this directory exists and has write permissions:

```bash
chmod 755 uploads/
chmod 755 uploads/projects/
chmod 755 uploads/news/
chmod 755 uploads/ministries/
chmod 755 uploads/executives/
chmod 755 uploads/media/
chmod 755 uploads/pages/
```

## Security Notes

1. **Change default password** immediately after setup
2. **Backup database** regularly
3. **Keep PHP updated** to the latest version
4. **Use HTTPS** in production
5. **Restrict admin access** by IP if possible
6. **Set strong passwords** for all admin accounts
7. **Monitor file uploads** for malicious content

## Database Backup

Create regular backups of your MySQL database:

```bash
# Backup
mysqldump -u root -p rivers_state_portal > backup.sql

# Restore
mysql -u root -p rivers_state_portal < backup.sql
```

## Troubleshooting

### Connection Error
- Verify MySQL is running
- Check database credentials in `admin/config.php`
- Ensure database name is correct

### File Upload Issues
- Check directory permissions (should be 755 or 777)
- Verify file size limits in PHP settings
- Ensure valid image formats are being uploaded

### Login Issues
- Clear browser cookies
- Check admin status in database (should be 'active')
- Verify password is correct

## Support

For issues with the admin backend, check:
1. PHP error logs
2. MySQL error logs
3. Browser console for JavaScript errors
4. File permissions on upload directories

## Next Steps

1. Complete setup using the database initialization script
2. Login with default credentials
3. Change the admin password
4. Configure site settings
5. Start adding content (Projects, News, Ministries, etc.)
6. Connect your React frontend to the API endpoints
7. Test all functionality

Enjoy managing your Rivers State Government website!
