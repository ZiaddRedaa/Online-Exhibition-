<?php
class ArtworkTag{
    private $db;
public function __construct()
    {
        // Use the Singleton
        $this->db = Database::getInstance()->getConnection();
    }
    public function addTagToArtwork($artworkId, $tagId)
    {
        $stmt = $this->db->prepare("INSERT INTO artwork_tags (artwork_id, tag_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $artworkId, $tagId);
        return $stmt->execute();
    }

    public function getTagsByArtwork($artworkId)
    {
        $stmt = $this->db->prepare("SELECT t.id, t.name FROM tags t JOIN artwork_tags at ON t.id = at.tag_id WHERE at.artwork_id = ?");
        $stmt->bind_param("i", $artworkId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function deleteTagsByArtwork($artworkId)
    {
        $stmt = $this->db->prepare("DELETE FROM artwork_tags WHERE artwork_id = ?");
        $stmt->bind_param("i", $artworkId);
        return $stmt->execute();
    }
    public function getTagsByArtworkId($artwork_id)
    {
        $rows = $this->getTagsByArtwork($artwork_id);
        $names = [];
        if (!is_array($rows) || empty($rows)) {
            return $names;
        }

        foreach ($rows as $r) {
            if (isset($r['name'])) {
                $names[] = $r['name'];
            }
        }

        return $names;
    }
}