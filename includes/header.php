<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en" data-theme="emerald">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Card System</title>
    <!-- DaisyUI v5 and Tailwind JIT CDN -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-base-200 font-sans">
    <div class="navbar bg-base-100 shadow-lg mb-8">
        <div class="flex-1">
            <a href="/index.php" class="btn btn-ghost text-xl">DVC Pro</a>
        </div>
        <div class="flex-none">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost">
                        Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </div>
                    <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-base-100 rounded-box w-52">
                        <?php if ($_SESSION['user_role'] === 'admin'): ?>
                            <li><a href="/admin/index.php">Admin Dashboard</a></li>
                        <?php else: ?>
                            <li><a href="/user/index.php">My Dashboard</a></li>
                        <?php endif; ?>
                        <li><a href="/logout.php">Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="/login.php" class="btn btn-ghost">Login</a>
                <a href="/register.php" class="btn btn-primary ml-2">Register</a>
            <?php endif; ?>
        </div>
    </div>
    <main class="container mx-auto px-4">