<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../../public/assets/img/icon.png">
    <title>Auction Winner</title>
    <link rel="stylesheet" href="../../../public/assets/css/artist.css">
</head>
<body>
<?php
include_once dirname(__DIR__, 2) . '/helpers/Auth.php';
include_once dirname(__DIR__, 2) . '/models/Artwork.php';
include_once dirname(__DIR__, 2) . '/models/User.php';
include_once dirname(__DIR__, 3) . '/core/Database.php';
 if (!Auth::role("artist" )){
            header("Location: ../error/index.php") ; 
        }
$artist = Auth::user();
$artworkModel = new Artwork();

$artwork_id = intval($_GET['i'] ?? 0);
// echo $artwork_id;
$artwork = $artworkModel->getArtworkById($artwork_id);


$winner_nid = $artwork['winner_national_id'] ?? null;
?>

<nav>
    <div class="logo"><h2>Hello <?php echo htmlspecialchars(is_array($artist) ? ($artist['name'] ?? 'Artist') : 'Guest'); ?></h2></div>
    <ul>
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="../auth/login.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <a href="index.php" class="btn">&larr; Back to Dashboard</a>
    <div class="form-card">
        <h2>Auction Winner</h2>

        <?php if (empty($winner_nid)) { ?>
            <div class="alert alert-info">No winner has been declared for this artwork yet.</div>
        <?php } else {
            $u = new User(); 
            $winner = $u->getUserById($winner_nid) ; 

            if (!$winner) {
                echo '<div class="alert alert-warning">Winner national id: ' . htmlspecialchars($winner_nid) . ' (no user record found)</div>';
            } else {
        ?>
                <table>
                    <tr><th>Name</th><td><?php echo htmlspecialchars($winner['name']); ?></td></tr>
                    <tr><th>National ID</th><td><?php echo htmlspecialchars($winner['national_id']); ?></td></tr>
                    <tr><th>Email</th><td><?php echo htmlspecialchars($winner['email']); ?></td></tr>
                    <tr><th>Phone</th><td><?php echo htmlspecialchars($winner['phone']); ?></td></tr>
                    <tr><th>City</th><td><?php echo htmlspecialchars($winner['city']); ?></td></tr>
                </table>
        <?php }
        } ?>
    </div>
</div>
<footer>
    <p>Copyright &copy; 2025 ArtAuction System</p>
</footer>
</body>
</html>