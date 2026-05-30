<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/home.css">
    <link rel="stylesheet" href="../../../public/assets/css/header.css">
    <link rel="stylesheet" href="../../../public/assets/css/login-modal.css">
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
    <section class="hero">
        <video src="../../../public/assets/img/1.mp4" autoplay muted loop class="hero-image"></video>
        <div class="hero-content">
            <h1>FOREVER IS NOW</h1>
            <a href="about.php" class="hero-btn">Discover More</a>
        </div>
    </section>
    <section class="welcome">
        <h2>Welcome To Art</h2>
        <p>
            Welcome to our curated online gallery! 🎨 Explore a diverse collection of original, handcrafted artworks from talented creators. Find the perfect piece to express your style and bring beauty into your world. Start your art journey and own something truly unique today.
        </p>
        <img src="../../../public/assets/img/2.jpg" class="welcome-image">
        <p class="collection-stat">
            Our collection currently contains more than 100,000 works of art and design dating from ancient times to today.
        </p>
    </section>
    <section class="events">
        <div class="events-grid">
            <?php 
                include_once dirname(__DIR__, 2) . '/models/Artwork.php';
                $art = new Artwork() ;
                $artt = $art->getAllArtwork(); 
                for ($i = 0 ; $i < 3 ; $i++){
                    if ($artt[$i]["status"] === "approved"){
            ?>
                <div class="event-card" onclick="location.href = 'wall.php'">
                    <img src="../../../public/assets/img/<?php echo htmlspecialchars($artt[$i]["image_url"]) ; ?>" alt="">
                    <div class="event-overlay">
                        <h3 class="event-title"><?php echo htmlspecialchars($artt[$i]["title"]) ; ?></h3>
                    </div>
                </div>
            <?php }} ?>
        </div>
    </section>
    <section class="press">
        <h2>International & Local</h2>
        <p>International & Local Press</p>
        <p style="font-style: italic; color: #D4AF37;">A closer look on the art</p>
    </section>
    <script src="../../../public/assets/js/home.js"></script>
    <script src="../../../public/assets/js/dark.js"></script>
    <script src="../../../public/assets/js/lo.js"></script>
</body>
</html>