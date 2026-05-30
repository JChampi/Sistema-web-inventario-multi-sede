<?php
class RecipeController extends Controller {
    private $recipeModel;

    public function __construct() {
        $this->authorize([1, 2]);
        $this->recipeModel = $this->model('Recipe');
    }

    public function index() {
        $recipes = $this->recipeModel->getRecipes();
        $data = [
            'title' => 'Recetas y Fórmulas',
            'recipes' => $recipes
        ];
        $this->view('recipe/index', $data);
    }

    public function create() {
        $productsToCompose = $this->recipeModel->getProductsNotRecipes();
        $allProducts = $this->recipeModel->getProducts();

        $data = [
            'title' => 'Crear Ficha de Producción (Receta)',
            'productsToCompose' => $productsToCompose,
            'allProducts' => $allProducts
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $recipeData = [
                'producto_compuesto_id' => trim($_POST['producto_compuesto_id']),
                'rendimiento' => trim($_POST['rendimiento']),
                'instrucciones' => trim($_POST['instrucciones']),
                'ingredientes' => $_POST['ingredientes'] ?? [],
                'cantidades' => $_POST['cantidades'] ?? []
            ];

            if ($this->recipeModel->addRecipe($recipeData)) {
                header('Location: ' . BASE_URL . 'recipe');
            } else {
                die('Algo salió mal al crear la receta.');
            }
        } else {
            $this->view('recipe/create', $data);
        }
    }
}
