<?php  
require_once dirname(__DIR__, 2) . "/core/Database.php";

class Tag{
    private $db;
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    public function getAlltags()
    {
        $sql = "SELECT * FROM tags ORDER BY id DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function createTag($name)
    {
        $stmt = $this->db->prepare("INSERT INTO tags (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        return $stmt->execute();
    }
    public function getTagNameById($id)
    {
        $stmt = $this->db->prepare("SELECT name FROM tags WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['name'];
        }
        return null;
    }
    public function lastInsertId()
    {
        return $this->db->insert_id;
    }
}
