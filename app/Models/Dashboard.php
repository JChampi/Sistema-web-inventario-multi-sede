<?php
class Dashboard {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getPedidosHoyCount() {
        $this->db->query("SELECT COUNT(*) as total FROM pedidos WHERE DATE(fecha_pedido) = CURDATE()");
        return $this->db->single()->total ?? 0;
    }

    public function getValorInventarioGlobal() {
        // Almacén central (sede_id = 1) o global
        $this->db->query("SELECT SUM(s.stock_actual * p.precio_compra) as total_valor 
                          FROM stock_sedes s 
                          JOIN productos p ON s.producto_id = p.id");
        return $this->db->single()->total_valor ?? 0.00;
    }

    public function getInsumosCriticosCount() {
        $this->db->query("SELECT COUNT(*) as total 
                          FROM stock_sedes s 
                          JOIN productos p ON s.producto_id = p.id 
                          WHERE s.stock_actual <= p.stock_minimo");
        return $this->db->single()->total ?? 0;
    }

    public function getSedesActivasCount() {
        $this->db->query("SELECT COUNT(*) as total FROM sedes WHERE estado = 'activo'");
        return $this->db->single()->total ?? 0;
    }

    public function getPedidosRecientes() {
        $this->db->query("SELECT p.*, s.nombre as sede_nombre 
                          FROM pedidos p 
                          JOIN sedes s ON p.sede_origen_id = s.id 
                          ORDER BY p.fecha_pedido DESC LIMIT 5");
        return $this->db->resultSet();
    }

    public function getAlertasStock() {
        $this->db->query("SELECT s.stock_actual, p.nombre as producto_nombre, p.stock_minimo, se.nombre as sede_nombre, um.abreviatura
                          FROM stock_sedes s 
                          JOIN productos p ON s.producto_id = p.id 
                          JOIN sedes se ON s.sede_id = se.id
                          JOIN unidades_medida um ON p.unidad_id = um.id
                          WHERE s.stock_actual <= p.stock_minimo
                          ORDER BY (s.stock_actual / p.stock_minimo) ASC LIMIT 5");
        return $this->db->resultSet();
    }
}
