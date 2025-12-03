<?php 
require_once __DIR__ . '/../../config/db.php';

class Location {
    private $db;
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function getSites($id) {
        $stmt = $this->db->prepare("SELECT id, loc_name, loc_src FROM locations WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $sites = [];
        while ($row = $result->fetch_assoc()) {
            $sites[] = $row;
        }
        return $sites[0] ?? null;
    }
}