<?php
class Production {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getProductions() {
        $this->db->query("SELECT p.*, r.rendimiento, prod.nombre as producto_nombre, prod.codigo, um.abreviatura, s.nombre as sede_nombre, u.nombre as usuario_nombre
                          FROM producciones p
                          JOIN recetas r ON p.receta_id = r.id
                          JOIN productos prod ON r.producto_compuesto_id = prod.id
                          JOIN unidades_medida um ON prod.unidad_id = um.id
                          JOIN sedes s ON p.sede_id = s.id
                          JOIN usuarios u ON p.usuario_id = u.id
                          ORDER BY p.fecha_produccion DESC");
        return $this->db->resultSet();
    }

    public function getRecipes() {
        $this->db->query("SELECT r.*, p.nombre as producto_nombre, um.abreviatura
                          FROM recetas r
                          JOIN productos p ON r.producto_compuesto_id = p.id
                          JOIN unidades_medida um ON p.unidad_id = um.id");
        return $this->db->resultSet();
    }

    public function getRecipeIngredients($receta_id) {
        $this->db->query("SELECT ri.*, p.nombre as insumo_nombre, um.abreviatura
                          FROM recetas_ingredientes ri
                          JOIN productos p ON ri.producto_insumo_id = p.id
                          JOIN unidades_medida um ON p.unidad_id = um.id
                          WHERE ri.receta_id = :id");
        $this->db->bind(':id', $receta_id);
        return $this->db->resultSet();
    }

    public function executeProduction($data) {
        try {
            $almacen_central_id = 1; // Simplificación
            
            // 1. Obtener la receta
            $this->db->query("SELECT * FROM recetas WHERE id = :id");
            $this->db->bind(':id', $data['receta_id']);
            $receta = $this->db->single();
            
            if(!$receta) return false;

            // Factor multiplicador (Si rinde 1 y quiero producir 5, factor = 5)
            $factor = $data['cantidad_producida'] / $receta->rendimiento;

            // 2. Registrar la producción (Cabecera)
            $this->db->query("INSERT INTO producciones (receta_id, sede_id, usuario_id, cantidad_producida) 
                              VALUES (:rec, :sede, :user, :cant)");
            $this->db->bind(':rec', $data['receta_id']);
            $this->db->bind(':sede', $almacen_central_id);
            $this->db->bind(':user', $_SESSION['user_id']);
            $this->db->bind(':cant', $data['cantidad_producida']);
            $this->db->execute();
            
            $this->db->query("SELECT LAST_INSERT_ID() as id");
            $produccion_id = $this->db->single()->id;

            // 3. Descontar stock de INGREDIENTES
            $ingredientes = $this->getRecipeIngredients($data['receta_id']);
            foreach($ingredientes as $ing) {
                $cantidad_a_descontar = $ing->cantidad * $factor;

                // Obtener stock actual
                $this->db->query("SELECT stock_actual FROM stock_sedes WHERE producto_id = :prod AND sede_id = :sede");
                $this->db->bind(':prod', $ing->producto_insumo_id);
                $this->db->bind(':sede', $almacen_central_id);
                $stockRow = $this->db->single();

                $stock_anterior = $stockRow ? $stockRow->stock_actual : 0;
                $stock_nuevo = $stock_anterior - $cantidad_a_descontar;

                // Actualizar o Insertar en stock_sedes
                if($stockRow) {
                    $this->db->query("UPDATE stock_sedes SET stock_actual = :nuevo WHERE producto_id = :prod AND sede_id = :sede");
                    $this->db->bind(':nuevo', $stock_nuevo);
                    $this->db->bind(':prod', $ing->producto_insumo_id);
                    $this->db->bind(':sede', $almacen_central_id);
                    $this->db->execute();
                } else {
                    $this->db->query("INSERT INTO stock_sedes (producto_id, sede_id, stock_actual) VALUES (:prod, :sede, :nuevo)");
                    $this->db->bind(':nuevo', $stock_nuevo);
                    $this->db->bind(':prod', $ing->producto_insumo_id);
                    $this->db->bind(':sede', $almacen_central_id);
                    $this->db->execute();
                }

                // Registrar salida por consumo en Kardex
                $this->db->query("INSERT INTO movimientos_inventario (producto_id, sede_id, usuario_id, tipo_movimiento, cantidad, stock_anterior, stock_nuevo, referencia_id, motivo) 
                                  VALUES (:prod, :sede, :user, 'salida_consumo', :cant, :ant, :nuev, :ref, :motivo)");
                $this->db->bind(':prod', $ing->producto_insumo_id);
                $this->db->bind(':sede', $almacen_central_id);
                $this->db->bind(':user', $_SESSION['user_id']);
                $this->db->bind(':cant', $cantidad_a_descontar);
                $this->db->bind(':ant', $stock_anterior);
                $this->db->bind(':nuev', $stock_nuevo);
                $this->db->bind(':ref', $produccion_id);
                $this->db->bind(':motivo', 'Consumo por Producción #' . $produccion_id);
                $this->db->execute();
            }

            // 4. AUMENTAR stock del PRODUCTO FINAL (Compuesto)
            $this->db->query("SELECT stock_actual FROM stock_sedes WHERE producto_id = :prod AND sede_id = :sede");
            $this->db->bind(':prod', $receta->producto_compuesto_id);
            $this->db->bind(':sede', $almacen_central_id);
            $stockFinalRow = $this->db->single();

            $final_stock_anterior = $stockFinalRow ? $stockFinalRow->stock_actual : 0;
            $final_stock_nuevo = $final_stock_anterior + $data['cantidad_producida'];

            if($stockFinalRow) {
                $this->db->query("UPDATE stock_sedes SET stock_actual = :nuevo WHERE producto_id = :prod AND sede_id = :sede");
                $this->db->bind(':nuevo', $final_stock_nuevo);
                $this->db->bind(':prod', $receta->producto_compuesto_id);
                $this->db->bind(':sede', $almacen_central_id);
                $this->db->execute();
            } else {
                $this->db->query("INSERT INTO stock_sedes (producto_id, sede_id, stock_actual) VALUES (:prod, :sede, :nuevo)");
                $this->db->bind(':nuevo', $final_stock_nuevo);
                $this->db->bind(':prod', $receta->producto_compuesto_id);
                $this->db->bind(':sede', $almacen_central_id);
                $this->db->execute();
            }

            // Registrar ingreso por producción en Kardex
            $this->db->query("INSERT INTO movimientos_inventario (producto_id, sede_id, usuario_id, tipo_movimiento, cantidad, stock_anterior, stock_nuevo, referencia_id, motivo) 
                              VALUES (:prod, :sede, :user, 'produccion', :cant, :ant, :nuev, :ref, :motivo)");
            $this->db->bind(':prod', $receta->producto_compuesto_id);
            $this->db->bind(':sede', $almacen_central_id);
            $this->db->bind(':user', $_SESSION['user_id']);
            $this->db->bind(':cant', $data['cantidad_producida']);
            $this->db->bind(':ant', $final_stock_anterior);
            $this->db->bind(':nuev', $final_stock_nuevo);
            $this->db->bind(':ref', $produccion_id);
            $this->db->bind(':motivo', 'Ingreso por Producción #' . $produccion_id);
            $this->db->execute();

            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
