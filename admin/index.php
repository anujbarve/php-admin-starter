<?php
require_once '../config/database.php';
require_once '../includes/admin_check.php';

// Fetch some stats for the dashboard
$user_count = $pdo->query("SELECT count(*) FROM users")->fetchColumn();
$card_count = $pdo->query("SELECT count(*) FROM digital_cards")->fetchColumn();
?>
<?php include '../includes/header.php'; ?>

<div class="prose max-w-none">
    <h1>Admin Dashboard</h1>
    <p>Welcome, Admin! Manage users, cards, and system settings from this central hub.</p>
</div>

<div class="stats shadow w-full mt-8">
    <div class="stat">
        <div class="stat-figure text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <div class="stat-title">Total Users</div>
        <div class="stat-value"><?php echo $user_count; ?></div>
    </div>
    <div class="stat">
        <div class="stat-figure text-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
        </div>
        <div class="stat-title">Digital Cards Created</div>
        <div class="stat-value"><?php echo $card_count; ?></div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6 mt-8">
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title">User Management</h2>
            <p>View, create, edit, and delete user accounts.</p>
            <div class="card-actions justify-end">
                <a href="/admin/users.php" class="btn btn-primary">Manage Users</a>
            </div>
        </div>
    </div>
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title">Card Management</h2>
            <p>View all digital cards in the system.</p>
            <div class="card-actions justify-end">
                <a href="/admin/cards.php" class="btn btn-primary">Manage Cards</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>