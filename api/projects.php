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
        // Get all active projects or specific project
        if (isset($request[1]) && is_numeric($request[1])) {
            // Get single project
            $id = (int)$request[1];
            $result = $conn->query("SELECT * FROM projects WHERE id = $id AND status = 'active'");
            if ($result && $result->num_rows > 0) {
                jsonResponse(true, 'Success', $result->fetch_assoc());
            } else {
                jsonResponse(false, 'Project not found');
            }
        } else {
            // Get all projects with filters
            $category = $_GET['category'] ?? '';
            $featured = $_GET['featured'] ?? '';
            
            $query = "SELECT id, title, description, category, image, featured, start_date, completion_date FROM projects WHERE status = 'active'";
            
            if ($category) {
                $category = $conn->real_escape_string($category);
                $query .= " AND category = '$category'";
            }
            
            if ($featured === '1') {
                $query .= " AND featured = 1";
            }
            
            $query .= " ORDER BY created_at DESC";
            
            $result = $conn->query($query);
            $projects = [];
            
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $projects[] = $row;
                }
            }
            
            jsonResponse(true, 'Success', $projects);
        }
    } else {
        jsonResponse(false, 'Method not allowed');
    }
} catch (Exception $e) {
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
?>
