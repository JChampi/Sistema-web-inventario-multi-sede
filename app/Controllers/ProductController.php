<?php
class ProductController extends Controller {
    private $productModel;

    public function __construct() {
        $this->authorize([1, 2, 3]);
        $this->productModel = $this->model('Product');
    }

    public function index() {
        $products = $this->productModel->getProducts();
        $data = [
            'title' => 'Gestión de Productos',
            'products' => $products
        ];
        $this->view('product/index', $data);
    }

    public function create() {
        $categories = $this->productModel->getCategories();
        $units = $this->productModel->getUnits();

        $data = [
            'title' => 'Añadir Nuevo Producto',
            'categories' => $categories,
            'units' => $units,
            'codigo' => '',
            'nombre' => '',
            'descripcion' => '',
            'categoria_id' => '',
            'unidad_id' => '',
            'precio_compra' => '',
            'stock_minimo' => '',
            'stock_critico' => '',
            'stock_maximo' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data['codigo'] = trim($_POST['codigo']);
            $data['nombre'] = trim($_POST['nombre']);
            $data['descripcion'] = trim($_POST['descripcion']);
            $data['categoria_id'] = trim($_POST['categoria_id']);
            $data['unidad_id'] = trim($_POST['unidad_id']);
            $data['precio_compra'] = trim($_POST['precio_compra']);
            $data['stock_minimo'] = trim($_POST['stock_minimo']);
            $data['stock_critico'] = trim($_POST['stock_critico']);
            $data['stock_maximo'] = trim($_POST['stock_maximo']);

            if ($this->productModel->addProduct($data)) {
                header('Location: ' . BASE_URL . 'product');
            } else {
                die('Algo salió mal al guardar el producto.');
            }
        } else {
            $this->view('product/create', $data);
        }
    }

    public function edit($id) {
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            header('Location: ' . BASE_URL . 'product');
            exit;
        }

        $categories = $this->productModel->getCategories();
        $units = $this->productModel->getUnits();

        $data = [
            'title' => 'Editar Producto',
            'product' => $product,
            'categories' => $categories,
            'units' => $units
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $productData = [
                'codigo' => trim($_POST['codigo']),
                'nombre' => trim($_POST['nombre']),
                'descripcion' => trim($_POST['descripcion']),
                'categoria_id' => trim($_POST['categoria_id']),
                'unidad_id' => trim($_POST['unidad_id']),
                'precio_compra' => trim($_POST['precio_compra']),
                'stock_minimo' => trim($_POST['stock_minimo']),
                'stock_critico' => trim($_POST['stock_critico']),
                'stock_maximo' => trim($_POST['stock_maximo'])
            ];

            if ($this->productModel->updateProduct($id, $productData)) {
                header('Location: ' . BASE_URL . 'product');
            } else {
                die('Algo salió mal al actualizar el producto.');
            }
        } else {
            $this->view('product/edit', $data);
        }
    }

    public function delete($id) {
        if ($this->productModel->deleteProduct($id)) {
            header('Location: ' . BASE_URL . 'product?msg=deleted');
        } else {
            header('Location: ' . BASE_URL . 'product?error=has_dependencies');
        }
    }
}
