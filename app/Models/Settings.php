<?php
class Settings {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getSettings() {
        $this->db->query("SELECT * FROM configuracion LIMIT 1");
        return $this->db->single();
    }

    public function updateSettings($data) {
        $this->db->query("UPDATE configuracion SET 
                            nombre_empresa = :nombre,
                            ruc_dni = :ruc,
                            telefono = :telefono,
                            direccion = :direccion,
                            moneda = :moneda,
                            impuesto = :impuesto
                          WHERE id = 1");
        
        $this->db->bind(':nombre', $data['nombre_empresa']);
        $this->db->bind(':ruc', $data['ruc_dni']);
        $this->db->bind(':telefono', $data['telefono']);
        $this->db->bind(':direccion', $data['direccion']);
        $this->db->bind(':moneda', $data['moneda']);
        $this->db->bind(':impuesto', $data['impuesto']);

        return $this->db->execute();
    }
}
