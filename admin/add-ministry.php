<?php
require_once 'config.php';
requireLogin();

$edit_mode = false;
$ministry = null;
$admin = getAdminInfo();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM ministries WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $ministry = $result->fetch_assoc();
        $edit_mode = true;
    }
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $minister_name = sanitize($_POST['minister_name'] ?? '');
    $contact_email = sanitize($_POST['contact_email'] ?? '');
    $contact_phone = sanitize($_POST['contact_phone'] ?? '');
    $office_address = sanitize($_POST['office_address'] ?? '');
    $status = sanitize($_POST['status'] ?? 'active');
    $minister_image = $ministry['minister_image'] ?? '';
    $image = $ministry['image'] ?? '';
    
    if (isset($_FILES['minister_image']) && $_FILES['minister_image']['size'] > 0) {
        @mkdir('uploads/ministries', 0755, true);
        $upload = uploadFile($_FILES['minister_image'], 'uploads/ministries/');
        if ($upload['success']) {
            $minister_image = $upload['filename'];
        } else {
            $error = $upload['error'];
        }
    }
    
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        @mkdir('uploads/ministries', 0755, true);
        $upload = uploadFile($_FILES['image'], 'uploads/ministries/');
        if ($upload['success']) {
            $image = $upload['filename'];
        } else {
            $error = $upload['error'];
        }
    }
    
    if (empty($name) || empty($description)) {
        $error = 'Please fill in all required fields';
    } else {
        if ($edit_mode) {
            $id = (int)$_GET['id'];
            $sql = "UPDATE ministries SET name='$name', description='$description', minister_name='$minister_name', contact_email='$contact_email', contact_phone='$contact_phone', office_address='$office_address', status='$status', minister_image='$minister_image', image='$image', updated_at=NOW() WHERE id=$id";
        } else {
            $created_by = $admin['id'];
            $sql = "INSERT INTO ministries (name, description, minister_name, contact_email, contact_phone, office_address, status, minister_image, image, created_by) VALUES ('$name', '$description', '$minister_name', '$contact_email', '$contact_phone', '$office_address', '$status', '$minister_image', '$image', $created_by)";
        }
        
        if ($conn->query($sql) === TRUE) {
            header('Location: ministries.php?success=1');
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
                <h1><?php echo $edit_mode ? 'Edit Ministry' : 'Add New Ministry'; ?></h1>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Ministry Name *</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($ministry['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" required><?php echo htmlspecialchars($ministry['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="minister_name">Minister Name</label>
                            <input type="text" id="minister_name" name="minister_name" value="<?php echo htmlspecialchars($ministry['minister_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="contact_email">Email</label>
                            <input type="email" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($ministry['contact_email'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_phone">Phone</label>
                            <input type="tel" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($ministry['contact_phone'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="active" <?php echo (isset($ministry) && $ministry['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (isset($ministry) && $ministry['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="office_address">Office Address</label>
                        <textarea id="office_address" name="office_address"><?php echo htmlspecialchars($ministry['office_address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="minister_image">Minister Image</label>
                            <div class="file-upload" onclick="document.getElementById('ministerImageInput').click()">
                                <input type="file" id="ministerImageInput" name="minister_image" accept="image/*">
                                <p class="file-upload-text">Click to upload</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="image">Ministry Image</label>
                            <div class="file-upload" onclick="document.getElementById('imageInput').click()">
                                <input type="file" id="imageInput" name="image" accept="image/*">
                                <p class="file-upload-text">Click to upload</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Ministry</button>
                        <a href="ministries.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
