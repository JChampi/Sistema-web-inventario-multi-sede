<?php
class AdjustmentController extends Controller {
    private $adjustmentModel;

    public function __construct() {
        $this->authorize([1, 2]);
        $this->adjustmentModel = $this->model('Adjustment');
    }

    public function index() {
        $adjustments = $this->adjustmentModel->getAdjustments();
        $data = [
            'title' => 'Mermas y Ajustes de Inventario',
            'adjustments' => $adjustments
        ];
        $this->view('adjustment/index', $data);
    }

    public function create() {
        $products = $this->adjustmentModel->getProductsWithStock();

        $data = [
            'title' => 'Registrar Merma o Ajuste',
            'products' => $products
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $adjData = [
                'producto_id' => trim($_POST['producto_id']),
                'tipo' => trim($_POST['tipo_movimiento']),
                'cantidad' => trim($_POST['cantidad']),
                'motivo' => trim($_POST['motivo'])
            ];

            if ($this->adjustmentModel->executeAdjustment($adjData)) {
                header('Location: ' . BASE_URL . 'adjustment');
            } else {
                die('Error al procesar el ajuste de inventario.');
            }
        } else {
            $this->view('adjustment/create', $data);
        }
    }
}
