<?php
require_once 'config.php';
requireLogin();

$admin = getAdminInfo();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $id = $admin['id'];
    
    if (empty($email)) {
        $error = 'Email is required';
    } else {
        $sql = "UPDATE admins SET email='$email', updated_at=NOW() WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            $success = 'Profile updated successfully';
            $admin['email'] = $email;
        } else {
            $error = 'Error updating profile';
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
                <h1>My Profile</h1>
                <p>Manage your account settings</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card" style="max-width: 500px;">
                <h2>Account Information</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" value="<?php echo htmlspecialchars($admin['username']); ?>" disabled>
                        <small style="color: #666;">Username cannot be changed</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($admin['email']); ?>">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
            
            <div class="card" style="max-width: 500px; margin-top: 30px;">
                <h2>Change Password</h2>
                <p style="color: #666; margin-bottom: 20px;">To change your password, use the <a href="change-password.php" style="color: #0b6b53;">change password</a> page.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
