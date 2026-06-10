<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RecipeShare Social Network</title>
    <!-- Tailwind CSS for modern, user-friendly look -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 Advanced JS Library -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">
    <nav class="bg-white shadow-md border-b border-gray-200 py-4 px-6 mb-8">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-orange-500 tracking-tight">🍳 RecipeShare</a>
            <div class="space-x-4 flex items-center">
                <a href="index.php" class="text-gray-600 hover:text-orange-500 font-medium">Feed</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-sm bg-orange-100 text-orange-800 px-3 py-1 rounded-full font-semibold">✨ Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="upload.php" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition font-medium">Upload Recipe</a>
                    <a href="logout.php" class="text-red-500 hover:text-red-700 font-medium">Logout</a>
                <?php else: ?>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded font-normal">Browsing as Visitor</span>
                    <a href="login.php" class="text-gray-600 hover:text-orange-500 font-medium">Login</a>
                    <a href="register.php" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 transition font-medium">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="max-w-4xl mx-auto px-4 flex-grow w-full">