<?php
require_once 'config.php';
requireLogin();

$edit_mode = false;
$item = null;
$admin = getAdminInfo();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM media_gallery WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $item = $result->fetch_assoc();
        $edit_mode = true;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $status = sanitize($_POST['status'] ?? 'active');
    $image = $item['image'] ?? '';
    
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        @mkdir('uploads/media', 0755, true);
        $upload = uploadFile($_FILES['image'], 'uploads/media/');
        if ($upload['success']) {
            $image = $upload['filename'];
        } else {
            $error = $upload['error'];
        }
    }
    
    if (empty($title) || empty($image)) {
        $error = 'Please provide title and image';
    } else {
        if ($edit_mode) {
            $id = (int)$_GET['id'];
            $sql = "UPDATE media_gallery SET title='$title', description='$description', category='$category', status='$status', image='$image', updated_at=NOW() WHERE id=$id";
        } else {
            $created_by = $admin['id'];
            $sql = "INSERT INTO media_gallery (title, description, category, status, image, created_by) VALUES ('$title', '$description', '$category', '$status', '$image', $created_by)";
        }
        
        if ($conn->query($sql) === TRUE) {
            header('Location: media-gallery.php?success=1');
            exit;
        } else {
            $error = 'Error: ' . $conn->error;
        }
    }
}
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1><?php echo $edit_mode ? 'Edit Media' : 'Add New Media'; ?></h1>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($item['title'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"><?php echo htmlspecialchars($item['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select id="category" name="category">
                                <option value="">-- Select Category --</option>
                                <option value="projects" <?php echo (isset($item) && $item['category'] === 'projects') ? 'selected' : ''; ?>>Projects</option>
                                <option value="events" <?php echo (isset($item) && $item['category'] === 'events') ? 'selected' : ''; ?>>Events</option>
                                <option value="general" <?php echo (isset($item) && $item['category'] === 'general') ? 'selected' : ''; ?>>General</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="active" <?php echo (isset($item) && $item['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (isset($item) && $item['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Media File *</label>
                        <div class="file-upload" onclick="document.getElementById('imageInput').click()">
                            <input type="file" id="imageInput" name="image" accept="image/*" onchange="previewImage(event)">
                            <p class="file-upload-text">Click to upload image</p>
                        </div>
                        <?php if (isset($item) && $item['image']): ?>
                            <div class="file-preview">
                                <img src="/uploads/media/<?php echo $item['image']; ?>" alt="Media Preview" style="max-width: 300px;">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Media</button>
                        <a href="media-gallery.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.querySelector('.file-preview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (preview) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="max-width: 300px;">';
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>

<?php include 'templates/footer.php'; ?>
