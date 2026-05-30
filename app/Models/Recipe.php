<?php
class Recipe {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getRecipes() {
        $this->db->query("SELECT r.*, p.nombre as producto_nombre, p.codigo, u.abreviatura as unidad,
                          (SELECT COUNT(*) FROM recetas_ingredientes ri WHERE ri.receta_id = r.id) as total_ingredientes
                          FROM recetas r 
                          JOIN productos p ON r.producto_compuesto_id = p.id
                          LEFT JOIN unidades_medida u ON p.unidad_id = u.id
                          ORDER BY r.id DESC");
        return $this->db->resultSet();
    }

    public function getProducts() {
        $this->db->query("SELECT p.*, u.abreviatura as unidad 
                          FROM productos p 
                          LEFT JOIN unidades_medida u ON p.unidad_id = u.id 
                          WHERE p.estado = 'activo'");
        return $this->db->resultSet();
    }

    public function getProductsNotRecipes() {
        $this->db->query("SELECT p.*, u.abreviatura as unidad 
                          FROM productos p 
                          LEFT JOIN unidades_medida u ON p.unidad_id = u.id 
                          WHERE p.estado = 'activo' AND p.id NOT IN (SELECT producto_compuesto_id FROM recetas)");
        return $this->db->resultSet();
    }

    public function addRecipe($data) {
        try {
            // Insertar cabecera de la receta
            $this->db->query("INSERT INTO recetas (producto_compuesto_id, rendimiento, instrucciones) 
                              VALUES (:prod, :rendimiento, :instrucciones)");
            $this->db->bind(':prod', $data['producto_compuesto_id']);
            $this->db->bind(':rendimiento', $data['rendimiento']);
            $this->db->bind(':instrucciones', $data['instrucciones']);
            $this->db->execute();
            
            $this->db->query("SELECT LAST_INSERT_ID() as id");
            $receta_id = $this->db->single()->id;

            // Marcar el producto como compuesto
            $this->db->query("UPDATE productos SET es_compuesto = 1 WHERE id = :id");
            $this->db->bind(':id', $data['producto_compuesto_id']);
            $this->db->execute();

            // Insertar ingredientes
            foreach($data['ingredientes'] as $key => $ingrediente_id) {
                if(!empty($ingrediente_id) && !empty($data['cantidades'][$key])) {
                    $this->db->query("INSERT INTO recetas_ingredientes (receta_id, producto_insumo_id, cantidad) 
                                      VALUES (:receta, :insumo, :cant)");
                    $this->db->bind(':receta', $receta_id);
                    $this->db->bind(':insumo', $ingrediente_id);
                    $this->db->bind(':cant', $data['cantidades'][$key]);
                    $this->db->execute();
                }
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
