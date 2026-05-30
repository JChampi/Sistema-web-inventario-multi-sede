<?php
class ProductionController extends Controller {
    private $productionModel;

    public function __construct() {
        $this->authorize([1, 2]);
        $this->productionModel = $this->model('Production');
    }

    public function index() {
        $productions = $this->productionModel->getProductions();
        $data = [
            'title' => 'Registro de Producción / Fabricación',
            'productions' => $productions
        ];
        $this->view('production/index', $data);
    }

    public function create() {
        $recipes = $this->productionModel->getRecipes();

        $data = [
            'title' => 'Ejecutar Nueva Producción',
            'recipes' => $recipes
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $productionData = [
                'receta_id' => trim($_POST['receta_id']),
                'cantidad_producida' => trim($_POST['cantidad_producida'])
            ];

            if ($this->productionModel->executeProduction($productionData)) {
                header('Location: ' . BASE_URL . 'production');
            } else {
                die('Error al ejecutar la producción. Verifique la base de datos.');
            }
        } else {
            $this->view('production/create', $data);
        }
    }

    // Endpoint para AJAX
    public function getIngredients($id) {
        $ingredients = $this->productionModel->getRecipeIngredients($id);
        header('Content-Type: application/json');
        echo json_encode($ingredients);
    }
}
