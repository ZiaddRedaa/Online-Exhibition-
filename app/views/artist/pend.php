<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../../../public/assets/img/icon.png">
    <title>Account Pending Approval</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../../../public/assets/css/pend.css">
</head>
<body>
    <div class="pending-container">
        <div class="pending-icon">
            <i class="fas fa-hourglass-half"></i>
        </div>
        <h1>Account Under Review</h1>
        <div class="status-badge">
            <i class="fas fa-clock"></i> Pending Approval
        </div>
        <p class="subtitle">
            Your artist account is currently under review by our admin team. 
            We appreciate your patience while we verify your information and credentials.
        </p>
        <img src="../../../public/assets/img/no.jpeg" alt="Pending approval illustration" class="pending-image">
        <p class="waiting-text">
            <strong>What happens next?</strong>
            <br>Our admin team will review your application and send you an email notification once your account is approved.
        </p>
        <div class="button-group">
            <a href="../auth/login.php" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Return to Login
            </a>
        </div>
    </div>
</body>
</html>