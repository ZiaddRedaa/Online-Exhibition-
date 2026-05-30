<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/home.css">
    <link rel="stylesheet" href="../../../public/assets/css/header.css">
    <link rel="stylesheet" href="../../../public/assets/css/profile.css">
    <link rel="icon" type="image/png" href="../../../public/assets/img/icon.png">
</head>
<body>
       <?php
        include_once dirname(__DIR__, 2) . '/helpers/Auth.php';

        if (Auth::role("admin") && Auth::role("artist")){
            header("Location: ../error/index.php") ; 
        }
     ?>
    <?php 
        include_once dirname(__DIR__, 2) . '/helpers/Auth.php';
        $user = Auth::user();
    ?>
    <header id="header">
        <div class="header-container">
            <div class="right-section">
                <nav>
                    <a href="index.php">Home</a>
                    <a href="about.php">About Us</a>
                    <a href="wall.php">Exhibition</a>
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
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="profile-info">
                <h1 id="userName">Welcome <?php echo htmlspecialchars($user['name']); ?></h1>
                <p id="userEmail"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
        </div>
        <div class="profile-section">
            <h2>Personal Information</h2>
            <div class="section-content">
                <div class="user-detail">
                    <span class="detail-label">Full Name:</span>
                    <span class="detail-value" id="fullName"><?php echo htmlspecialchars($user['name']); ?></span>
                </div>
                <div class="user-detail">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value" id="email"><?php echo htmlspecialchars($user['email']); ?></span>
                </div>
                <div class="user-detail">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value" id="phone"><?php echo htmlspecialchars($user['phone']); ?></span>
                </div>
                <div class="user-detail">
                    <span class="detail-label">Location:</span>
                    <span class="detail-value" id="location"><?php echo htmlspecialchars($user['city']); ?></span>
                </div>
            </div>
        </div>
        <div class="profile-actions">
            <form action="" method="post" style="display:inline;">
                <button type="submit" class="btn btn-danger" id="logoutBtn">Logout</button>
            </form>
        </div>
    </div>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        include_once dirname(__DIR__, 2) . '/helpers/Auth.php';
        Auth::logout();
        header("Location: index.php");
        exit;
    } 
    ?>
    <script src="../../../public/assets/js/dark.js"></script>
    <script src="../../../public/assets/js/lo.js"></script>
</body>
</html>