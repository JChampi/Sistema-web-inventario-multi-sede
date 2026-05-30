<?php
class CategoryController extends Controller {
    private $categoryModel;

    public function __construct() {
        $this->authorize([1, 2]);
        $this->categoryModel = $this->model('Category');
    }

    public function index() {
        $categories = $this->categoryModel->getCategories();
        $data = [
            'title' => 'Gestión de Categorías',
            'categories' => $categories
        ];
        $this->view('category/index', $data);
    }

    public function create() {
        $data = ['title' => 'Crear Nueva Categoría'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $catData = [
                'nombre' => trim($_POST['nombre']),
                'descripcion' => trim($_POST['descripcion']),
                'estado' => trim($_POST['estado'])
            ];

            if ($this->categoryModel->addCategory($catData)) {
                header('Location: ' . BASE_URL . 'category');
            } else {
                die('Algo salió mal al crear la categoría.');
            }
        } else {
            $this->view('category/create', $data);
        }
    }

    public function edit($id) {
        $category = $this->categoryModel->getCategoryById($id);
        if (!$category) {
            header('Location: ' . BASE_URL . 'category');
            exit;
        }

        $data = [
            'title' => 'Editar Categoría',
            'category' => $category
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $catData = [
                'nombre' => trim($_POST['nombre']),
                'descripcion' => trim($_POST['descripcion']),
                'estado' => trim($_POST['estado'])
            ];

            if ($this->categoryModel->updateCategory($id, $catData)) {
                header('Location: ' . BASE_URL . 'category');
            } else {
                die('Algo salió mal al actualizar la categoría.');
            }
        } else {
            $this->view('category/edit', $data);
        }
    }

    public function delete($id) {
        if ($this->categoryModel->deleteCategory($id)) {
            header('Location: ' . BASE_URL . 'category?msg=deleted');
        } else {
            // Posiblemente tiene productos asociados (foreign key constraint)
            header('Location: ' . BASE_URL . 'category?error=has_products');
        }
    }
}
