<?php
class Location {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getSedes() {
        $this->db->query("SELECT s.*, 
                          (SELECT COUNT(*) FROM areas a WHERE a.sede_id = s.id) as total_areas
                          FROM sedes s 
                          ORDER BY s.es_almacen_central DESC, s.id ASC");
        return $this->db->resultSet();
    }

    public function getAreasBySede($sede_id) {
        $this->db->query("SELECT * FROM areas WHERE sede_id = :sede_id ORDER BY nombre ASC");
        $this->db->bind(':sede_id', $sede_id);
        return $this->db->resultSet();
    }

    public function addSede($data) {
        $this->db->query("INSERT INTO sedes (nombre, direccion, telefono, es_almacen_central, estado) 
                          VALUES (:nombre, :direccion, :telefono, :almacen, :estado)");
        
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':direccion', $data['direccion']);
        $this->db->bind(':telefono', $data['telefono']);
        $this->db->bind(':almacen', $data['es_almacen_central']);
        $this->db->bind(':estado', $data['estado']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function getSedeById($id) {
        $this->db->query("SELECT * FROM sedes WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateSede($id, $data) {
        $this->db->query("UPDATE sedes SET 
                            nombre = :nombre, 
                            direccion = :direccion, 
                            telefono = :telefono, 
                            es_almacen_central = :almacen, 
                            estado = :estado 
                          WHERE id = :id");
        
        $this->db->bind(':id', $id);
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':direccion', $data['direccion']);
        $this->db->bind(':telefono', $data['telefono']);
        $this->db->bind(':almacen', $data['es_almacen_central']);
        $this->db->bind(':estado', $data['estado']);

        return $this->db->execute();
    }

    public function deleteSede($id) {
        $this->db->query("DELETE FROM sedes WHERE id = :id");
        $this->db->bind(':id', $id);
        try {
            return $this->db->execute();
        } catch(PDOException $e) {
            return false; // Error por llaves foráneas u otros
        }
    }
}
