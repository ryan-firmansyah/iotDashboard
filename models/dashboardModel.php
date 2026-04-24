<?php
// models/DashboardModel.php
require_once __DIR__ . '/../config/database.php';

class DashboardModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Ambil semua card terurut berdasarkan posisi
    public function getAllCards() {
        $stmt = $this->pdo->query("SELECT * FROM dashboard_config ORDER BY position ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Tambah card baru (posisi otomatis di akhir)
    public function addCard($cardType, $cardData) {
        // Dapatkan posisi terakhir
        $stmt = $this->pdo->query("SELECT MAX(position) as maxPos FROM dashboard_config");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $newPos = ($row['maxPos'] ?? 0) + 1;
        
        $stmt = $this->pdo->prepare("INSERT INTO dashboard_config (card_type, card_data, position) VALUES (?, ?, ?)");
        return $stmt->execute([$cardType, json_encode($cardData), $newPos]);
    }
    
    // Hapus card berdasarkan id
    public function deleteCard($id) {
        $stmt = $this->pdo->prepare("DELETE FROM dashboard_config WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // (Opsional) Update posisi jika diperlukan
    public function updatePosition($id, $newPosition) {
        $stmt = $this->pdo->prepare("UPDATE dashboard_config SET position = ? WHERE id = ?");
        return $stmt->execute([$newPosition, $id]);
    }
}
?>