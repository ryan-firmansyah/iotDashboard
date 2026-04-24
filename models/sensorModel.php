<?php
// models/SensorModel.php
require_once __DIR__ . '/../config/database.php';

class SensorModel {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Ambil data terbaru dari masing-masing sensor
    public function getLatest() {
        $stmt = $this->pdo->query("
            SELECT sensor_type, value 
            FROM sensor_readings 
            WHERE (sensor_type, created_at) IN (
                SELECT sensor_type, MAX(created_at) 
                FROM sensor_readings 
                GROUP BY sensor_type
            )
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Ambil riwayat 10 data terakhir untuk grafik (misal untuk suhu)
    // models/SensorModel.php (bagian method getHistory)
    public function getHistory($sensorType = 'suhu', $limit = 10) {
        // Pastikan limit adalah integer untuk keamanan
        $limit = (int) $limit;
        $stmt = $this->pdo->prepare("
            SELECT value, created_at 
            FROM sensor_readings 
            WHERE sensor_type = ? 
            ORDER BY created_at DESC 
            LIMIT $limit
        ");
        $stmt->execute([$sensorType]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Balik urutan agar ascending (dari lama ke baru) untuk grafik
        return array_reverse($rows);
    }
    
    // Simpan data sensor baru (dari simulator)
    public function insertReading($sensorType, $value) {
        $stmt = $this->pdo->prepare("INSERT INTO sensor_readings (sensor_type, value) VALUES (?, ?)");
        return $stmt->execute([$sensorType, $value]);
    }
    
    // Dapatkan status saklar saat ini
    public function getSwitchState() {
        $stmt = $this->pdo->query("SELECT state FROM switch_state ORDER BY id DESC LIMIT 1");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (bool)$row['state'] : false;
    }
    
    // Update status saklar
    public function updateSwitchState($state) {
        $stmt = $this->pdo->prepare("UPDATE switch_state SET state = ? WHERE id = (SELECT id FROM (SELECT id FROM switch_state ORDER BY id DESC LIMIT 1) AS tmp)");
        return $stmt->execute([$state ? 1 : 0]);
    }
}
?>