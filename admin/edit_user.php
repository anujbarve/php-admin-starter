<?php
require_once '../config/database.php';
require_once '../includes/admin_check.php';
require_once '../includes/functions.php';

$message = '';
$user_id = $_GET['id'] ?? null;

if (!$user_id || !is_numeric($user_id)) {
    header("Location: /admin/users.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    $password = trim($_POST['password']);
    
    try {
        $password_sql = "";
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $password_sql = ", password = :password";
        }

        $sql = "UPDATE users SET name = :name, email = :email, role = :role $password_sql WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':id', $user_id);
        if (!empty($password_sql)) $stmt->bindParam(':password', $hashed_password);
        
        $stmt->execute();
        log_action('INFO', "Admin updated user profile (ID: $user_id).");
        $message = '<div class="alert alert-success">User updated successfully!</div>';

    } catch (PDOException $e) {
        $message = '<div class="alert alert-error">Error updating user. The email might be in use.</div>';
        log_action('ERROR', "Admin user update failed: " . $e->getMessage());
    }
}

// Fetch user data for the form
$stmt = $pdo->prepare("SELECT name, email, role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: /admin/users.php");
    exit;
}
?>
<?php include '../includes/header.php'; ?>

<div class="card w-full max-w-lg mx-auto bg-base-100 shadow-xl">
    <div class="card-body">
        <h2 class="card-title">Edit User: <?php echo htmlspecialchars($user['name']); ?></h2>
        <?php echo $message; ?>

        <form method="post" class="space-y-4">
            <div class="form-control">
                <label class="label"><span class="label-text">Full Name</span></label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="input input-bordered" required>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Email Address</span></label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="input input-bordered" required>
            </div>
             <div class="form-control">
                <label class="label"><span class="label-text">Role</span></label>
                <select name="role" class="select select-bordered" required>
                    <option value="user" <?php echo ($user['role'] === 'user') ? 'selected' : ''; ?>>User</option>
                    <option value="admin" <?php echo ($user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">New Password</span></label>
                <input type="password" name="password" placeholder="Leave blank to keep current password" class="input input-bordered">
            </div>
            <div class="card-actions justify-end mt-6">
                <a href="/admin/users.php" class="btn btn-ghost">Back to Users</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>