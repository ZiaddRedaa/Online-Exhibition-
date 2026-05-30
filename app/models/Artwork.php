<?php  
require_once dirname(__DIR__, 2) . "/core/Database.php";

class artwork{
private $db;
public function __construct()
{
    $this->db = Database::getInstance()->getConnection();
}
public function getAllArtwork()
{
    $sql = "SELECT * FROM artworks ORDER BY id DESC";
    $result = $this->db->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}
public function getArtistNameByArtworkId($artwork_id)
{
    $sql = " SELECT u.name AS artist_name
            FROM artworks a
            JOIN users u ON a.artist_national_id = u.national_id
            WHERE a.id = ?
            LIMIT 1 ";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $artwork_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row ? $row['artist_name'] : null;
}
    public function getArtworkById($artwork_id)
    {
        $sql = "SELECT * FROM artworks WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $artwork_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc(); 
    }
    public function lastInsertId()
    {
        return $this->db->insert_id;
    }
    public function getLatestBid($artwork_id): ?float
{
    $sql = "SELECT amount FROM bids WHERE artwork_id = ? ORDER BY bid_time DESC LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $artwork_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['amount'] ?? null;
}
    public function getAllBids($artwork_id): array
{
    $sql = "SELECT b.amount, b.bid_time, u.name AS buyer_name
            FROM bids b
            JOIN users u ON b.buyer_national_id = u.national_id
            WHERE b.artwork_id = ?
            ORDER BY b.bid_time DESC";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $artwork_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

public function updateWinner( $winner, $artId ){
        $sql = "UPDATE artworks SET winner_national_id = ? 
        WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("si", $winner , $artId);
        return $stmt->execute();
}
}