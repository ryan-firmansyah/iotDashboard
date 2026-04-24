<?php
// controllers/ConfigController.php
require_once __DIR__ . '/../models/dashboardModel.php';

class ConfigController {
    private $dashboardModel;
    
    public function __construct($pdo) {
        $this->dashboardModel = new DashboardModel($pdo);
    }
    
    // GET: ambil semua card
    public function getConfig() {
        header('Content-Type: application/json');
        $cards = $this->dashboardModel->getAllCards();
        echo json_encode(['success' => true, 'cards' => $cards]);
    }
    
    // POST: tambah card
    public function addCard() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        if (!isset($input['card_type']) || !isset($input['card_data'])) {
            echo json_encode(['success' => false, 'error' => 'Missing fields']);
            return;
        }
        $success = $this->dashboardModel->addCard($input['card_type'], $input['card_data']);
        echo json_encode(['success' => $success]);
    }
    
    // POST: hapus card
    public function deleteCard() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        if (!isset($input['id'])) {
            echo json_encode(['success' => false, 'error' => 'Missing id']);
            return;
        }
        $success = $this->dashboardModel->deleteCard($input['id']);
        echo json_encode(['success' => $success]);
    }
}
?>