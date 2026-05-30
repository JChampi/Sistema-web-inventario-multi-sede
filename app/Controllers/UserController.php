<?php
class UserController extends Controller {
    private $userModel;

    public function __construct() {
        $this->authorize([1]);
        $this->userModel = $this->model('AdminUser');
    }

    public function index() {
        $users = $this->userModel->getUsers();
        $data = [
            'title' => 'Gestión de Usuarios y Roles',
            'users' => $users
        ];
        $this->view('user/index', $data);
    }

    public function create() {
        $roles = $this->userModel->getRoles();
        $sedes = $this->userModel->getSedes();

        $data = [
            'title' => 'Crear Nuevo Usuario',
            'roles' => $roles,
            'sedes' => $sedes
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $userData = [
                'nombre' => trim($_POST['nombre']),
                'apellidos' => trim($_POST['apellidos']),
                'email' => trim($_POST['email']),
                'telefono' => trim($_POST['telefono']),
                'rol_id' => trim($_POST['rol_id']),
                'sede_id' => trim($_POST['sede_id']),
                'estado' => trim($_POST['estado']),
                // Generar hash seguro de la contraseña ingresada
                'password_hash' => password_hash(trim($_POST['password']), PASSWORD_DEFAULT)
            ];

            if ($this->userModel->addUser($userData)) {
                header('Location: ' . BASE_URL . 'user');
            } else {
                die('Algo salió mal al crear el usuario.');
            }
        } else {
            $this->view('user/create', $data);
        }
    }

    public function edit($id) {
        $user = $this->userModel->getUserById($id);
        if (!$user) {
            header('Location: ' . BASE_URL . 'user');
            exit;
        }

        $roles = $this->userModel->getRoles();
        $sedes = $this->userModel->getSedes();

        $data = [
            'title' => 'Editar Usuario',
            'user' => $user,
            'roles' => $roles,
            'sedes' => $sedes
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $userData = [
                'nombre' => trim($_POST['nombre']),
                'apellidos' => trim($_POST['apellidos']),
                'email' => trim($_POST['email']),
                'telefono' => trim($_POST['telefono']),
                'rol_id' => trim($_POST['rol_id']),
                'sede_id' => trim($_POST['sede_id']),
                'estado' => trim($_POST['estado']),
                'password_hash' => !empty($_POST['password']) ? password_hash(trim($_POST['password']), PASSWORD_DEFAULT) : null
            ];

            if ($this->userModel->updateUser($id, $userData)) {
                header('Location: ' . BASE_URL . 'user');
            } else {
                die('Algo salió mal al actualizar el usuario.');
            }
        } else {
            $this->view('user/edit', $data);
        }
    }

    public function delete($id) {
        // Evitar auto-eliminarse
        if ($id == $_SESSION['user_id']) {
            header('Location: ' . BASE_URL . 'user?error=self_delete');
            exit;
        }
        
        if ($this->userModel->deleteUser($id)) {
            header('Location: ' . BASE_URL . 'user?msg=deleted');
        } else {
            header('Location: ' . BASE_URL . 'user?error=has_dependencies');
        }
    }
}
