<?php
class PurchaseController extends Controller {
    private $purchaseModel;

    public function __construct() {
        $this->authorize([1, 2]);
        $this->purchaseModel = $this->model('Purchase');
    }

    public function index() {
        $purchases = $this->purchaseModel->getPurchases();
        $data = [
            'title' => 'Registro de Compras',
            'purchases' => $purchases
        ];
        $this->view('purchase/index', $data);
    }

    public function create() {
        $suppliers = $this->purchaseModel->getSuppliers();
        $products = $this->purchaseModel->getProducts();

        $data = [
            'title' => 'Ingresar Nueva Compra',
            'suppliers' => $suppliers,
            'products' => $products
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $purchaseData = [
                'proveedor_id' => trim($_POST['proveedor_id']),
                'numero_factura' => trim($_POST['numero_factura']),
                'fecha_compra' => trim($_POST['fecha_compra']),
                'total' => trim($_POST['total']),
                'productos' => $_POST['productos'] ?? [],
                'cantidades' => $_POST['cantidades'] ?? [],
                'precios' => $_POST['precios'] ?? []
            ];

            if ($this->purchaseModel->addPurchase($purchaseData)) {
                header('Location: ' . BASE_URL . 'purchase');
            } else {
                die('Algo salió mal al registrar la compra.');
            }
        } else {
            $this->view('purchase/create', $data);
        }
    }
}
