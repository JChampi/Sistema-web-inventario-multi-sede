<?php
class StockController extends Controller {
    private $stockModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'auth');
            exit;
        }
        $this->stockModel = $this->model('Stock');
    }

    public function index() {
        $kardex = $this->stockModel->getKardexGlobal();
        $stockActual = $this->stockModel->getStockActual();
        
        $data = [
            'title' => 'Kardex y Control de Almacén',
            'kardex' => $kardex,
            'stockActual' => $stockActual
        ];
        $this->view('stock/index', $data);
    }
}
