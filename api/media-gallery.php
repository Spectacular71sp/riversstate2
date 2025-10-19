<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../admin/config.php';

try {
    $request = explode('/', trim($_GET['request'] ?? '', '/'));
    $category = $_GET['category'] ?? '';
    
    $query = "SELECT id, title, description, image, category FROM media_gallery WHERE status = 'active'";
    
    if ($category) {
        $category = $conn->real_escape_string($category);
        $query .= " AND category = '$category'";
    }
    
    $query .= " ORDER BY created_at DESC";
    
    $result = $conn->query($query);
    $media = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $media[] = $row;
        }
    }
    
    jsonResponse(true, 'Success', $media);
} catch (Exception $e) {
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
?>
