<?php
require_once '../config/database.php';
require_once '../includes/admin_check.php';
require_once '../includes/functions.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (!in_array($role, ['user', 'admin'])) {
        $error = "Invalid role selected.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "An account with this email already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $pdo->beginTransaction();
            try {
                // Insert the new user
                $stmt_user = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt_user->execute([$name, $email, $hashed_password, $role]);
                $user_id = $pdo->lastInsertId();

                // Create a default digital card for the new user
                $stmt_card = $pdo->prepare("INSERT INTO digital_cards (user_id, headline, company) VALUES (?, ?, ?)");
                $stmt_card->execute([$user_id, 'Default Headline', 'Default Company']);

                $pdo->commit();
                log_action('INFO', "Admin created a new user (ID: $user_id).");
                // Redirect with a success message
                $_SESSION['flash_message'] = "User created successfully!";
                header("location: /admin/users.php");
                exit;

            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "User creation failed. Please try again.";
                log_action('ERROR', "Admin user creation failed: " . $e->getMessage());
            }
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="card w-full max-w-lg mx-auto bg-base-100 shadow-xl">
    <div class="card-body">
        <h2 class="card-title">Create New User</h2>
        <?php if ($error): ?>
            <div role="alert" class="alert alert-error"><span><?php echo $error; ?></span></div>
        <?php endif; ?>

        <form method="post" action="create_user.php" class="space-y-4">
            <div class="form-control">
                <label class="label"><span class="label-text">Full Name</span></label>
                <input type="text" name="name" placeholder="John Doe" class="input input-bordered" required />
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Email</span></label>
                <input type="email" name="email" placeholder="user@example.com" class="input input-bordered" required />
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Password</span></label>
                <input type="password" name="password" placeholder="Set an initial password" class="input input-bordered" required />
            </div>
             <div class="form-control">
                <label class="label"><span class="label-text">Role</span></label>
                <select name="role" class="select select-bordered" required>
                    <option value="user" selected>User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="card-actions justify-end mt-6">
                 <a href="/admin/users.php" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Create User</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>