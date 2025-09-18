<?php
require_once '../config/database.php';
// This include will start session and check if user is logged in
require_once '../includes/auth_check.php';

// Fetch the user's card id to create a link to the public card
$stmt = $pdo->prepare("SELECT id FROM digital_cards WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$card = $stmt->fetch();
$card_id = $card['id'] ?? null;
?>
<?php include '../includes/header.php'; ?>

<div class="prose max-w-none">
    <h1>Welcome to Your Dashboard, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    <p>From here, you can manage your personal profile and your digital visiting card.</p>
</div>

<div class="grid md:grid-cols-2 gap-6 mt-8">
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title">Manage Your Profile</h2>
            <p>Update your name, email, password, and profile picture.</p>
            <div class="card-actions justify-end">
                <a href="/user/profile.php" class="btn btn-primary">Edit Profile</a>
            </div>
        </div>
    </div>
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title">Manage Your Digital Card</h2>
            <p>Edit the content and appearance of your public visiting card.</p>
            <div class="card-actions justify-end">
                <?php if ($card_id): ?>
                    <a href="/view_card.php?id=<?php echo $card_id; ?>" target="_blank" class="btn btn-ghost">View Card</a>
                <?php endif; ?>
                <a href="/user/card.php" class="btn btn-primary">Edit Card</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>