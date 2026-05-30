<?php
require_once dirname(__DIR__, 2) . "/models/Artwork.php";
require_once dirname(__DIR__, 2) . "/core/Database.php";

header('Content-Type: application/json');

try {
    $artwork = new artwork();
    $artwork_id = $_GET['artwork_id'] ?? null;

    if ($artwork_id) {
        // Get bids with buyer name
        $bids = $artwork->getAllBids($artwork_id);
        echo json_encode($bids);
    } else {
        echo json_encode(["error" => "Artwork ID missing"]);
    }
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
