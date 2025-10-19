<?php
require_once 'config.php';
requireLogin();

$admin = getAdminInfo();

// Get statistics
$projects = $conn->query("SELECT COUNT(*) as total FROM projects WHERE status = 'active'");
$projects_count = $projects->fetch_assoc()['total'];

$news = $conn->query("SELECT COUNT(*) as total FROM news WHERE status = 'active'");
$news_count = $news->fetch_assoc()['total'];

$ministries = $conn->query("SELECT COUNT(*) as total FROM ministries WHERE status = 'active'");
$ministries_count = $ministries->fetch_assoc()['total'];

$executives = $conn->query("SELECT COUNT(*) as total FROM executives WHERE status = 'active'");
$executives_count = $executives->fetch_assoc()['total'];

// Get recent items
$recent_projects = $conn->query("SELECT id, title, status, created_at FROM projects ORDER BY created_at DESC LIMIT 5");
$recent_news = $conn->query("SELECT id, title, status, created_at FROM news ORDER BY created_at DESC LIMIT 5");
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1>Dashboard</h1>
                <p>Welcome, <?php echo htmlspecialchars($admin['username']); ?>! Here's an overview of your site.</p>
            </div>
            
            <!-- Statistics -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card" style="border-top: 4px solid #0b6b53;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <p style="color: #7f8c8d; margin: 0 0 5px 0; font-size: 12px;">ACTIVE PROJECTS</p>
                            <p style="font-size: 32px; font-weight: bold; margin: 0; color: #0b6b53;"><?php echo $projects_count; ?></p>
                        </div>
                        <div style="font-size: 40px; color: #ecf0f1;">📁</div>
                    </div>
                </div>
                
                <div class="card" style="border-top: 4px solid #3498db;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <p style="color: #7f8c8d; margin: 0 0 5px 0; font-size: 12px;">ACTIVE NEWS</p>
                            <p style="font-size: 32px; font-weight: bold; margin: 0; color: #3498db;"><?php echo $news_count; ?></p>
                        </div>
                        <div style="font-size: 40px; color: #ecf0f1;">📰</div>
                    </div>
                </div>
                
                <div class="card" style="border-top: 4px solid #e74c3c;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <p style="color: #7f8c8d; margin: 0 0 5px 0; font-size: 12px;">MINISTRIES</p>
                            <p style="font-size: 32px; font-weight: bold; margin: 0; color: #e74c3c;"><?php echo $ministries_count; ?></p>
                        </div>
                        <div style="font-size: 40px; color: #ecf0f1;">🏛️</div>
                    </div>
                </div>
                
                <div class="card" style="border-top: 4px solid #f39c12;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <p style="color: #7f8c8d; margin: 0 0 5px 0; font-size: 12px;">EXECUTIVES</p>
                            <p style="font-size: 32px; font-weight: bold; margin: 0; color: #f39c12;"><?php echo $executives_count; ?></p>
                        </div>
                        <div style="font-size: 40px; color: #ecf0f1;">👔</div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Items -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="card">
                    <div class="card-header">
                        <h2>Recent Projects</h2>
                        <a href="projects.php" class="btn btn-primary btn-sm">View All</a>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_projects && $recent_projects->num_rows > 0): ?>
                                <?php while ($project = $recent_projects->fetch_assoc()): ?>
                                    <tr>
                                        <td><a href="edit-project.php?id=<?php echo $project['id']; ?>" style="color: #0b6b53; text-decoration: none;"><?php echo htmlspecialchars($project['title']); ?></a></td>
                                        <td><span class="status <?php echo strtolower($project['status']); ?>"><?php echo ucfirst($project['status']); ?></span></td>
                                        <td style="font-size: 12px; color: #7f8c8d;"><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #999;">No projects yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h2>Recent News</h2>
                        <a href="news.php" class="btn btn-primary btn-sm">View All</a>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_news && $recent_news->num_rows > 0): ?>
                                <?php while ($article = $recent_news->fetch_assoc()): ?>
                                    <tr>
                                        <td><a href="edit-news.php?id=<?php echo $article['id']; ?>" style="color: #0b6b53; text-decoration: none;"><?php echo htmlspecialchars($article['title']); ?></a></td>
                                        <td><span class="status <?php echo strtolower($article['status']); ?>"><?php echo ucfirst($article['status']); ?></span></td>
                                        <td style="font-size: 12px; color: #7f8c8d;"><?php echo date('M d, Y', strtotime($article['created_at'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #999;">No news yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
