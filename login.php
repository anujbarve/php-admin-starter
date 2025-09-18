<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
session_start();

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error_message = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Success
            session_regenerate_id();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            log_action('INFO', "User logged in successfully.", $user['id']);

            if ($user['role'] == 'admin') {
                header("location: /admin/index.php");
            } else {
                header("location: /user/index.php");
            }
            exit;
        } else {
            $error_message = "Invalid email or password.";
            log_action('WARNING', "Failed login attempt for email: $email");
        }
    }
}
?>
<?php // We need a different header for login page
session_start(); ?>
<!DOCTYPE html>
<html lang="en" data-theme="emerald">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Digital Card System</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-base-200 flex items-center justify-center">
    <div class="card w-full max-w-sm shrink-0 shadow-2xl bg-base-100">
        <form class="card-body" method="post" action="login.php">
            <h1 class="card-title">Login to Your Account</h1>
            <?php if (!empty($error_message)): ?>
                <div role="alert" class="alert alert-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span><?php echo $error_message; ?></span>
                </div>
            <?php endif; ?>
            <div class="form-control">
                <label class="label"><span class="label-text">Email</span></label>
                <input type="email" name="email" placeholder="email" class="input input-bordered" required />
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Password</span></label>
                <input type="password" name="password" placeholder="password" class="input input-bordered" required />
            </div>
            <div class="form-control mt-6">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
            <p class="text-center mt-4">Don't have an account? <a href="/register.php" class="link link-primary">Register</a></p>
        </form>
    </div>
</body>
</html>