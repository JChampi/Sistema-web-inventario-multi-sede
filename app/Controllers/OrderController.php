<?php
class OrderController extends Controller {
    private $orderModel;

    public function __construct() {
        $this->authorize([1, 2, 3]);
        $this->orderModel = $this->model('Order');
    }

    public function index() {
        $orders = $this->orderModel->getOrders();
        $data = [
            'title' => 'Gestión de Pedidos Internos',
            'orders' => $orders
        ];
        $this->view('order/index', $data);
    }

    public function create() {
        $products = $this->orderModel->getProducts();

        $data = [
            'title' => 'Crear Nuevo Pedido',
            'products' => $products
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $orderData = [
                'codigo' => 'ORD-' . strtoupper(uniqid()),
                'prioridad' => trim($_POST['prioridad']),
                'observaciones' => trim($_POST['observaciones']),
                'productos' => $_POST['productos'] ?? [],
                'cantidades' => $_POST['cantidades'] ?? []
            ];

            if ($this->orderModel->addOrder($orderData)) {
                header('Location: ' . BASE_URL . 'order');
            } else {
                die('Algo salió mal al guardar el pedido.');
            }
        } else {
            $this->view('order/create', $data);
        }
    }

    public function show($id) {
        $pedido = $this->orderModel->getOrderById($id);
        $detalles = $this->orderModel->getOrderDetails($id);

        if(!$pedido) {
            header('Location: ' . BASE_URL . 'order');
            exit;
        }

        $data = [
            'title' => 'Detalle de Pedido: ' . $pedido->codigo_pedido,
            'pedido' => $pedido,
            'detalles' => $detalles
        ];
        $this->view('order/show', $data);
    }

    public function dispatch($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->orderModel->dispatchOrder($id, $_SESSION['user_id'])) {
                header('Location: ' . BASE_URL . 'order/show/' . $id);
            } else {
                die('Error al despachar el pedido. Verifique el stock.');
            }
        }
    }
}
