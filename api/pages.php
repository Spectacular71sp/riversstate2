<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../admin/config.php';

try {
    $request = explode('/', trim($_GET['request'] ?? '', '/'));
    
    if (isset($request[1]) && !empty($request[1])) {
        // Get page by slug
        $slug = $conn->real_escape_string($request[1]);
        $result = $conn->query("SELECT * FROM pages WHERE slug = '$slug' AND status = 'active'");
        if ($result && $result->num_rows > 0) {
            jsonResponse(true, 'Success', $result->fetch_assoc());
        } else {
            jsonResponse(false, 'Page not found');
        }
    } else {
        // Get all pages
        $result = $conn->query("SELECT id, slug, title, content, featured_image FROM pages WHERE status = 'active' ORDER BY title ASC");
        
        $pages = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $pages[] = $row;
            }
        }
        
        jsonResponse(true, 'Success', $pages);
    }
} catch (Exception $e) {
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
?>
