<?php
class Category {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getCategories() {
        $this->db->query("SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.categoria_id = c.id) as total_productos FROM categorias c ORDER BY c.nombre ASC");
        return $this->db->resultSet();
    }

    public function addCategory($data) {
        $this->db->query("INSERT INTO categorias (nombre, descripcion, estado) VALUES (:nombre, :descripcion, :estado)");
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    public function getCategoryById($id) {
        $this->db->query("SELECT * FROM categorias WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateCategory($id, $data) {
        $this->db->query("UPDATE categorias SET nombre = :nombre, descripcion = :descripcion, estado = :estado WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':estado', $data['estado']);
        return $this->db->execute();
    }

    public function deleteCategory($id) {
        $this->db->query("DELETE FROM categorias WHERE id = :id");
        $this->db->bind(':id', $id);
        try {
            return $this->db->execute();
        } catch(PDOException $e) {
            return false;
        }
    }
}
