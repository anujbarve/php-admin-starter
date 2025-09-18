<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize data
    $headline = trim($_POST['headline']);
    $company = trim($_POST['company']);
    $phone = trim($_POST['phone']);
    $website = trim($_POST['website']);
    $address = trim($_POST['address']);
    $theme_color = trim($_POST['theme_color']);
    // Social links could be expanded with multiple inputs and JSON encoded
    $social_links = json_encode([
        'linkedin' => trim($_POST['linkedin']),
        'twitter' => trim($_POST['twitter'])
    ]);
    
    try {
        $logo_image_sql_clause = "";
        $logo_filename = null; // Variable to hold the new filename

        if (isset($_FILES["logo_image"]) && $_FILES["logo_image"]["error"] == 0) {
            // Securely handle file upload
            $target_dir = "../public/uploads/";
            // Sanitize filename
            $safe_basename = preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($_FILES["logo_image"]["name"]));
            $logo_filename = time() . '_' . $safe_basename;
            $target_file = $target_dir . $logo_filename;
            
            if (move_uploaded_file($_FILES["logo_image"]["tmp_name"], $target_file)) {
                $logo_image_sql_clause = ", logo_image = :logo_image";
            }
        }

        $sql = "UPDATE digital_cards SET 
                    headline = :headline, 
                    company = :company, 
                    phone = :phone, 
                    website = :website, 
                    address = :address, 
                    theme_color = :theme_color,
                    social_links = :social_links
                    $logo_image_sql_clause 
                WHERE user_id = :user_id";
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->bindParam(':headline', $headline);
        $stmt->bindParam(':company', $company);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':website', $website);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':theme_color', $theme_color);
        $stmt->bindParam(':social_links', $social_links);
        $stmt->bindParam(':user_id', $user_id);
        if ($logo_filename) {
            $stmt->bindParam(':logo_image', $logo_filename);
        }
        
        $stmt->execute();
        log_action('INFO', "User card updated.");
        $message = '<div role="alert" class="alert alert-success"><span>Card updated successfully!</span></div>';

    } catch (PDOException $e) {
        $message = '<div role="alert" class="alert alert-error"><span>Error updating card.</span></div>';
        log_action('ERROR', "Card update failed: " . $e->getMessage());
    }
}

// Fetch current card data
$stmt = $pdo->prepare("SELECT * FROM digital_cards WHERE user_id = ?");
$stmt->execute([$user_id]);
$card = $stmt->fetch(PDO::FETCH_ASSOC);
$social = $card['social_links'] ? json_decode($card['social_links'], true) : ['linkedin' => '', 'twitter' => ''];
?>
<?php include '../includes/header.php'; ?>

<div class="card w-full max-w-3xl mx-auto bg-base-100 shadow-xl">
    <div class="card-body">
        <h2 class="card-title">Edit Your Digital Card</h2>
        <?php echo $message; ?>

        <form method="post" enctype="multipart/form-data" class="space-y-4">
            <div class="form-control">
                <label class="label"><span class="label-text">Headline / Job Title</span></label>
                <input type="text" name="headline" value="<?php echo htmlspecialchars($card['headline']); ?>" class="input input-bordered" required>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Company Name</span></label>
                <input type="text" name="company" value="<?php echo htmlspecialchars($card['company']); ?>" class="input input-bordered">
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-control">
                    <label class="label"><span class="label-text">Phone Number</span></label>
                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($card['phone']); ?>" class="input input-bordered">
                </div>
                 <div class="form-control">
                    <label class="label"><span class="label-text">Website URL</span></label>
                    <input type="url" name="website" value="<?php echo htmlspecialchars($card['website']); ?>" class="input input-bordered">
                </div>
            </div>
            <div class="form-control">
                <label class="label"><span class="label-text">Address</span></label>
                <textarea name="address" class="textarea textarea-bordered h-24"><?php echo htmlspecialchars($card['address']); ?></textarea>
            </div>
             <div class="grid md:grid-cols-2 gap-4">
                <div class="form-control">
                    <label class="label"><span class="label-text">LinkedIn Profile URL</span></label>
                    <input type="url" name="linkedin" value="<?php echo htmlspecialchars($social['linkedin']); ?>" class="input input-bordered">
                </div>
                 <div class="form-control">
                    <label class="label"><span class="label-text">Twitter Profile URL</span></label>
                    <input type="url" name="twitter" value="<?php echo htmlspecialchars($social['twitter']); ?>" class="input input-bordered">
                </div>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="form-control">
                    <label class="label"><span class="label-text">Theme Color</span></label>
                    <input type="color" name="theme_color" value="<?php echo htmlspecialchars($card['theme_color']); ?>" class="input input-bordered">
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text">Company Logo</span></label>
                    <?php if ($card['logo_image']): ?>
                        <img src="/public/uploads/<?php echo htmlspecialchars($card['logo_image']); ?>" alt="Company Logo" class="w-32 my-2">
                    <?php endif; ?>
                    <input type="file" name="logo_image" class="file-input file-input-bordered w-full">
                </div>
            </div>
            <div class="card-actions justify-end mt-6">
                <a href="/user/index.php" class="btn btn-ghost">Back to Dashboard</a>
                <button type="submit" class="btn btn-primary">Save Card Details</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>