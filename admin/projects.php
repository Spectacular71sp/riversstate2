<?php
require_once 'config.php';
requireLogin();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM projects WHERE id = $id");
    $success = "Project deleted successfully";
}

// Get all projects
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';

$query = "SELECT * FROM projects WHERE 1=1";
if ($search) {
    $query .= " AND title LIKE '%$search%'";
}
if ($status_filter) {
    $query .= " AND status = '$status_filter'";
}
$query .= " ORDER BY created_at DESC";

$projects = $conn->query($query);
$admin = getAdminInfo();
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1>Projects</h1>
                <p>Manage all infrastructure, education, healthcare, and other projects</p>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>All Projects</h2>
                    <a href="add-project.php" class="btn btn-primary">+ Add Project</a>
                </div>
                
                <!-- Filters -->
                <div style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 4px;">
                    <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Search projects..." 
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
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($projects && $projects->num_rows > 0): ?>
                            <?php while ($project = $projects->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($project['title']); ?></td>
                                    <td><?php echo htmlspecialchars($project['category']); ?></td>
                                    <td><span class="status <?php echo strtolower($project['status']); ?>"><?php echo ucfirst($project['status']); ?></span></td>
                                    <td><?php echo ($project['featured']) ? '✓' : ''; ?></td>
                                    <td style="font-size: 12px; color: #7f8c8d;"><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit-project.php?id=<?php echo $project['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $project['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #999; padding: 40px;">
                                    No projects found. <a href="add-project.php" style="color: #0b6b53;">Create one</a>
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
