<?php
require_once 'db.php';
// Requirement verification check: Visitors can't access this
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$alert_script = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $image_name = null;

    if (isset($_FILES['recipe_image']) && $_FILES['recipe_image']['error'] === 0) {
        $target_dir = "uploads/";
        $filename = time() . "_" . basename($_FILES["recipe_image"]["name"]);
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES["recipe_image"]["tmp_name"], $target_file)) {
            $image_name = $filename;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO recipes (user_id, title, description, image_url) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $title, $description, $image_name]);
    $alert_script = "Swal.fire('Shared!', 'Your fresh recipe is live!', 'success').then(() => { window.location='index.php'; });";
}
include 'header.php';
?>

<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
    <h2 class="text-2xl font-bold mb-6 text-gray-900">Share Your Special Recipe</h2>
    
    <form id="uploadForm" action="upload.php" method="POST" enctype="multipart/form-data" class="space-y-4">
        <div>
            <label class="block text-sm font-semibold mb-1">Recipe Name</label>
            <input type="text" name="title" id="title" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-orange-200 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Instructions & Ingredients</label>
            <textarea name="description" id="description" rows="5" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-orange-200 focus:outline-none"></textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Recipe Cover Image</label>
            <input type="file" name="recipe_image" id="recipe_image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
        </div>
        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition shadow-sm">Publish Post</button>
    </form>
</div>

<script>
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    if (!document.getElementById('title').value.trim() || !document.getElementById('description').value.trim()) {
        e.preventDefault();
        Swal.fire('Empty Fields', 'Title and Recipe Instructions are strictly required.', 'warning');
    }
});
</script>

<?php 
if(!empty($alert_script)) echo "<script>$alert_script</script>";
include 'footer.php'; 
?>