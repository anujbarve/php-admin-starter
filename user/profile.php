<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';

$user_id = $_SESSION['user_id'];
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // Basic validation
    if (empty($name) || empty($email)) {
        $message = '<div class="alert alert-error">Name and Email are required.</div>';
    } else {
        try {
            // Handle file upload
            $profile_picture_sql = "";
            if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["error"] == 0) {
                $target_dir = "../public/uploads/";
                $file_name = time() . '_' . basename($_FILES["profile_picture"]["name"]);
                $target_file = $target_dir . $file_name;
                
                if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
                    $profile_picture_sql = ", profile_picture = :profile_picture";
                }
            }

            // Handle password update
            $password_sql = "";
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $password_sql = ", password = :password";
            }

            $sql = "UPDATE users SET name = :name, email = :email $password_sql $profile_picture_sql WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $user_id);
            if (!empty($password_sql)) $stmt->bindParam(':password', $hashed_password);
            if (!empty($profile_picture_sql)) $stmt->bindParam(':profile_picture', $file_name);
            
            $stmt->execute();
            
            $_SESSION['user_name'] = $name; // Update session name
            log_action('INFO', "User profile updated.");
            $message = '<div class="alert alert-success">Profile updated successfully!</div>';

        } catch (PDOException $e) {
            $message = '<div class="alert alert-error">Error updating profile. The email might already be in use.</div>';
            log_action('ERROR', "Profile update failed: " . $e->getMessage());
        }
    }
}

// Fetch current user data
$stmt = $pdo->prepare("SELECT name, email, profile_picture FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>

<div class="card w-full max-w-2xl mx-auto bg-base-100 shadow-xl">
    <div class="card-body">
        <h2 class="card-title">Edit Your Profile</h2>
        <?php echo $message; ?>

        <form method="post" enctype="multipart/form-data" class="space-y-4">
            <div class="form-control">
                <label class="label"><span class="label-text">Full Name</span></label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="input input-bordered" required>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Email Address</span></label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="input input-bordered" required>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">New Password (optional)</span></label>
                <input type="password" name="password" placeholder="Leave blank to keep current password" class="input input-bordered">
            </div>
             <div class="form-control">
                <label class="label"><span class="label-text">Profile Picture</span></label>
                <?php if ($user['profile_picture']): ?>
                    <img src="/public/uploads/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile Picture" class="w-24 h-24 rounded-full object-cover mb-4">
                <?php endif; ?>
                <input type="file" name="profile_picture" class="file-input file-input-bordered w-full">
            </div>
            <div class="card-actions justify-end mt-6">
                <a href="/user/index.php" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>