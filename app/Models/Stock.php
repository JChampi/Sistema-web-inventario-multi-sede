<?php
class Stock {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getKardexGlobal() {
        $this->db->query("SELECT m.*, p.nombre as producto_nombre, p.codigo, s.nombre as sede_nombre, u.nombre as usuario_nombre, u.apellidos as usuario_apellidos
                          FROM movimientos_inventario m
                          JOIN productos p ON m.producto_id = p.id
                          JOIN sedes s ON m.sede_id = s.id
                          JOIN usuarios u ON m.usuario_id = u.id
                          ORDER BY m.created_at DESC
                          LIMIT 100"); // Limitado para la demo
        return $this->db->resultSet();
    }
    
    public function getStockActual() {
        $this->db->query("SELECT ss.*, p.codigo, p.nombre as producto_nombre, p.stock_minimo, s.nombre as sede_nombre, um.abreviatura
                          FROM stock_sedes ss
                          JOIN productos p ON ss.producto_id = p.id
                          JOIN sedes s ON ss.sede_id = s.id
                          JOIN unidades_medida um ON p.unidad_id = um.id");
        return $this->db->resultSet();
    }
}
