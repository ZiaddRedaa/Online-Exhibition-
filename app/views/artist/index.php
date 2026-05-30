<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artist Dashboard</title>
    <link rel="icon" type="image/png" href="../../../public/assets/img/icon.png">
    <link rel="stylesheet" href="../../../public/assets/css/artist.css">
</head>
<body>

        <?php
        include_once dirname(__DIR__, 2) . '/helpers/Auth.php';
        include_once dirname(__DIR__, 2) . '/models/Artist.php';
        include_once dirname(__DIR__, 2) . '/models/Category.php';
        if (!Auth::role("artist")){
            header("Location: ../error/index.php") ; 
        }
        $artist = Auth::user();
        $art = new Artist(); 
        $cat = new Category();
    ?>
    <nav>
        <div class="logo"><h2>Hell <?php echo htmlspecialchars($artist['name']); ?></h2></div>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="../auth/login.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="header-section">
            <h2>My Artworks</h2>
            <a href="add.php" class="btn btn-primary">Add New Artwork +</a>
        </div>
        <div class="alert alert-warning">
            <strong>Note:</strong> Newly added artworks will remain <u>Pending</u> until an Admin approves them.
        </div>
        <table>
            <thead>
                <tr>
                    <th width="10%">Image</th>
                    <th width="20%">Artwork Info</th>
                    <th width="15%">Price</th>
                    <th width="20%">Auction Period</th>
                    <th width="10%">Status</th>
                    <th width="15%">Winner / Bids</th>
                    <th width="10%">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include_once dirname(__DIR__, 2) . '/models/Artist.php';
                $art = new Artist();
                $arr = $art->getArtworksByArtist($artist['national_id']);
                foreach ($arr as $artwork) {    
                    $is_running = ($artwork['start_time'] < date("Y-m-d H:i:s") && $artwork['end_time'] > date("Y-m-d H:i:s"));
                    $is_not_started = ($artwork['start_time'] > date("Y-m-d H:i:s"));
                    $status_badge = ($artwork['status'] == 'approved') ? 'badge-approved' : (($artwork['status'] == 'pending') ? 'badge-pending' : 'badge-rejected');
                ?>
                <tr>
                    <td>
                        <img src="../../../public/assets/img/<?php echo htmlspecialchars($artwork['image_url']); ?>" class="img-thumbnail" alt="Art">
                    </td>
                    <td>
                        <strong><?php echo htmlspecialchars($artwork['title']); ?></strong><br>
                        <small class="text-muted">Category: <?php 
                        $ceti = $cat->getcategoryById($artwork['category_id']);
                        echo htmlspecialchars($ceti['name']); ?></small>
                    </td>
                    <td>
                        <strong>Start:</strong> $<?php echo htmlspecialchars($artwork['initial_price']); ?><br>
                        <small>Highest Bid: N/A</small>
                    </td>
                    <td>
                        <small>Start: <?php echo htmlspecialchars($artwork['start_time']); ?></small><br>
                        <small>End: <?php echo htmlspecialchars($artwork['end_time']); ?></small>
                    </td>
                    <td>
                        <span class="badge <?php echo $status_badge; ?>">
                            <?php echo ucfirst($artwork['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($is_running) { ?>
                            <span class="text-success">Running...</span>
                        <?php } elseif ($is_not_started) { ?>
                            <span class="text-success">Not Started</span>
                        <?php } else { ?>
                            <span class="text-danger">Ended</span>
                            <br>
                            <a style="text-decoration : none ; color : brown; font-weight: 800; " href="who.php?i=<?php echo htmlspecialchars($artwork['id']); ?> ">Who winner</a>
                        <?php } ?>
                    </td>
                    <td>
                        <a href="edit.php?i=<?php echo htmlspecialchars($artwork['id']); ?>" class="btn btn-success btn-sm">Edit</a>
                        <form action="" method="POST" style="display:inline;">
                            <input type="hidden" name="delete" value="<?php echo htmlspecialchars($artwork['id']); ?>">
                        <button class="btn btn-danger delete-btn btn-sm" data-id="<?php echo htmlspecialchars($artwork['id']); ?>">Delete</button>
                        </form>
                        <br>
                        <a href="extind.php?i=<?php echo htmlspecialchars($artwork['id']); ?>" class="btn btn-extend">Extend Time +</a>
                    </td>
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
                        $artwork_id = $_POST['delete'];
                        $art->deletepost($artwork_id);
                        echo "<script>alert('Artwork deleted successfully');</script>";
                    }
                    ?>
                </tr>
                <?php } ?>

            </tbody>
        </table>
    </div>
    <footer>
        <p>Copyright &copy; 2025 ArtAuction System</p>
    </footer>
</body>
</html>