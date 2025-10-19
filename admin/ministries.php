<?php
require_once 'config.php';
requireLogin();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM ministries WHERE id = $id");
    $success = "Ministry deleted successfully";
}

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$query = "SELECT * FROM ministries WHERE 1=1";
if ($search) {
    $query .= " AND name LIKE '%$search%'";
}
$query .= " ORDER BY name ASC";

$ministries = $conn->query($query);
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1>Ministries</h1>
                <p>Manage government ministries and departments</p>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>All Ministries</h2>
                    <a href="add-ministry.php" class="btn btn-primary">+ Add Ministry</a>
                </div>
                
                <form method="GET" style="margin-bottom: 20px;">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search ministries..." 
                        value="<?php echo htmlspecialchars($search); ?>"
                        style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 300px;"
                    >
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ministry Name</th>
                            <th>Minister</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($ministries && $ministries->num_rows > 0): ?>
                            <?php while ($ministry = $ministries->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($ministry['name']); ?></td>
                                    <td><?php echo htmlspecialchars($ministry['minister_name'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($ministry['contact_email'] ?? '-'); ?></td>
                                    <td><span class="status <?php echo strtolower($ministry['status']); ?>"><?php echo ucfirst($ministry['status']); ?></span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="add-ministry.php?id=<?php echo $ministry['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $ministry['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #999; padding: 40px;">
                                    No ministries found. <a href="add-ministry.php" style="color: #0b6b53;">Create one</a>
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
