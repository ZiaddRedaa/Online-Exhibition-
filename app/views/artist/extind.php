<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../../public/assets/img/icon.png">
    <title>Extend Auction Time</title>
    <link rel="stylesheet" href="../../../public/assets/css/artist.css">
</head>
<body>
<?php
include_once dirname(__DIR__, 2) . '/helpers/Auth.php';
include_once dirname(__DIR__, 2) . '/models/Artist.php';
include_once dirname(__DIR__, 2) . '/models/Artwork.php';
if (!Auth::role("artist")){
            header("Location: ../error/index.php") ; 
        }
$artist = Auth::user();
$art = new Artist();
$artworkModel = new Artwork();
$artwork_id = intval($_GET['i'] ?? 0);
$artwork = $artworkModel->getArtworkById($artwork_id);
        $now = new DateTime();
        $startTime = new DateTime($artwork["start_time"]); 
        $endTime = new DateTime($artwork["end_time"]); 
        if ($endTime <= $now)  { 
            echo "<script>
                alert('this was Ending ');
                window.location.href = 'index.php';
            </script>";
        }
    else{
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_end_time = $_POST['new_end_time'] ?? '';
    $new_end_time = trim($new_end_time);
    if ($new_end_time === '') {
        echo "<script>alert('Please provide a new end time');</script>";
    } else {
        $new_end_time = str_replace('T', ' ', $new_end_time);
        if (strlen($new_end_time) === 16) $new_end_time .= ':00';
        $ok = $art->extend_date($artwork_id, $artist['national_id'] ?? $artist['id'], $new_end_time);
        if ($ok) {
            echo "<script>alert('Auction end time extended successfully'); window.location.href='index.php';</script>";
            exit;
        } 
    }
}
$prefill = '';
if (!empty($artwork['end_time'])) {
    $prefill = substr($artwork['end_time'], 0, 16); 
    $prefill = str_replace(' ', 'T', $prefill);
}
?>
<nav>
    <div class="logo"><h2>Hello <?php echo htmlspecialchars($artist['name']); ?></h2></div>
    <ul>
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="../auth/login.php">Logout</a></li>
    </ul>
</nav>
<div class="container">
    <a href="index.php" class="btn">&larr; Back to Dashboard</a>
    <div class="form-card">
        <h2>Extend Auction End Time</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label>Current End Time</label>
                <input type="text" value="<?php echo htmlspecialchars($artwork['end_time']); ?>" disabled>
            </div>
            <div class="form-group">
                <label>New End Time</label>
                <input type="datetime-local" name="new_end_time" value="<?php echo htmlspecialchars($prefill); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Extend</button>
        </form>
    </div>
</div>
<footer>
    <p>Copyright &copy; 2025 ArtAuction System</p>
</footer>
<?php } ?>
</body>
</html>