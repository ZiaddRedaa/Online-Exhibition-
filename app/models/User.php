<?php
include dirname(__DIR__, 2) . "/core/Database.php";
class User
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function createUser($name, $city, $email, $password, $role ,$phone, $national_id)
    {
        $sql = "INSERT INTO users (name, city, email, password_hash, role, phone, national_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssssss", $name, $city, $email, $password, $role, $phone, $national_id);
        return $stmt->execute();
    }
    public function getUserById($id)
    {
        $sql = "SELECT * FROM users WHERE national_id = ?";
        $stmt = $this->db->prepare($sql);

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
    public function getAllUsers()
    {
        $sql = "SELECT * FROM users ORDER BY national_id DESC";
        $result = $this->db->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function updateUser($id, $name, $age, $email)
    {
        $sql = "UPDATE users 
                SET name = ?, age = ?, email = ?
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sisi", $name, $age, $email, $id);
        return $stmt->execute();
    }
    public function deleteUser($id)
    {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
