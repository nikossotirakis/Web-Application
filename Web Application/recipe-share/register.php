<?php
require_once 'db.php';
$alert_script = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $hashed_password]);
        $alert_script = "Swal.fire('Success!', 'Account created! You can now log in.', 'success').then(() => { window.location='login.php'; });";
    } catch (PDOException $e) {
        $alert_script = "Swal.fire('Error!', 'Username or Email already registered.', 'error');";
    }
}
include 'header.php';
?>

<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
    <h2 class="text-2xl font-bold mb-6 text-gray-900 text-center">Join RecipeShare</h2>
    
    <form id="regForm" action="register.php" method="POST" class="space-y-4">
        <div>
            <label class="block text-sm font-semibold mb-1">Username</label>
            <input type="text" name="username" id="username" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-orange-200 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Email Address</label>
            <input type="email" name="email" id="email" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-orange-200 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Password</label>
            <input type="password" name="password" id="password" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-orange-200 focus:outline-none">
        </div>
        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition shadow-sm">Create Account</button>
    </form>
</div>

<script>
document.getElementById('regForm').addEventListener('submit', function(e) {
    const user = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const pass = document.getElementById('password').value;

    if (!user || !email || !pass) {
        e.preventDefault();
        Swal.fire('Validation Error', 'All fields must be completely filled out!', 'warning');
        return;
    }
    if (pass.length < 5) {
        e.preventDefault();
        Swal.fire('Weak Password', 'Password must be at least 5 characters long.', 'warning');
    }
});
</script>

<?php 
if(!empty($alert_script)) echo "<script>$alert_script</script>";
include 'footer.php'; 
?>