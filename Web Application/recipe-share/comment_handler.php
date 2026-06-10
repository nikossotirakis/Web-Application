<?php
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Auth required']);
    exit;
}

$user_id = $_SESSION['user_id'];
$recipe_id = intval($_POST['recipe_id'] ?? 0);
$comment_text = trim($_POST['comment_text'] ?? '');

if (empty($comment_text)) {
    echo json_encode(['status' => 'error', 'message' => 'Text body cannot be empty']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO comments (recipe_id, user_id, comment_text) VALUES (?, ?, ?)");
$stmt->execute([$recipe_id, $user_id, $comment_text]);

echo json_encode([
    'status' => 'success', 
    'username' => $_SESSION['username'], 
    'text' => htmlspecialchars($comment_text)
]);
exit;
?>