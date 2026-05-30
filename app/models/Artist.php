<?php
include_once 'User.php';
class Artist extends User {
    private $approved;
    public function __construct()
    {
        parent::__construct();
    }
    public function postArtwork($artist_national_id, $title, $description, $initial_price, $start_time, $end_time, $image_url = null, $category_id = null) {
        $sql = "INSERT INTO artworks (artist_national_id, title, description, initial_price, start_time, end_time, image_url, category_id, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("sssdsssi", $artist_national_id, $title, $description, $initial_price, $start_time, $end_time, $image_url, $category_id);
        return $stmt->execute();
    }
    public function update_post($artwork_id, $artist_national_id, $title, $description, $initial_price, $start_time, $end_time, $image_url = null, $category_id = null) {
        $sql = "UPDATE artworks SET title = ?, description = ?, initial_price = ?, start_time = ?, end_time = ?, image_url = ?, category_id = ? , status='pending'
        WHERE id = ? AND artist_national_id = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("ssdsssiis", $title, $description, $initial_price, $start_time, $end_time, $image_url, $category_id, $artwork_id, $artist_national_id);
        return $stmt->execute();
    }
    public function deletepost($artwork_id) {
        $sql = "DELETE FROM artworks WHERE id = ? ";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $artwork_id);
        return $stmt->execute();
    }
    public function extend_date($artwork_id, $artist_national_id, $new_end_time) {
        $sql = "UPDATE artworks SET end_time = ? WHERE id = ? AND artist_national_id = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("sis", $new_end_time, $artwork_id, $artist_national_id);
        return $stmt->execute();
    }
    public function whon_won($artwork_id, $artist_national_id) {
        $sql = "SELECT winner_national_id FROM artworks WHERE id = ? AND artist_national_id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param("is", $artwork_id, $artist_national_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $row['winner_national_id'] ? $row['winner_national_id'] : null;
        }
        return null;
    }
    public function getArtworksByArtist($artist_national_id) {
        $sql = "SELECT id, title, description, initial_price, start_time, end_time, image_url, status, category_id, winner_national_id, created_at FROM artworks WHERE artist_national_id = ? ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return [];
        $stmt->bind_param("s", $artist_national_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }
    public function lastInsertId()
    {
        return $this->db->insert_id;
    }
}

?>