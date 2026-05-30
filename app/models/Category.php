<?php  
require_once dirname(__DIR__, 2) . "/core/Database.php";

class category{
    private $db;
       
    public function __construct(){
        $this->db = Database::getInstance()->getConnection();
    }
    public function getAllcategory()
    {
        $sql = "SELECT * FROM categories ORDER BY id DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getcategoryById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    public function createcategory($name)
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        return $stmt->execute();
    }
    public function lastInsertId()
    {
        return $this->db->insert_id;
    }

  
}