<?php
require_once 'config.php';
requireLogin();

$edit_mode = false;
$executive = null;
$admin = getAdminInfo();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM executives WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $executive = $result->fetch_assoc();
        $edit_mode = true;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $position = sanitize($_POST['position'] ?? '');
    $biography = sanitize($_POST['biography'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $status = sanitize($_POST['status'] ?? 'active');
    $image = $executive['image'] ?? '';
    
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        @mkdir('uploads/executives', 0755, true);
        $upload = uploadFile($_FILES['image'], 'uploads/executives/');
        if ($upload['success']) {
            $image = $upload['filename'];
        } else {
            $error = $upload['error'];
        }
    }
    
    if (empty($name) || empty($position)) {
        $error = 'Please fill in required fields';
    } else {
        if ($edit_mode) {
            $id = (int)$_GET['id'];
            $sql = "UPDATE executives SET name='$name', position='$position', biography='$biography', email='$email', phone='$phone', status='$status', image='$image', updated_at=NOW() WHERE id=$id";
        } else {
            $created_by = $admin['id'];
            $sql = "INSERT INTO executives (name, position, biography, email, phone, status, image, created_by) VALUES ('$name', '$position', '$biography', '$email', '$phone', '$status', '$image', $created_by)";
        }
        
        if ($conn->query($sql) === TRUE) {
            header('Location: executives.php?success=1');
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
                <h1><?php echo $edit_mode ? 'Edit Executive' : 'Add New Executive'; ?></h1>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($executive['name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="position">Position *</label>
                            <input type="text" id="position" name="position" required value="<?php echo htmlspecialchars($executive['position'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="biography">Biography</label>
                        <textarea id="biography" name="biography"><?php echo htmlspecialchars($executive['biography'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($executive['email'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($executive['phone'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Photo</label>
                        <div class="file-upload" onclick="document.getElementById('imageInput').click()">
                            <input type="file" id="imageInput" name="image" accept="image/*" onchange="previewImage(event)">
                            <p class="file-upload-text">Click to upload</p>
                        </div>
                        <?php if (isset($executive) && $executive['image']): ?>
                            <div class="file-preview">
                                <img src="/uploads/executives/<?php echo $executive['image']; ?>" alt="Executive Photo" style="max-width: 150px;">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="active" <?php echo (isset($executive) && $executive['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo (isset($executive) && $executive['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Executive</button>
                        <a href="executives.php" class="btn btn-secondary">Cancel</a>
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
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="max-width: 150px;">';
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>

<?php include 'templates/footer.php'; ?>
