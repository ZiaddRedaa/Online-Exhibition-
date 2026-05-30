<?php
require_once dirname(__DIR__, 2) . "/core/Database.php";
class Bid{
    private $db;
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    public function createBid($artwork_id, $amount)
    {
        $stmt = $this->db->prepare("INSERT INTO bids (artwork_id,  amount, bid_time) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $artwork_id,  $amount);
        return $stmt->execute();
    }
    public function getLastId ()
    {
        return $this->db->insert_id;    
    }
    public function ishere($bid)
    {
        $stmt = $this->db->prepare("SELECT * FROM bids WHERE artwork_id = ?");
        $stmt->bind_param("i", $bid);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
    public function getBidsByArtwork($artwork_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM bids WHERE artwork_id = ? ORDER BY amount DESC");
        $stmt->bind_param("i", $artwork_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function updateWinner($artwork_id, $buyer_national_id)
    {
        $stmt = $this->db->prepare("UPDATE artworks SET winner_national_id = ? WHERE id = ?");
        $stmt->bind_param("si", $buyer_national_id, $artwork_id);
        return $stmt->execute();
    }

    
}
?>