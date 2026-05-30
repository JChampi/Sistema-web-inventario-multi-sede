<?php
class Controller {
    // Cargar modelo
    public function model($model) {
        require_once '../app/Models/' . $model . '.php';
        return new $model();
    }

    // Cargar vista
    public function view($view, $data = []) {
        if (file_exists('../frontend/views/' . $view . '.php')) {
            if(isset($_SESSION['user_id'])) {
                require_once '../app/Models/Dashboard.php';
                $dashModel = new Dashboard();
                $data['global_alerts'] = $dashModel->getAlertasStock();
            }
            require_once '../frontend/views/' . $view . '.php';
        } else {
            die('La vista no existe.');
        }
    }

    // Autorización RBAC
    public function authorize($allowedRoles = []) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'auth');
            exit;
        }

        if (empty($allowedRoles)) {
            return true; 
        }

        $userRole = $_SESSION['user_role_id'] ?? null;
        
        if (!in_array($userRole, $allowedRoles)) {
            die('<div style="font-family:sans-serif; text-align:center; padding:50px; background:#f9fafb; height:100vh;">
                    <div style="background:white; padding:40px; border-radius:10px; box-shadow:0 4px 6px -1px rgba(0,0,0,0.1); max-width:500px; margin:0 auto;">
                        <h2 style="color:#ef4444; margin-bottom:10px;">Acceso Restringido</h2>
                        <p style="color:#6b7280; margin-bottom:20px;">Tu rol actual no tiene permisos para acceder a este módulo.</p>
                        <a href="'.BASE_URL.'dashboard" style="display:inline-block; background:#1f2937; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">Volver al Panel</a>
                    </div>
                 </div>');
        }
        return true;
    }
}
