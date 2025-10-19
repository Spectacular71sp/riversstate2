<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM pages WHERE id = $id");
    $success = "Page deleted successfully";
}

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$query = "SELECT * FROM pages WHERE 1=1";
if ($search) {
    $query .= " AND title LIKE '%$search%' OR slug LIKE '%$search%'";
}
$query .= " ORDER BY created_at DESC";

$pages = $conn->query($query);
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1>Pages</h1>
                <p>Manage dynamic pages like About, Contact, etc</p>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>All Pages</h2>
                    <a href="edit-page.php" class="btn btn-primary">+ Add Page</a>
                </div>
                
                <form method="GET" style="margin-bottom: 20px;">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search pages..." 
                        value="<?php echo htmlspecialchars($search); ?>"
                        style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 300px;"
                    >
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($pages && $pages->num_rows > 0): ?>
                            <?php while ($page = $pages->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($page['title']); ?></td>
                                    <td><code><?php echo htmlspecialchars($page['slug']); ?></code></td>
                                    <td><span class="status <?php echo strtolower($page['status']); ?>"><?php echo ucfirst($page['status']); ?></span></td>
                                    <td style="font-size: 12px; color: #7f8c8d;"><?php echo date('M d, Y', strtotime($page['created_at'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit-page.php?id=<?php echo $page['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $page['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #999; padding: 40px;">
                                    No pages found. <a href="edit-page.php" style="color: #0b6b53;">Create one</a>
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
