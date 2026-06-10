<?php
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'You must login first']);
    exit;
}

$user_id = $_SESSION['user_id'];
$recipe_id = intval($_POST['recipe_id'] ?? 0);

if ($recipe_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid structural recipe ID']);
    exit;
}

// Check if user already liked this recipe post
$stmt = $pdo->prepare("SELECT * FROM likes WHERE user_id = ? AND recipe_id = ?");
$stmt->execute([$user_id, $recipe_id]);

if ($stmt->fetch()) {
    // Already liked -> Dislike/Unlike it
    $del = $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND recipe_id = ?");
    $del->execute([$user_id, $recipe_id]);
    $action = 'unliked';
} else {
    // Brand new like -> Add to table
    $ins = $pdo->prepare("INSERT INTO likes (user_id, recipe_id) VALUES (?, ?)");
    $ins->execute([$user_id, $recipe_id]);
    $action = 'liked';
}

// Fetch the total modern count
$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE recipe_id = ?");
$count_stmt->execute([$recipe_id]);
$total_likes = $count_stmt->fetchColumn();

echo json_encode(['status' => 'success', 'action' => $action, 'likes_count' => $total_likes]);
exit;
?>