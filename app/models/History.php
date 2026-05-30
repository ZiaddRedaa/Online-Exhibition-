<?php  
require_once dirname(__DIR__, 2) . "/core/Database.php";

class History{
    private $db;
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    public function logAction($userId = null, $bid, $amount)
    {
        $stmt = $this->db->prepare("INSERT INTO history (user_id, bid_id, comment, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sii", $userId, $bid, $amount );
        return $stmt->execute();
    }
    public function ishere($bid)
    {
        $stmt = $this->db->prepare("SELECT * FROM history WHERE bid_id = ?");
        $stmt->bind_param("i", $bid);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
    public function getUserHistory($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM history WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getAllHistoryById($bid)
    {
        $sql = "SELECT * FROM history WHERE bid_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $bid);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function updateAmount ($amount , $id){
        $sql = "UPDATE bids SET amount = ? 
        WHERE artwork_id = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("ii",$amount, $id);
        return $stmt->execute();
    }
    public function getLastId()
    {
        return $this->db->insert_id;
    }
}