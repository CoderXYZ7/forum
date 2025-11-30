<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $content = trim($_POST["content"]);
    $username = $_SESSION["username"];

    if (!empty($content)) {
        try {
            $stmt = $db->prepare("INSERT INTO messages (username, content) VALUES (:username, :content)");
            $stmt->execute([':username' => $username, ':content' => $content]);
            echo json_encode(['success' => true]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error']);
        }
    } else {
        echo json_encode(['error' => 'Empty message']);
    }
}
?>
