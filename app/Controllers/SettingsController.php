<?php
class SettingsController extends Controller {
    private $settingsModel;

    public function __construct() {
        $this->authorize([1]);
        $this->settingsModel = $this->model('Settings');
    }

    public function index() {
        $settings = $this->settingsModel->getSettings();
        $data = [
            'title' => 'Configuración de la Empresa',
            'settings' => $settings
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $updateData = [
                'nombre_empresa' => trim($_POST['nombre_empresa']),
                'ruc_dni' => trim($_POST['ruc_dni']),
                'telefono' => trim($_POST['telefono']),
                'direccion' => trim($_POST['direccion']),
                'moneda' => trim($_POST['moneda']),
                'impuesto' => trim($_POST['impuesto'])
            ];

            if ($this->settingsModel->updateSettings($updateData)) {
                // Actualizar la variable para la vista
                $data['settings'] = (object) $updateData;
                $data['success'] = "Configuración actualizada correctamente.";
            } else {
                $data['error'] = "Error al actualizar la configuración.";
            }
        }

        $this->view('settings/index', $data);
    }
}
