<?php
/**
 * Music Model
 * Handles music/song lyrics database operations
 */

require_once __DIR__ . '/BaseModel.php';

class Music extends BaseModel {
    protected $table = 'musics';
    
    /**
     * Find all records (overridden to add ordering)
     */
    public function findAll($limit = null, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Find music by title
     */
    public function findByTitle($title) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE title LIKE ? ORDER BY title");
        $stmt->execute(["%$title%"]);
        return $stmt->fetchAll();
    }
    
    /**
     * Find music by artist
     */
    public function findByArtist($artist) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE artist LIKE ? ORDER BY title");
        $stmt->execute(["%$artist%"]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get published songs
     */
    public function getPublished() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE status = 'published' ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get songs by genre
     */
    public function getByGenre($genre) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE genre = ? ORDER BY title");
        $stmt->execute([$genre]);
        return $stmt->fetchAll();
    }
    
    /**
     * Search songs
     */
    public function search($query) {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE title LIKE ? OR artist LIKE ? OR album LIKE ? OR lyrics LIKE ?
            ORDER BY title
        ");
        $searchTerm = "%$query%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
    
    /**
     * Count total records
     */
    public function countAll() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        $result = $stmt->fetch();
        return (int)$result['total'];
    }
    
    /**
     * Get music statistics
     */
    public function getStats() {
        $stats = [];
        
        // Total songs
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        $stats['total'] = $stmt->fetch()['total'];
        
        // Published songs
        $stmt = $this->db->query("SELECT COUNT(*) as published FROM {$this->table} WHERE status = 'published'");
        $stats['published'] = $stmt->fetch()['published'];
        
        // Draft songs
        $stmt = $this->db->query("SELECT COUNT(*) as draft FROM {$this->table} WHERE status = 'draft'");
        $stats['draft'] = $stmt->fetch()['draft'];
        
        // Songs by genre
        $stmt = $this->db->query("SELECT genre, COUNT(*) as count FROM {$this->table} WHERE genre IS NOT NULL GROUP BY genre");
        $stats['by_genre'] = $stmt->fetchAll();
        
        // Songs by artist
        $stmt = $this->db->query("SELECT artist, COUNT(*) as count FROM {$this->table} GROUP BY artist ORDER BY count DESC LIMIT 5");
        $stats['by_artist'] = $stmt->fetchAll();
        
        return $stats;
    }
}
