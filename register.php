<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "An account with this email already exists.";
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
                $stmt->execute([$name, $email, $hashed_password]);
                $user_id = $pdo->lastInsertId();

                // Create a default digital card for the new user
                $stmt_card = $pdo->prepare("INSERT INTO digital_cards (user_id, headline, company) VALUES (?, ?, ?)");
                $stmt_card->execute([$user_id, 'My Awesome Title', 'My Company']);

                $pdo->commit();
                log_action('INFO', "New user registered.", $user_id);
                $success = "Registration successful! You can now <a href='/login.php' class='link'>login</a>.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Registration failed. Please try again.";
                log_action('ERROR', "User registration failed: " . $e->getMessage());
            }
        }
    }
}
?>
<!-- Using the same layout as login.php -->
<!DOCTYPE html>
<html lang="en" data-theme="emerald">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Digital Card System</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-base-200 flex items-center justify-center">
<div class="card w-full max-w-sm shrink-0 shadow-2xl bg-base-100">
    <form class="card-body" method="post" action="register.php">
        <h1 class="card-title">Create an Account</h1>
        <?php if (!empty($error)): ?>
            <div role="alert" class="alert alert-error"><span><?php echo $error; ?></span></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div role="alert" class="alert alert-success"><span><?php echo $success; ?></span></div>
        <?php endif; ?>

        <div class="form-control">
            <label class="label"><span class="label-text">Full Name</span></label>
            <input type="text" name="name" placeholder="John Doe" class="input input-bordered" required />
        </div>
        <div class="form-control">
            <label class="label"><span class="label-text">Email</span></label>
            <input type="email" name="email" placeholder="email" class="input input-bordered" required />
        </div>
        <div class="form-control">
            <label class="label"><span class="label-text">Password</span></label>
            <input type="password" name="password" placeholder="password" class="input input-bordered" required />
        </div>
        <div class="form-control mt-6">
            <button type="submit" class="btn btn-primary">Register</button>
        </div>
         <p class="text-center mt-4">Already have an account? <a href="/login.php" class="link link-primary">Login</a></p>
    </form>
</div>
</body>
</html>