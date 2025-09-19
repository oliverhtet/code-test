<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vending Machine</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center">
            <h1 class="text-lg sm:text-xl font-bold mb-2 sm:mb-0">Vending Machine</h1>
            <div class="flex items-center">
                <?php if (Auth::isLoggedIn()): ?>
                    <span class="hidden md:inline mr-4">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
                    <a href="/logout" class="bg-red-500 hover:bg-red-700 px-3 py-2 rounded" title="Logout">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </a>
                <?php else: ?>
                    <a href="/login" class="mr-4">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <?php
    if (isset($_SESSION['toast_message'])):
    ?>
    <div id="toast" class="fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg z-50">
        <?php echo htmlspecialchars($_SESSION['toast_message']); ?>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) {
                toast.style.display = 'none';
            }
        }, 3000);
    </script>
    <?php
    unset($_SESSION['toast_message']);
    endif;
    ?>

    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen overflow-x-hidden" x-cloak>
        <?php if (Auth::isLoggedIn()): ?>
        <!-- Mobile sidebar toggle button -->
        <button @click="sidebarOpen = !sidebarOpen" :class="sidebarOpen ? 'left-64' : 'left-4'" class="md:hidden fixed top-4 z-50 bg-blue-600 text-white p-2 rounded focus:outline-none focus:ring" style="transition: left 0.3s ease; z-index: 60;">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="12" x2="21" y2="12" />
                <line x1="3" y1="6" x2="21" y2="6" />
                <line x1="3" y1="18" x2="21" y2="18" />
            </svg>
        </button>

        <!-- Mobile sidebar close button -->
        <button @click="sidebarOpen = false" class="md:hidden fixed top-4 left-64 z-50 bg-red-600 text-white p-2 rounded focus:outline-none focus:ring" style="transition: left 0.3s ease; z-index: 60;" x-show="sidebarOpen" x-transition>
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 w-64 bg-white shadow-lg p-4 transform md:relative md:translate-x-0 transition-transform duration-300 ease-in-out z-40">
            <ul class="space-y-2">
                <li><a href="/products" @click="sidebarOpen = false" :class="{'bg-gray-200': window.location.pathname.startsWith('/products')}" class="block px-4 py-2 text-gray-700 hover:bg-gray-200 rounded">Products</a></li>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a href="/products/create" @click="sidebarOpen = false" :class="{'bg-gray-200': window.location.pathname === '/products/create'}" class="block px-4 py-2 text-gray-700 hover:bg-gray-200 rounded">Create Product</a></li>
                <li><a href="/register" @click="sidebarOpen = false" :class="{'bg-gray-200': window.location.pathname === '/register'}" class="block px-4 py-2 text-gray-700 hover:bg-gray-200 rounded">Register User</a></li>
                <?php endif; ?>
                <li><a href="<?php echo $_SESSION['role'] === 'Admin' ? '/transactions/admin' : '/transactions/user'; ?>" @click="sidebarOpen = false" :class="{'bg-gray-200': window.location.pathname.startsWith('/transactions')}" class="block px-4 py-2 text-gray-700 hover:bg-gray-200 rounded"><?php echo $_SESSION['role'] === 'Admin' ? 'All Transactions' : 'My Transactions'; ?></a></li>
            </ul>
        </aside>
        <?php endif; ?>
        <main class="flex-1 p-4 overflow-x-auto">
<?php echo $content ?? ''; ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
