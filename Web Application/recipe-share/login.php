<?php
require_once 'db.php';
$alert_script = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        $alert_script = "Swal.fire('Failed', 'Incorrect email credentials or wrong password.', 'error');";
    }
}
include 'header.php';
?>

<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
    <h2 class="text-2xl font-bold mb-6 text-gray-900 text-center">Login to Your Account</h2>
    
    <form id="loginForm" action="login.php" method="POST" class="space-y-4">
        <div>
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" id="email" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-orange-200 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Password</label>
            <input type="password" name="password" id="password" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-orange-200 focus:outline-none">
        </div>
        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition shadow-sm">Login</button>
    </form>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    if (!document.getElementById('email').value || !document.getElementById('password').value) {
        e.preventDefault();
        Swal.fire('Incomplete Form', 'Please provide both email and password.', 'warning');
    }
});
</script>

<?php 
if(!empty($alert_script)) echo "<script>$alert_script</script>";
include 'footer.php'; 
?>