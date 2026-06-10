<?php
require_once 'db.php';
include 'header.php';

// Personalization: Fetch recipes along with aggregate counts and user specific validation checks
$sql = "SELECT r.*, u.username, 
        (SELECT COUNT(*) FROM likes WHERE recipe_id = r.id) as total_likes,
        (SELECT COUNT(*) FROM likes WHERE recipe_id = r.id AND user_id = :current_user) as has_liked
        FROM recipes r 
        JOIN users u ON r.user_id = u.id 
        ORDER BY r.created_at DESC";

$current_user_id = $_SESSION['user_id'] ?? 0;
$stmt = $pdo->prepare($sql);
$stmt->execute(['current_user' => $current_user_id]);
$recipes = $stmt->fetchAll();
?>

<div class="space-y-8 max-w-2xl mx-auto">
    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight border-b pb-4">Social Recipe Stream</h1>
    
    <?php if (empty($recipes)): ?>
        <p class="text-gray-500 text-center py-12">No culinary items uploaded yet. Be the first!</p>
    <?php endif; ?>

    <?php foreach ($recipes as $recipe): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" id="recipe-card-<?php echo $recipe['id']; ?>">
            
            <!-- Recipe Header Author Context -->
            <div class="p-4 bg-gray-50 border-b flex justify-between items-center">
                <span class="font-bold text-gray-800">🧑‍🍳 <?php echo htmlspecialchars($recipe['username']); ?></span>
                <span class="text-xs text-gray-400"><?php echo date('M d, Y', strtotime($recipe['created_at'])); ?></span>
            </div>

            <!-- Optional Image Showcase -->
            <?php if (!empty($recipe['image_url'])): ?>
                <img src="uploads/<?php echo $recipe['image_url']; ?>" alt="Recipe Image" class="w-full max-h-80 object-cover border-b">
            <?php endif; ?>

            <!-- Post Content Body -->
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($recipe['title']); ?></h2>
                <p class="text-gray-600 whitespace-pre-line text-sm leading-relaxed mb-6"><?php echo htmlspecialchars($recipe['description']); ?></p>
                
                <!-- Interactivity: Action Buttons Interface bar -->
                <div class="flex items-center space-x-6 border-t border-b py-3 mb-4">
                    <button onclick="handleLike(<?php echo $recipe['id']; ?>)" 
                            id="like-btn-<?php echo $recipe['id']; ?>"
                            class="flex items-center space-x-2 font-semibold text-sm transition focus:outline-none <?php echo $recipe['has_liked'] ? 'text-red-500' : 'text-gray-500 hover:text-red-500'; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/></svg>
                        <span id="like-count-<?php echo $recipe['id']; ?>"><?php echo $recipe['total_likes']; ?></span> Likes
                    </button>
                    <span class="text-gray-500 font-medium text-sm">💬 Feedback Section</span>
                </div>

                <!-- Live AJAX Comments list container -->
                <div class="space-y-2 mb-4 max-h-48 overflow-y-auto" id="comment-box-<?php echo $recipe['id']; ?>">
                    <?php
                    $c_stmt = $pdo->prepare("SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.recipe_id = ? ORDER BY c.created_at ASC");
                    $c_stmt->execute([$recipe['id']]);
                    $comments = $c_stmt->fetchAll();
                    foreach ($comments as $comment):
                    ?>
                        <div class="bg-gray-50 p-2.5 rounded-lg text-sm border border-gray-100">
                            <span class="font-bold text-gray-900 mr-1"><?php echo htmlspecialchars($comment['username']); ?>:</span>
                            <span class="text-gray-700"><?php echo htmlspecialchars($comment['comment_text']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Conditional Input Box: Personalized Content Restriction Check -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="flex space-x-2">
                        <input type="text" id="comment-input-<?php echo $recipe['id']; ?>" placeholder="Write a public comment..." class="flex-grow border border-gray-300 px-3 py-2 text-sm rounded-lg focus:ring-1 focus:ring-orange-400 focus:outline-none">
                        <button onclick="submitComment(<?php echo $recipe['id']; ?>)" class="bg-orange-500 hover:bg-orange-600 text-white font-medium text-xs px-4 py-2 rounded-lg transition">Send</button>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-gray-400 bg-gray-50 p-2 rounded text-center border italic">You are viewing as a guest visitor. Please <a href="login.php" class="text-orange-500 font-bold underline">Login</a> to like or leave feedback comments.</p>
                <?php endif; ?>

            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Advanced JavaScript Implementation Layer for Dynamic AJAX Requests -->
<script>
function handleLike(recipeId) {
    // Core structural security constraint verification check
    <?php if (!isset($_SESSION['user_id'])): ?>
        Swal.fire('Authentication Restrict', 'Visitors cannot like items. Please register or login to unlock features.', 'warning');
        return;
    <?php endif; ?>

    const formData = new FormData();
    formData.append('recipe_id', recipeId);

    // Fetch API async communication layer with backend PHP routing script
    fetch('like_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const likeBtn = document.getElementById(`like-btn-${recipeId}`);
            const likeCount = document.getElementById(`like-count-${recipeId}`);
            
            likeCount.innerText = data.likes_count;
            if (data.action === 'liked') {
                likeBtn.classList.remove('text-gray-500');
                likeBtn.classList.add('text-red-500');
            } else {
                likeBtn.classList.remove('text-red-500');
                likeBtn.classList.add('text-gray-500');
            }
        } else {
            Swal.fire('Operation Blocked', data.message, 'error');
        }
    });
}

function submitComment(recipeId) {
    const inputEl = document.getElementById(`comment-input-${recipeId}`);
    const commentText = inputEl.value.trim();

    if (!commentText) {
        Swal.fire('Blank Comment', 'You cannot publish an empty text field feedback.', 'warning');
        return;
    }

    const formData = new FormData();
    formData.append('recipe_id', recipeId);
    formData.append('comment_text', commentText);

    fetch('comment_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const commentBox = document.getElementById(`comment-box-${recipeId}`);
            
            // Dynamically generate and inject new comment node wrapper into viewport without DOM rebuild layout flash
            const newComment = document.createElement('div');
            newComment.className = "bg-gray-50 p-2.5 rounded-lg text-sm border border-gray-100";
            newComment.innerHTML = `<span class="font-bold text-gray-900 mr-1">${data.username}:</span><span class="text-gray-700">${data.text}</span>`;
            
            commentBox.appendChild(newComment);
            inputEl.value = ''; // Reset standard field layout wrapper data string state
            commentBox.scrollTop = commentBox.scrollHeight; // Auto scroll downstream inside wrapper pane boundary
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    });
}
</script>

<?php include 'footer.php'; ?>