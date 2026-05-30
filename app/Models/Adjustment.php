<?php
class Adjustment {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAdjustments() {
        $this->db->query("SELECT m.*, p.nombre as producto_nombre, p.codigo, s.nombre as sede_nombre, u.nombre as usuario_nombre
                          FROM movimientos_inventario m
                          JOIN productos p ON m.producto_id = p.id
                          JOIN sedes s ON m.sede_id = s.id
                          JOIN usuarios u ON m.usuario_id = u.id
                          WHERE m.tipo_movimiento IN ('ajuste_positivo', 'ajuste_negativo', 'merma')
                          ORDER BY m.created_at DESC");
        return $this->db->resultSet();
    }

    public function getProductsWithStock() {
        // Obtenemos solo productos que tengan configuración de unidad para el form
        $this->db->query("SELECT p.*, um.abreviatura FROM productos p JOIN unidades_medida um ON p.unidad_id = um.id WHERE p.estado = 'activo'");
        return $this->db->resultSet();
    }

    public function executeAdjustment($data) {
        try {
            $almacen_central_id = 1; // Simplificación para la demo

            $this->db->query("SELECT stock_actual FROM stock_sedes WHERE producto_id = :prod AND sede_id = :sede");
            $this->db->bind(':prod', $data['producto_id']);
            $this->db->bind(':sede', $almacen_central_id);
            $stockRow = $this->db->single();

            $stock_anterior = $stockRow ? $stockRow->stock_actual : 0;
            $stock_nuevo = 0;

            if ($data['tipo'] == 'ajuste_positivo') {
                $stock_nuevo = $stock_anterior + $data['cantidad'];
            } else { // ajuste_negativo o merma
                $stock_nuevo = $stock_anterior - $data['cantidad'];
            }

            // Actualizar o Insertar stock
            if($stockRow) {
                $this->db->query("UPDATE stock_sedes SET stock_actual = :nuevo WHERE producto_id = :prod AND sede_id = :sede");
            } else {
                $this->db->query("INSERT INTO stock_sedes (producto_id, sede_id, stock_actual) VALUES (:prod, :sede, :nuevo)");
            }
            $this->db->bind(':nuevo', $stock_nuevo);
            $this->db->bind(':prod', $data['producto_id']);
            $this->db->bind(':sede', $almacen_central_id);
            $this->db->execute();

            // Registrar movimiento
            $this->db->query("INSERT INTO movimientos_inventario (producto_id, sede_id, usuario_id, tipo_movimiento, cantidad, stock_anterior, stock_nuevo, motivo) 
                              VALUES (:prod, :sede, :user, :tipo, :cant, :ant, :nuev, :motivo)");
            $this->db->bind(':prod', $data['producto_id']);
            $this->db->bind(':sede', $almacen_central_id);
            $this->db->bind(':user', $_SESSION['user_id']);
            $this->db->bind(':tipo', $data['tipo']);
            $this->db->bind(':cant', $data['cantidad']);
            $this->db->bind(':ant', $stock_anterior);
            $this->db->bind(':nuev', $stock_nuevo);
            $this->db->bind(':motivo', $data['motivo']);
            $this->db->execute();

            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
