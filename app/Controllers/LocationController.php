<?php
class LocationController extends Controller {
    private $locationModel;

    public function __construct() {
        $this->authorize([1]);
        $this->locationModel = $this->model('Location');
    }

    public function index() {
        $sedes = $this->locationModel->getSedes();
        
        // Agregar las áreas a cada sede para la vista
        foreach($sedes as $sede) {
            $sede->areas = $this->locationModel->getAreasBySede($sede->id);
        }

        $data = [
            'title' => 'Gestión de Sedes y Locales',
            'sedes' => $sedes
        ];
        $this->view('location/index', $data);
    }

    public function create() {
        $data = [
            'title' => 'Registrar Nueva Sede'
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $locationData = [
                'nombre' => trim($_POST['nombre']),
                'direccion' => trim($_POST['direccion']),
                'telefono' => trim($_POST['telefono']),
                'es_almacen_central' => isset($_POST['es_almacen_central']) ? 1 : 0,
                'estado' => trim($_POST['estado'])
            ];

            if ($this->locationModel->addSede($locationData)) {
                header('Location: ' . BASE_URL . 'location');
            } else {
                die('Algo salió mal al crear la sede.');
            }
        } else {
            $this->view('location/create', $data);
        }
    }

    public function edit($id) {
        $sede = $this->locationModel->getSedeById($id);
        if (!$sede) {
            header('Location: ' . BASE_URL . 'location');
            exit;
        }

        $data = [
            'title' => 'Editar Sede',
            'sede' => $sede
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $locationData = [
                'nombre' => trim($_POST['nombre']),
                'direccion' => trim($_POST['direccion']),
                'telefono' => trim($_POST['telefono']),
                'es_almacen_central' => isset($_POST['es_almacen_central']) ? 1 : 0,
                'estado' => trim($_POST['estado'])
            ];

            if ($this->locationModel->updateSede($id, $locationData)) {
                header('Location: ' . BASE_URL . 'location');
            } else {
                die('Algo salió mal al actualizar la sede.');
            }
        } else {
            $this->view('location/edit', $data);
        }
    }

    public function delete($id) {
        if ($this->locationModel->deleteSede($id)) {
            header('Location: ' . BASE_URL . 'location?msg=deleted');
        } else {
            header('Location: ' . BASE_URL . 'location?error=has_dependencies');
        }
    }
}
