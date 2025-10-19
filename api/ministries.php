<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../admin/config.php';

try {
    $request = explode('/', trim($_GET['request'] ?? '', '/'));
    
    if (isset($request[1]) && is_numeric($request[1])) {
        // Get single ministry
        $id = (int)$request[1];
        $result = $conn->query("SELECT * FROM ministries WHERE id = $id AND status = 'active'");
        if ($result && $result->num_rows > 0) {
            jsonResponse(true, 'Success', $result->fetch_assoc());
        } else {
            jsonResponse(false, 'Ministry not found');
        }
    } else {
        // Get all ministries
        $result = $conn->query("SELECT id, name, description, minister_name, minister_image, contact_email, contact_phone, office_address, image FROM ministries WHERE status = 'active' ORDER BY name ASC");
        
        $ministries = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $ministries[] = $row;
            }
        }
        
        jsonResponse(true, 'Success', $ministries);
    }
} catch (Exception $e) {
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
?>
