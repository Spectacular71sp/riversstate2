<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM executives WHERE id = $id");
    $success = "Executive deleted successfully";
}

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$query = "SELECT * FROM executives WHERE 1=1";
if ($search) {
    $query .= " AND name LIKE '%$search%'";
}
$query .= " ORDER BY name ASC";

$executives = $conn->query($query);
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1>Executives</h1>
                <p>Manage government executives and officials</p>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>All Executives</h2>
                    <a href="add-executive.php" class="btn btn-primary">+ Add Executive</a>
                </div>
                
                <form method="GET" style="margin-bottom: 20px;">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search executives..." 
                        value="<?php echo htmlspecialchars($search); ?>"
                        style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 300px;"
                    >
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($executives && $executives->num_rows > 0): ?>
                            <?php while ($executive = $executives->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($executive['name']); ?></td>
                                    <td><?php echo htmlspecialchars($executive['position']); ?></td>
                                    <td><?php echo htmlspecialchars($executive['email'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($executive['phone'] ?? '-'); ?></td>
                                    <td><span class="status <?php echo strtolower($executive['status']); ?>"><?php echo ucfirst($executive['status']); ?></span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="add-executive.php?id=<?php echo $executive['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $executive['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #999; padding: 40px;">
                                    No executives found. <a href="add-executive.php" style="color: #0b6b53;">Create one</a>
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
