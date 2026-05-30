<?php
class Product {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getProducts() {
        $this->db->query("SELECT p.*, c.nombre as categoria_nombre, u.abreviatura as unidad 
                          FROM productos p 
                          LEFT JOIN categorias c ON p.categoria_id = c.id 
                          LEFT JOIN unidades_medida u ON p.unidad_id = u.id 
                          ORDER BY p.id DESC");
        return $this->db->resultSet();
    }

    public function getCategories() {
        $this->db->query("SELECT * FROM categorias WHERE estado = 'activo'");
        return $this->db->resultSet();
    }

    public function getUnits() {
        $this->db->query("SELECT * FROM unidades_medida");
        return $this->db->resultSet();
    }

    public function addProduct($data) {
        $this->db->query("INSERT INTO productos (codigo, nombre, descripcion, categoria_id, unidad_id, precio_compra, stock_minimo, stock_critico, stock_maximo) 
                          VALUES (:codigo, :nombre, :descripcion, :categoria_id, :unidad_id, :precio_compra, :stock_minimo, :stock_critico, :stock_maximo)");
        
        $this->db->bind(':codigo', $data['codigo']);
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':categoria_id', $data['categoria_id']);
        $this->db->bind(':unidad_id', $data['unidad_id']);
        $this->db->bind(':precio_compra', $data['precio_compra']);
        $this->db->bind(':stock_minimo', $data['stock_minimo']);
        $this->db->bind(':stock_critico', $data['stock_critico']);
        $this->db->bind(':stock_maximo', $data['stock_maximo']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function getProductById($id) {
        $this->db->query("SELECT * FROM productos WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateProduct($id, $data) {
        $this->db->query("UPDATE productos SET 
                            codigo = :codigo, 
                            nombre = :nombre, 
                            descripcion = :descripcion, 
                            categoria_id = :categoria_id, 
                            unidad_id = :unidad_id, 
                            precio_compra = :precio_compra, 
                            stock_minimo = :stock_minimo, 
                            stock_critico = :stock_critico, 
                            stock_maximo = :stock_maximo 
                          WHERE id = :id");

        $this->db->bind(':id', $id);
        $this->db->bind(':codigo', $data['codigo']);
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':descripcion', $data['descripcion']);
        $this->db->bind(':categoria_id', $data['categoria_id']);
        $this->db->bind(':unidad_id', $data['unidad_id']);
        $this->db->bind(':precio_compra', $data['precio_compra']);
        $this->db->bind(':stock_minimo', $data['stock_minimo']);
        $this->db->bind(':stock_critico', $data['stock_critico']);
        $this->db->bind(':stock_maximo', $data['stock_maximo']);

        return $this->db->execute();
    }

    public function deleteProduct($id) {
        $this->db->query("DELETE FROM productos WHERE id = :id");
        $this->db->bind(':id', $id);
        try {
            return $this->db->execute();
        } catch(PDOException $e) {
            return false;
        }
    }
}
