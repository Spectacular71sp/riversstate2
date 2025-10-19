<?php
require_once 'config.php';
requireLogin();

// Get current settings
$settings = [];
$result = $conn->query("SELECT setting_key, setting_value FROM site_settings");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_title = sanitize($_POST['site_title'] ?? '');
    $site_description = sanitize($_POST['site_description'] ?? '');
    $contact_email = sanitize($_POST['contact_email'] ?? '');
    $contact_phone = sanitize($_POST['contact_phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    
    $settings_to_save = [
        'site_title' => $site_title,
        'site_description' => $site_description,
        'contact_email' => $contact_email,
        'contact_phone' => $contact_phone,
        'address' => $address
    ];
    
    foreach ($settings_to_save as $key => $value) {
        $check = $conn->query("SELECT id FROM site_settings WHERE setting_key = '$key'");
        if ($check && $check->num_rows > 0) {
            $conn->query("UPDATE site_settings SET setting_value = '$value' WHERE setting_key = '$key'");
        } else {
            $conn->query("INSERT INTO site_settings (setting_key, setting_value) VALUES ('$key', '$value')");
        }
    }
    
    $success = 'Settings saved successfully';
}
?>

<?php include 'templates/header.php'; ?>

<div class="admin-wrapper">
    <?php include 'templates/sidebar.php'; ?>
    
    <div class="admin-main">
        <?php include 'templates/topbar.php'; ?>
        
        <div class="admin-content">
            <div class="dashboard-header">
                <h1>Site Settings</h1>
                <p>Configure your website settings and contact information</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <form method="POST">
                    <h3 style="margin-bottom: 20px; color: #2c3e50;">General Settings</h3>
                    
                    <div class="form-group">
                        <label for="site_title">Site Title</label>
                        <input type="text" id="site_title" name="site_title" value="<?php echo htmlspecialchars($settings['site_title'] ?? 'Rivers State Government'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="site_description">Site Description</label>
                        <textarea id="site_description" name="site_description"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                    </div>
                    
                    <h3 style="margin: 30px 0 20px 0; color: #2c3e50;">Contact Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_email">Email Address</label>
                            <input type="email" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="contact_phone">Phone Number</label>
                            <input type="tel" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Office Address</label>
                        <textarea id="address" name="address"><?php echo htmlspecialchars($settings['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </div>
                </form>
            </div>
            
            <div class="card" style="margin-top: 30px;">
                <h2>Database Information</h2>
                <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-top: 15px;">
                    <p style="margin: 0 0 5px 0;"><strong>Database:</strong> <code><?php echo DB_NAME; ?></code></p>
                    <p style="margin: 0 0 5px 0;"><strong>Host:</strong> <code><?php echo DB_HOST; ?></code></p>
                    <p style="margin: 0;"><strong>Status:</strong> <span style="color: #27ae60; font-weight: 600;">✓ Connected</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
