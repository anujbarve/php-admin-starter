<?php
require_once '../config/database.php';
require_once '../includes/admin_check.php';

// Fetch all cards with their owner's name
$stmt = $pdo->query("
    SELECT dc.id, dc.headline, dc.company, u.name as owner_name 
    FROM digital_cards dc
    JOIN users u ON dc.user_id = u.id
    ORDER BY dc.id DESC
");
$cards = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Manage Digital Cards</h1>
</div>

<div class="overflow-x-auto bg-base-100 rounded-lg shadow">
    <table class="table">
        <thead>
            <tr>
                <th>Headline</th>
                <th>Company</th>
                <th>Card Owner</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cards as $card): ?>
            <tr>
                <td><?php echo htmlspecialchars($card['headline']); ?></td>
                <td><?php echo htmlspecialchars($card['company']); ?></td>
                <td><?php echo htmlspecialchars($card['owner_name']); ?></td>
                <td>
                    <a href="/view_card.php?id=<?php echo $card['id']; ?>" target="_blank" class="btn btn-xs btn-outline">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>