<?php
require_once '../config/database.php';
require_once '../includes/admin_check.php';
require_once '../includes/functions.php';

// Handle user deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $user_id_to_delete = $_POST['user_id'];
    
    // IMPORTANT: Prevent admin from deleting themselves
    if ($user_id_to_delete == $_SESSION['user_id']) {
        $_SESSION['flash_message_error'] = "You cannot delete your own account.";
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id_to_delete]);
            log_action('INFO', "Admin deleted user (ID: $user_id_to_delete).");
            $_SESSION['flash_message'] = "User deleted successfully.";
        } catch (PDOException $e) {
            $_SESSION['flash_message_error'] = "Error deleting user.";
            log_action('ERROR', "Admin user deletion failed: " . $e->getMessage());
        }
    }
    header("Location: /admin/users.php");
    exit;
}

// Fetch all users for display
$stmt = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Manage Users</h1>
    <a href="/admin/create_user.php" class="btn btn-primary">Create New User</a>
</div>

<?php
// Display flash messages
if (isset($_SESSION['flash_message'])) {
    echo '<div role="alert" class="alert alert-success mb-4"><span>' . $_SESSION['flash_message'] . '</span></div>';
    unset($_SESSION['flash_message']);
}
if (isset($_SESSION['flash_message_error'])) {
    echo '<div role="alert" class="alert alert-error mb-4"><span>' . $_SESSION['flash_message_error'] . '</span></div>';
    unset($_SESSION['flash_message_error']);
}
?>

<div class="overflow-x-auto bg-base-100 rounded-lg shadow">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td>
                    <span class="badge <?php echo $user['role'] === 'admin' ? 'badge-primary' : 'badge-ghost'; ?>">
                        <?php echo htmlspecialchars($user['role']); ?>
                    </span>
                </td>
                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                <td class="flex gap-2">
                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-xs btn-outline btn-info">Edit</a>
                    <!-- Secure delete form -->
                    <form method="post" onsubmit="return confirm('Are you sure you want to delete this user? This cannot be undone.');">
                        <input type="hidden" name="action" value="delete_user">
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        <button type="submit" class="btn btn-xs btn-outline btn-error">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>