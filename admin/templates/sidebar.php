<?php
// Get current page
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="admin-sidebar">
    <div class="sidebar-logo">
        <h2>Rivers State</h2>
        <p>Admin Dashboard</p>
    </div>
    
    <nav>
        <ul class="sidebar-menu">
            <li>
                <a href="<?php echo ADMIN_URL; ?>index.php" class="<?php echo ($current_page === 'index.php') ? 'active' : ''; ?>">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo ADMIN_URL; ?>projects.php" class="<?php echo (strpos($current_page, 'project') !== false) ? 'active' : ''; ?>">
                    <span class="icon">📁</span>
                    <span>Projects</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo ADMIN_URL; ?>news.php" class="<?php echo (strpos($current_page, 'news') !== false) ? 'active' : ''; ?>">
                    <span class="icon">📰</span>
                    <span>News & Media</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo ADMIN_URL; ?>ministries.php" class="<?php echo (strpos($current_page, 'ministries') !== false) ? 'active' : ''; ?>">
                    <span class="icon">🏛️</span>
                    <span>Ministries</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo ADMIN_URL; ?>executives.php" class="<?php echo (strpos($current_page, 'executiv') !== false) ? 'active' : ''; ?>">
                    <span class="icon">👔</span>
                    <span>Executives</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo ADMIN_URL; ?>media-gallery.php" class="<?php echo (strpos($current_page, 'media') !== false) ? 'active' : ''; ?>">
                    <span class="icon">🖼️</span>
                    <span>Media Gallery</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo ADMIN_URL; ?>pages.php" class="<?php echo (strpos($current_page, 'pages') !== false) ? 'active' : ''; ?>">
                    <span class="icon">📄</span>
                    <span>Pages</span>
                </a>
            </li>
            
            <li>
                <a href="<?php echo ADMIN_URL; ?>settings.php" class="<?php echo ($current_page === 'settings.php') ? 'active' : ''; ?>">
                    <span class="icon">⚙️</span>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>
