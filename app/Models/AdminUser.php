<?php
class AdminUser {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getUsers() {
        $this->db->query("SELECT u.*, r.nombre as rol_nombre, s.nombre as sede_nombre 
                          FROM usuarios u 
                          JOIN roles r ON u.rol_id = r.id 
                          LEFT JOIN sedes s ON u.sede_id = s.id 
                          ORDER BY u.id DESC");
        return $this->db->resultSet();
    }

    public function getRoles() {
        $this->db->query("SELECT * FROM roles WHERE estado = 'activo'");
        return $this->db->resultSet();
    }

    public function getSedes() {
        $this->db->query("SELECT * FROM sedes WHERE estado = 'activo'");
        return $this->db->resultSet();
    }

    public function addUser($data) {
        $this->db->query("INSERT INTO usuarios (rol_id, sede_id, nombre, apellidos, email, password_hash, telefono, estado) 
                          VALUES (:rol_id, :sede_id, :nombre, :apellidos, :email, :password, :telefono, :estado)");
        
        // Si no selecciona sede (ej. Super Admin), guardamos NULL
        $sede_id = empty($data['sede_id']) ? null : $data['sede_id'];

        $this->db->bind(':rol_id', $data['rol_id']);
        $this->db->bind(':sede_id', $sede_id);
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':apellidos', $data['apellidos']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password_hash']);
        $this->db->bind(':telefono', $data['telefono']);
        $this->db->bind(':estado', $data['estado']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function getUserById($id) {
        $this->db->query("SELECT * FROM usuarios WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateUser($id, $data) {
        // Si mandan password, lo actualizamos, si no, lo dejamos igual
        if(!empty($data['password_hash'])) {
            $this->db->query("UPDATE usuarios SET 
                                rol_id = :rol_id, 
                                sede_id = :sede_id, 
                                nombre = :nombre, 
                                apellidos = :apellidos, 
                                email = :email, 
                                telefono = :telefono, 
                                estado = :estado,
                                password_hash = :password
                              WHERE id = :id");
            $this->db->bind(':password', $data['password_hash']);
        } else {
            $this->db->query("UPDATE usuarios SET 
                                rol_id = :rol_id, 
                                sede_id = :sede_id, 
                                nombre = :nombre, 
                                apellidos = :apellidos, 
                                email = :email, 
                                telefono = :telefono, 
                                estado = :estado
                              WHERE id = :id");
        }

        $sede_id = empty($data['sede_id']) ? null : $data['sede_id'];

        $this->db->bind(':id', $id);
        $this->db->bind(':rol_id', $data['rol_id']);
        $this->db->bind(':sede_id', $sede_id);
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':apellidos', $data['apellidos']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':telefono', $data['telefono']);
        $this->db->bind(':estado', $data['estado']);

        return $this->db->execute();
    }

    public function deleteUser($id) {
        $this->db->query("DELETE FROM usuarios WHERE id = :id");
        $this->db->bind(':id', $id);
        try {
            return $this->db->execute();
        } catch(PDOException $e) {
            return false;
        }
    }
}
