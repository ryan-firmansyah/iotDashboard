<?php
// controllers/ApiController.php
require_once __DIR__ . '/../models/sensorModel.php';

class ApiController {
    private $model;
    
    public function __construct($pdo) {
        $this->model = new SensorModel($pdo);
    }
    
    // Endpoint untuk mengambil data terbaru + history + status saklar
    public function getDashboardData() {
        header('Content-Type: application/json');
        
        $latest = $this->model->getLatest();
        $history = $this->model->getHistory('suhu', 10); // ambil history suhu
        $switchState = $this->model->getSwitchState();
        
        // Format data untuk frontend
        $data = [
            'sensors' => [],
            'history' => [
                'labels' => [],
                'values' => []
            ],
            'switch' => $switchState
        ];
        
        foreach ($latest as $s) {
            $data['sensors'][$s['sensor_type']] = (float)$s['value'];
        }
        
        foreach ($history as $row) {
            $data['history']['labels'][] = date('H:i', strtotime($row['created_at']));
            $data['history']['values'][] = (float)$row['value'];
        }
        
        echo json_encode($data);
    }
    
    // Endpoint untuk mengubah status saklar
    public function setSwitch() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        if (isset($input['state'])) {
            $newState = (bool)$input['state'];
            $success = $this->model->updateSwitchState($newState);
            echo json_encode(['success' => $success, 'state' => $newState]);
        } else {
            echo json_encode(['success' => false, 'error' => 'State not provided']);
        }
    }
    
    // Endpoint untuk simulasi generate data sensor acak (opsional, panggil via cron atau timer)
    public function generateSimulatedData() {
        // Ini bisa dipanggil dari scheduler atau dari JavaScript setInterval via AJAX
        $sensors = ['suhu', 'kelembaban', 'cahaya'];
        foreach ($sensors as $sensor) {
            if ($sensor == 'suhu') $value = rand(25, 35);
            elseif ($sensor == 'kelembaban') $value = rand(40, 90);
            else $value = rand(100, 600);
            $this->model->insertReading($sensor, $value);
        }
        echo json_encode(['status' => 'ok']);
    }
}

// Routing sederhana di dalam file ini sebenarnya tidak perlu, karena routing dilakukan di index.php.
?>