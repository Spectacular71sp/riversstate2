<?php
require_once 'config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM media_gallery WHERE id = $id");
    $success = "Media deleted successfully";
}

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$query = "SELECT * FROM media_gallery WHERE 1=1";
if ($search) {
    $query .= " AND title LIKE '%$search%'";
}
$query .= " ORDER BY created_at DESC";

$media = $conn->query($query);
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1>Media Gallery</h1>
                <p>Manage photos, videos and media content</p>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>All Media</h2>
                    <a href="add-media.php" class="btn btn-primary">+ Add Media</a>
                </div>
                
                <form method="GET" style="margin-bottom: 20px;">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search media..." 
                        value="<?php echo htmlspecialchars($search); ?>"
                        style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 300px;"
                    >
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                    <?php if ($media && $media->num_rows > 0): ?>
                        <?php while ($item = $media->fetch_assoc()): ?>
                            <div style="border: 1px solid #ddd; border-radius: 8px; padding: 10px; text-align: center;">
                                <img src="/uploads/media/<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" style="width: 100%; height: 150px; object-fit: cover; border-radius: 4px; margin-bottom: 10px;">
                                <p style="font-weight: 600; margin-bottom: 5px;"><?php echo htmlspecialchars($item['title']); ?></p>
                                <p style="font-size: 12px; color: #666; margin-bottom: 10px;"><?php echo htmlspecialchars(substr($item['description'] ?? '', 0, 50)); ?>...</p>
                                <span class="status <?php echo strtolower($item['status']); ?>" style="font-size: 11px; margin-bottom: 10px;"><?php echo ucfirst($item['status']); ?></span>
                                <div style="display: flex; gap: 5px; margin-top: 10px;">
                                    <a href="add-media.php?id=<?php echo $item['id']; ?>" class="btn btn-secondary btn-sm" style="flex: 1;">Edit</a>
                                    <form method="POST" style="flex: 1;" onsubmit="return confirm('Are you sure?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" style="width: 100%;">Delete</button>
                                    </form>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="grid-column: 1/-1; text-align: center; color: #999; padding: 40px;">
                            No media found. <a href="add-media.php" style="color: #0b6b53;">Upload one</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
