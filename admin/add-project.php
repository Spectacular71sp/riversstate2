<?php
require_once 'config.php';
requireLogin();

$edit_mode = false;
$project = null;
$admin = getAdminInfo();

// Check if editing
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM projects WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $project = $result->fetch_assoc();
        $edit_mode = true;
    }
}

// Handle form submission
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $status = sanitize($_POST['status'] ?? 'draft');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $start_date = sanitize($_POST['start_date'] ?? '');
    $completion_date = sanitize($_POST['completion_date'] ?? '');
    $image = $project['image'] ?? '';
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        $upload = uploadFile($_FILES['image'], 'uploads/projects/');
        if ($upload['success']) {
            $image = $upload['filename'];
        } else {
            $error = $upload['error'];
        }
    }
    
    if (empty($title) || empty($description) || empty($category)) {
        $error = 'Please fill in all required fields';
    } else {
        if ($edit_mode) {
            $id = (int)$_GET['id'];
            $sql = "UPDATE projects SET title='$title', description='$description', category='$category', status='$status', featured=$featured, start_date='$start_date', completion_date='$completion_date', image='$image', updated_at=NOW() WHERE id=$id";
        } else {
            $created_by = $admin['id'];
            $sql = "INSERT INTO projects (title, description, category, status, featured, start_date, completion_date, image, created_by) VALUES ('$title', '$description', '$category', '$status', $featured, '$start_date', '$completion_date', '$image', $created_by)";
        }
        
        if ($conn->query($sql) === TRUE) {
            $success = $edit_mode ? 'Project updated successfully' : 'Project created successfully';
            if (!$edit_mode) {
                header('Location: projects.php?success=1');
                exit;
            }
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
                <h1><?php echo $edit_mode ? 'Edit Project' : 'Add New Project'; ?></h1>
                <p>Manage project details and information</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Project Title *</label>
                            <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($project['title'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">-- Select Category --</option>
                                <option value="infrastructure" <?php echo (isset($project) && $project['category'] === 'infrastructure') ? 'selected' : ''; ?>>Infrastructure</option>
                                <option value="education" <?php echo (isset($project) && $project['category'] === 'education') ? 'selected' : ''; ?>>Education</option>
                                <option value="healthcare" <?php echo (isset($project) && $project['category'] === 'healthcare') ? 'selected' : ''; ?>>Healthcare</option>
                                <option value="security" <?php echo (isset($project) && $project['category'] === 'security') ? 'selected' : ''; ?>>Security</option>
                                <option value="other" <?php echo (isset($project) && $project['category'] === 'other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" required><?php echo htmlspecialchars($project['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($project['start_date'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="completion_date">Completion Date</label>
                            <input type="date" id="completion_date" name="completion_date" value="<?php echo htmlspecialchars($project['completion_date'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Featured Image</label>
                        <div class="file-upload" onclick="document.getElementById('imageInput').click()">
                            <input type="file" id="imageInput" name="image" accept="image/*" onchange="previewImage(event)">
                            <p class="file-upload-text">Click to upload or drag and drop</p>
                        </div>
                        <?php if (isset($project) && $project['image']): ?>
                            <div class="file-preview">
                                <img src="/uploads/projects/<?php echo $project['image']; ?>" alt="Project Image">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="draft" <?php echo (isset($project) && $project['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                <option value="active" <?php echo (isset($project) && $project['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (isset($project) && $project['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 12px;">&nbsp;</label>
                            <label style="display: flex; align-items: center; font-weight: normal;">
                                <input type="checkbox" name="featured" <?php echo (isset($project) && $project['featured']) ? 'checked' : ''; ?> style="width: auto; margin-right: 8px;">
                                Featured Project
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Project</button>
                        <a href="projects.php" class="btn btn-secondary">Cancel</a>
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
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>

<?php include 'templates/footer.php'; ?>
