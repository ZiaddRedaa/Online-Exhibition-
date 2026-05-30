
<?php
require_once dirname(__DIR__, 2) . "/models/Artwork.php";
require_once dirname(__DIR__, 2) . "/core/Database.php";

header('Content-Type: application/json');

try {
    $artwork = new artwork();

    $artwork_id = intval($_POST['artwork_id'] ?? 0);
    $buyer_national_id = trim($_POST['buyer_national_id'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);

    // Validate inputs
    if (!$artwork_id) {
        throw new Exception("Invalid artwork ID");
    }
    if (!$buyer_national_id) {
        throw new Exception("Invalid buyer ID");
    }
    if ($amount <= 0) {
        throw new Exception("Invalid bid amount");
    }

    // Check if artwork exists
    $art = $artwork->getArtworkById($artwork_id);
    if (!$art) {
        throw new Exception("Artwork not found");
    }

    // Check if bid amount is higher than current bid
    $latestBid = $artwork->getLatestBid($artwork_id) ?? $art['initial_price'];
    if ($amount <= $latestBid) {
        throw new Exception("Bid amount must be higher than current bid ($" . $latestBid . ")");
    }

    // Place the bid
    $success = $artwork->placeBid($artwork_id, $buyer_national_id, $amount);
    if ($success) {
        echo json_encode(["status" => "success", "message" => "Bid placed successfully"]);
    } else {
        throw new Exception("Failed to place bid in database");
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
