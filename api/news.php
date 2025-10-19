<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../admin/config.php';

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_GET['request'] ?? '', '/'));

try {
    if ($method === 'GET') {
        // Get all active news or specific article
        if (isset($request[1]) && is_numeric($request[1])) {
            // Get single article
            $id = (int)$request[1];
            $result = $conn->query("SELECT * FROM news WHERE id = $id AND status = 'active'");
            if ($result && $result->num_rows > 0) {
                jsonResponse(true, 'Success', $result->fetch_assoc());
            } else {
                jsonResponse(false, 'News not found');
            }
        } else {
            // Get all news with filters
            $category = $_GET['category'] ?? '';
            $featured = $_GET['featured'] ?? '';
            $limit = intval($_GET['limit'] ?? 10);
            
            $query = "SELECT id, title, excerpt, content, category, featured_image, featured, published_date FROM news WHERE status = 'active'";
            
            if ($category) {
                $category = $conn->real_escape_string($category);
                $query .= " AND category = '$category'";
            }
            
            if ($featured === '1') {
                $query .= " AND featured = 1";
            }
            
            $query .= " ORDER BY published_date DESC LIMIT $limit";
            
            $result = $conn->query($query);
            $articles = [];
            
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $articles[] = $row;
                }
            }
            
            jsonResponse(true, 'Success', $articles);
        }
    } else {
        jsonResponse(false, 'Method not allowed');
    }
} catch (Exception $e) {
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
?>
