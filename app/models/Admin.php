<?php
include_once 'User.php';
class Admin extends User {
    public function __construct()
    {
        parent::__construct();
    }
    public function approveArtist($artist_national_id) {
        $sql = "UPDATE users SET is_agree = approved WHERE national_id = ? AND role = 'artist'";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("s", $artist_national_id);
        return $stmt->execute();
    }
    public function rejectArtist($artist_national_id) {
        $sql = "DELETE FROM users WHERE national_id = ? AND role = 'artist' AND is_agree = 'pending'";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("s", $artist_national_id);
        return $stmt->execute();
    }
    public function approveArtwork($artwork_id) {
        $sql = "UPDATE artworks SET status = 'approved' WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $artwork_id);
        return $stmt->execute();
    }
    public function rejectArtwork($artwork_id) {
        $sql = "UPDATE artworks SET status = 'rejected' WHERE id = ? AND status = 'pending'";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $artwork_id);
        return $stmt->execute();
    }
    public function deleteWallPost($post_id) {
        $sql = "DELETE FROM artworks WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $post_id);
        return $stmt->execute();
    }
    public function getPendingArtists() {
        $sql = "SELECT * FROM users WHERE role = 'artist' AND is_agree = 'pending'";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    public function getPendingArtworks() {
        $sql = "SELECT * FROM artworks WHERE status = 'pending'";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}