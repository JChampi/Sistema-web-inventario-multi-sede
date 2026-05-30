<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Buscar usuario por email
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM usuarios WHERE email = :email');
        $this->db->bind(':email', $email);
        $row = $this->db->single();

        if ($this->db->rowCount() > 0) {
            return $row;
        } else {
            return false;
        }
    }

    // Autenticar usuario
    public function login($email, $password) {
        $row = $this->findUserByEmail($email);
        if ($row == false) return false;

        $hashed_password = $row->password_hash;
        if (password_verify($password, $hashed_password)) {
            // Verificar estado
            if ($row->estado != 'activo') return 'inactive';
            return $row;
        } else {
            return false;
        }
    }
}
