<?php
require_once 'config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(404);
    die('Card not found.');
}

$card_id = (int)$_GET['id'];

// Fetch card and user data
$stmt = $pdo->prepare("
    SELECT dc.*, u.name as user_name, u.profile_picture 
    FROM digital_cards dc
    JOIN users u ON dc.user_id = u.id
    WHERE dc.id = ?
");
$stmt->execute([$card_id]);
$card = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$card) {
    http_response_code(404);
    die('Card not found.');
}
$social = $card['social_links'] ? json_decode($card['social_links'], true) : [];
?>
<!DOCTYPE html>
<html lang="en" data-theme="emerald">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Card for <?php echo htmlspecialchars($card['user_name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        /* Apply the dynamic theme color from the DB */
        .card-dynamic-bg {
            background-color: <?php echo htmlspecialchars($card['theme_color']); ?>;
            /* Simple logic to make text white or black based on background brightness */
            color: <?php
                $hex = ltrim($card['theme_color'], '#');
                $r = hexdec(substr($hex,0,2));
                $g = hexdec(substr($hex,2,2));
                $b = hexdec(substr($hex,4,2));
                echo (($r*0.299 + $g*0.587 + $b*0.114) > 186) ? '#000000' : '#FFFFFF';
            ?>;
        }
    </style>
</head>
<body class="min-h-screen bg-base-200 flex items-center justify-center p-4">
    <div class="card w-full max-w-md shadow-2xl card-dynamic-bg">
        <div class="card-body items-center text-center">
            <?php if ($card['profile_picture']): ?>
                <div class="avatar">
                    <div class="w-24 rounded-full ring ring-primary ring-offset-base-100 ring-offset-2">
                        <img src="/public/uploads/<?php echo htmlspecialchars($card['profile_picture']); ?>" alt="Profile Picture"/>
                    </div>
                </div>
            <?php endif; ?>

            <h1 class="card-title text-3xl mt-4"><?php echo htmlspecialchars($card['user_name']); ?></h1>
            <h2 class="text-xl opacity-80"><?php echo htmlspecialchars($card['headline']); ?></h2>
            
            <?php if ($card['company']): ?>
                <p class="font-bold mt-2"><?php echo htmlspecialchars($card['company']); ?></p>
            <?php endif; ?>

            <div class="divider my-4"></div>

            <div class="w-full text-left space-y-2">
                <?php if ($card['phone']): ?>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($card['phone']); ?></p>
                <?php endif; ?>
                <?php if ($card['website']): ?>
                    <p><strong>Web:</strong> <a href="<?php echo htmlspecialchars($card['website']); ?>" target="_blank" class="link"><?php echo htmlspecialchars($card['website']); ?></a></p>
                <?php endif; ?>
                 <?php if ($card['address']): ?>
                    <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($card['address'])); ?></p>
                <?php endif; ?>
            </div>

            <?php if ($card['logo_image']): ?>
                <img src="/public/uploads/<?php echo htmlspecialchars($card['logo_image']); ?>" alt="Company Logo" class="max-w-xs w-40 mt-6">
            <?php endif; ?>

             <div class="card-actions justify-center mt-6">
                <?php if (!empty($social['linkedin'])): ?>
                    <a href="<?php echo htmlspecialchars($social['linkedin']); ?>" target="_blank" class="btn btn-outline">LinkedIn</a>
                <?php endif; ?>
                <?php if (!empty($social['twitter'])): ?>
                    <a href="<?php echo htmlspecialchars($social['twitter']); ?>" target="_blank" class="btn btn-outline">Twitter</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>