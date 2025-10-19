<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../admin/config.php';

try {
    $request = explode('/', trim($_GET['request'] ?? '', '/'));
    
    if (isset($request[1]) && is_numeric($request[1])) {
        // Get single executive
        $id = (int)$request[1];
        $result = $conn->query("SELECT * FROM executives WHERE id = $id AND status = 'active'");
        if ($result && $result->num_rows > 0) {
            jsonResponse(true, 'Success', $result->fetch_assoc());
        } else {
            jsonResponse(false, 'Executive not found');
        }
    } else {
        // Get all executives
        $result = $conn->query("SELECT id, name, position, biography, image, email, phone FROM executives WHERE status = 'active' ORDER BY name ASC");
        
        $executives = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $executives[] = $row;
            }
        }
        
        jsonResponse(true, 'Success', $executives);
    }
} catch (Exception $e) {
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
?>
