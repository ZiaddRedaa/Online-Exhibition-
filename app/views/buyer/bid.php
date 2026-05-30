<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bid on Artwork</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/header.css">
    <link rel="stylesheet" href="../../../public/assets/css/bids.css">
    <link rel="icon" type="image/png" href="../../../public/assets/img/icon.png">
</head>
<body>
       <?php
        include_once dirname(__DIR__, 2) . '/helpers/Auth.php';

        if (Auth::role("admin") && Auth::role("artist")){
            header("Location: ../error/index.php") ; 
        }
     ?>
    <header id="header">
        <div class="header-container">
            <div class="right-section">
                <nav>
                    <a href="index.php" class="here">Home</a>
                    <a href="about.php">About Us</a>
                    <a href="wall.php" >Exhibition</a>
                </nav>
            </div>
            <div class="logo-center">
                <img src="../../../public/assets/img/Gemini_Generated_Image_wdfsbtwdfsbtwdfs.png" alt="">
            </div>
            <div class="left-section">
                <?php
                    include_once dirname(__DIR__, 2) . '/helpers/Auth.php';
                    if (Auth::check()) {?>
                    <div class="profile-icon bord" title="Profile" id="profileIcon" >
                    <button><i class="fa-solid fa-user"></i></button>
                </div>
                    <?php } else { ?>
                        <div class="auth-buttons">
                    <button id="lo" class="auth-btn">Login</button>
                    <button id="so" class="auth-btn primary">Sign Up</button>
                </div>
                    <?php } ?>
                <div class="bord">
                    <button id="dark">
                        <i class="far fa-moon"></i>
                        <i class="far fa-sun"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>
    <?php
        include_once dirname(__DIR__, 2) . '/helpers/Auth.php';
        include_once dirname(__DIR__, 2) . '/models/Category.php';
        include_once dirname(__DIR__, 2) . '/models/ArtworkTag.php';
        include_once dirname(__DIR__, 2) . '/models/Artwork.php';
        include_once dirname(__DIR__, 2) . '/models/History.php';
        include_once dirname(__DIR__, 2) . '/models/Artist.php';
        include_once dirname(__DIR__, 2) . '/models/Bid.php';
        $categories = new Category();
        $artworkTags = new ArtworkTag();
        $artworks = new Artwork();
        $history = new History();
        $artist = new Artist ();
        $bid = new Bid();
        $getid = $_GET['i'];
        $iId = null ; 
        $bb = null;
        $artworkData = $artworks->getArtworkById($getid);
        if (!$bid->ishere($getid)) {
            $bid->createBid($getid,  $artworkData['initial_price']);
            $iId = $bid->getLastId();
            $bb = $bid->getBidsByArtwork($getid);
        }
        else {
            $bb = $bid->getBidsByArtwork($getid);
            $iId = $bb[0]['id'];   
        }
    ?>
    <main class="bid-container">
        <div class="bid-content">
            <section class="artwork-section">
                <div class="artwork-image-container">
                    <img src="../../../public/assets/img/<?php echo htmlspecialchars($artworkData['image_url']); ?>" alt="Artwork" class="artwork-image">
                </div>
                <div class="artwork-info">
                    <div class="info-row">
                            <label>Artist Name:</label>
                            <p class="artist-name"><?php
                            $name = $artist->getUserById($artworkData['artist_national_id']);
                            echo htmlspecialchars($name['name']);
                        ?></p>
                    </div>
                    <div class="info-row">
                        <label>Category:</label>
                        <p class="category"><?php
                        $namecati = $categories->getCategoryById($artworkData['category_id']);
                        echo htmlspecialchars($namecati['name']);
                        ?></p>
                    </div>
                    <div class="info-row">
                        <label>Tags:</label>
                        <div class="tags-container">
                            <?php 
                            $tags = $artworkTags->getTagsByArtworkId($artworkData['id']);
                            foreach ($tags as $tag) {
                            ?>
                            <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="info-row">
                        <label>Artwork Title:</label>
                        <p class="artwork-title"><?php echo htmlspecialchars($artworkData['title']); ?> </p>
                    </div>
                    <div class="info-row">
                        <label>Description:</label>
                        <p class="artwork-description"><?php echo htmlspecialchars($artworkData['description']); ?></p>
                    </div>
                </div>
            </section>
            <section class="bidding-section">
                <div class="auction-status">
                    <h2>Auction Details</h2>
                    <div class="status-item">
                        <label>Current Highest Bid:</label>
                        <p class="current-price">$<?php echo htmlspecialchars($bb[0]['amount']); ?></p>
                    </div>
                    <div class="status-item">
                        <label>Starting Price:</label>
                        <p class="starting-price">$ <?php echo htmlspecialchars($artworkData['initial_price']); ?></p>
                    </div>
                    <div class="auction-timeline">
                        <div class="timeline-item">
                            <label><i class="fas fa-calendar-check"></i> Start Date:</label>
                            <p class="start-date"><?php echo htmlspecialchars($artworkData['start_time']); ?>   </p>
                        </div>
                        <div class="timeline-item">
                            <label><i class="fas fa-calendar-times"></i> End Date:</label>
                            <p class="end-date"><?php echo htmlspecialchars($artworkData['end_time']); ?></p>
                        </div>
                        <div class="time-remaining">
                            <i class="fas fa-hourglass-end"></i>
                            <span class="countdown"><?php 
                           $now = new DateTime();
                            $start = new DateTime($artworkData["start_time"]);
                            $end = new DateTime($artworkData["end_time"]);
                            if ($now > $end) {
                                echo "The auction ended";
                            }
                            else if ($now < $start) {
                                echo "The auction not started";
                            }
                            else {
                                $interval = $now->diff($end);
                                echo htmlspecialchars($interval->format('%a days %h hours remaining'));
}

                            ?></span>
                        </div>
                    </div>
                    <div class="winner-info">
                        <label>Current Leading Bidder:</label>
                        <div class="winner-card">
                            <i class="fas fa-crown"></i>
                            <p class="winner-name"><?php
                            $winn = $artist->getUserById($artworkData["winner_national_id"]);
                            echo htmlspecialchars($winn["name"] ?? null ) ;?></p>
                            <p class="winner-bid">Bid: $<?php
                                echo htmlspecialchars($bb[0]['amount']);?> </p>
                        </div>
                    </div>
                </div>
                <div class="bidding-form">
                    <h3>Place Your Bid</h3>
                    <div class="bid-input-group">
                        <label for="bidAmount">Your Bid Amount:</label>
                        <div class="input-wrapper">
                            <form action="" method="post">
                            <input 
                                type="number" 
                                id="bidAmount" 
                                placeholder="Minimum up 10$" 
                                class="bid-input"
                                name="bidAmount"
                            >
                        </div>
                        <p class="bid-note">Minimum bid: $<?php echo htmlspecialchars($bb[0]["amount"] + 10) ?> (current bid + increment)</p>
                    </div>
                    <div class="bid-actions">
                        <button class="btn-place-bid" >
                            <i class="fas fa-gavel"></i> Place Bid
                        </button>
                    </div>
                    </form>
                </div>
            </section>
        </div>
        <?php
            $showComment = null ; 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $amount = $_POST['bidAmount'];
                if (Auth::check()) {
                    $user = Auth::user();
                    $userId = $user['national_id'];
                    if ($amount < $bb[0]['amount'] + 10) {
                        echo "<script>alert('Your bid must be at least $10 higher than the current highest bid.');</script>";
                        exit();
                    }
                    else if ($start> $now){
                        echo '<script>alert("The action not start");</script>' ; 
                    }
                    else if ($end < $now) {
                        echo '<script>alert("The action ended");</script>' ; 
                    }
                    else {
                        $history->logAction($userId, $iId, $amount);
                        $artworks->updateWinner($userId , $getid) ;
                        $history->updateAmount($amount ,$getid );
                    }
                } else {
                    echo "<script>alert('You must be logged in to place a bid.');
                    window.location.href = '../auth/login.php'</script>";
                    exit();
                }
            }
            ?>
        <section class="bidding-history">
            <div class="history-header">
                <h2><i class="fas fa-history"></i> Bidding History</h2>
                <p class="history-subtitle">All bids placed on this artwork</p>
            </div>
            <div class="history-table-wrapper">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Bidder Name</th>
                            <th>Bid Amount</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $bids = $history->getAllHistoryById($iId);
                            for ($i = 0 ; $i < count($bids) ; $i++) {
                                $bidder = $artist->getUserById($bids[$i]['user_id']);
                                if ($i == 0) {
                        ?>
                        <tr class="current-winner">
                            
                            <td>
                                <span class="bidder-badge">
                                    <i class="fas fa-crown"></i> <?php echo htmlspecialchars($bidder['name']); ?>
                                </span>
                            </td>
                            <td class="bid-amount">$<?php echo htmlspecialchars($bids[$i]['comment']); ?></td>
                            <td><?php echo htmlspecialchars($bids[$i]['created_at'])?></td>
                            <td><span class="badge-winning">Winning</span></td>
                        </tr>  <?php } elseif ($i + 1 == count($bids) ) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($bidder['name']); ?></td>
                                <td class="bid-amount">$<?php echo htmlspecialchars($bids[$i]['comment']); ?></td>
                                <td><?php echo htmlspecialchars($bids[$i]['created_at'])?></td>
                                <td><span class="badge-started">Started</span></td>
                            </tr>
                            <?php } else {   ?>
                        <tr>
                            <td><?php echo htmlspecialchars($bidder['name']); ?></td>
                            <td class="bid-amount">$<?php echo htmlspecialchars($bids[$i]['comment']); ?></td>
                            <td><?php echo htmlspecialchars($bids[$i]['created_at'])?></td>
                            <td><span class="badge-outbid">Outbid</span></td>
                        </tr>
                        <?php } } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <script src="../../../public/assets/js/dark.js"></script>
    <script src="../../../public/assets/js/lo.js"></script>
</body>
</html>