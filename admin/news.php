<?php
require_once 'config.php';
requireLogin();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM news WHERE id = $id");
    $success = "News deleted successfully";
}

// Get all news
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';

$query = "SELECT * FROM news WHERE 1=1";
if ($search) {
    $query .= " AND title LIKE '%$search%'";
}
if ($status_filter) {
    $query .= " AND status = '$status_filter'";
}
$query .= " ORDER BY created_at DESC";

$news = $conn->query($query);
$admin = getAdminInfo();
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1>News & Media</h1>
                <p>Manage news articles and media content</p>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>All News Articles</h2>
                    <a href="add-news.php" class="btn btn-primary">+ Add News</a>
                </div>
                
                <!-- Filters -->
                <div style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 4px;">
                    <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Search news..." 
                            value="<?php echo htmlspecialchars($search); ?>"
                            style="flex: 1; min-width: 200px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"
                        >
                        <select name="status" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            <option value="">All Status</option>
                            <option value="active" <?php echo ($status_filter === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($status_filter === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            <option value="draft" <?php echo ($status_filter === 'draft') ? 'selected' : ''; ?>>Draft</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </form>
                </div>
                
                <!-- Table -->
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Published</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($news && $news->num_rows > 0): ?>
                            <?php while ($article = $news->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($article['title']); ?></td>
                                    <td><?php echo htmlspecialchars($article['category'] ?? 'Uncategorized'); ?></td>
                                    <td><span class="status <?php echo strtolower($article['status']); ?>"><?php echo ucfirst($article['status']); ?></span></td>
                                    <td><?php echo ($article['featured']) ? '✓' : ''; ?></td>
                                    <td style="font-size: 12px; color: #7f8c8d;"><?php echo $article['published_date'] ? date('M d, Y', strtotime($article['published_date'])) : '-'; ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="add-news.php?id=<?php echo $article['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #999; padding: 40px;">
                                    No news found. <a href="add-news.php" style="color: #0b6b53;">Create one</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
