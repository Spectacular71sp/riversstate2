<?php
$admin = getAdminInfo();
?>

<div class="admin-topbar">
    <div style="font-size: 18px; font-weight: 600; color: #2c3e50;">
        <?php
            $page_titles = [
                'index.php' => 'Dashboard',
                'projects.php' => 'Projects',
                'add-project.php' => 'Add Project',
                'edit-project.php' => 'Edit Project',
                'news.php' => 'News & Media',
                'add-news.php' => 'Add News',
                'edit-news.php' => 'Edit News',
                'ministries.php' => 'Ministries',
                'add-ministry.php' => 'Add Ministry',
                'edit-ministry.php' => 'Edit Ministry',
                'executives.php' => 'Executives',
                'add-executive.php' => 'Add Executive',
                'edit-executive.php' => 'Edit Executive',
                'media-gallery.php' => 'Media Gallery',
                'add-media.php' => 'Add Media',
                'pages.php' => 'Pages',
                'edit-page.php' => 'Edit Page',
                'settings.php' => 'Settings',
                'login.php' => 'Login'
            ];
            
            $current = basename($_SERVER['PHP_SELF']);
            echo isset($page_titles[$current]) ? $page_titles[$current] : 'Admin';
        ?>
    </div>
    
    <div class="topbar-user">
        <span style="color: #666; font-size: 14px;">
            <?php echo htmlspecialchars($admin['username']); ?>
        </span>
        
        <div class="user-menu">
            <button class="user-menu-toggle" onclick="toggleUserMenu()">▼</button>
            <div class="user-dropdown" id="userDropdown">
                <a href="<?php echo ADMIN_URL; ?>profile.php">Profile</a>
                <a href="<?php echo ADMIN_URL; ?>change-password.php">Change Password</a>
                <a href="<?php echo SITE_URL; ?>" target="_blank">View Site</a>
                <a href="<?php echo ADMIN_URL; ?>logout.php" style="color: #e74c3c;">Logout</a>
            </div>
        </div>
    </div>
</div>

<script>
function toggleUserMenu() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('active');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const userMenu = document.querySelector('.user-menu');
    const dropdown = document.getElementById('userDropdown');
    if (userMenu && !userMenu.contains(event.target)) {
        dropdown.classList.remove('active');
    }
});
</script>
