<?php
require_once __DIR__ . '/../../helpers/Auth.php';
if (Auth::isLoggedIn()) {
    header('Location: /products');
    exit;
}

if (isset($_GET['error']) && $_GET['error'] == '1') {
    $error = 'Invalid username or password';
}
?>

<?php ob_start(); ?>
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-4">Login</h2>
    <?php if (isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="/login" class="space-y-4">
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" id="username" name="username" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" id="password" name="password" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Login</button>
    </form>
    <p class="mt-4 text-center">Don't have an account? <a href="/register" class="text-blue-600 hover:underline">Register</a></p>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    if (!username || !password) {
        e.preventDefault();
        alert('Please fill in all fields.');
    }
});
</script>
<?php $content = ob_get_clean(); require_once __DIR__ . '/../layout.php'; ?>
