<?php
class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function index() {
        if(isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'dashboard');
            exit;
        }
        $data = [
            'email' => '',
            'password' => '',
            'email_err' => '',
            'password_err' => ''
        ];
        $this->view('auth/login', $data);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => ''
            ];

            if (empty($data['email'])) {
                $data['email_err'] = 'Por favor ingrese su email.';
            }

            if (empty($data['password'])) {
                $data['password_err'] = 'Por favor ingrese su contraseña.';
            }

            if ($this->userModel->findUserByEmail($data['email'])) {
                // Usuario encontrado
            } else {
                $data['email_err'] = 'No se encontró un usuario con ese email.';
            }

            if (empty($data['email_err']) && empty($data['password_err'])) {
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);

                if ($loggedInUser === 'inactive') {
                    $data['email_err'] = 'Su cuenta está inactiva o bloqueada.';
                    $this->view('auth/login', $data);
                } else if ($loggedInUser) {
                    $this->createUserSession($loggedInUser);
                } else {
                    $data['password_err'] = 'Contraseña incorrecta.';
                    $this->view('auth/login', $data);
                }
            } else {
                $this->view('auth/login', $data);
            }
        } else {
            $this->index();
        }
    }

    public function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_name'] = $user->nombre . ' ' . $user->apellidos;
        $_SESSION['user_role_id'] = $user->rol_id;
        $_SESSION['user_sede_id'] = $user->sede_id;
        
        header('Location: ' . BASE_URL . 'dashboard');
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_role_id']);
        unset($_SESSION['user_sede_id']);
        session_destroy();
        header('Location: ' . BASE_URL);
    }
}
