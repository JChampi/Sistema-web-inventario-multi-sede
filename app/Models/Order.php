<?php
class Order {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getOrders() {
        $this->db->query("SELECT p.*, s.nombre as sede_nombre, u.nombre as usuario_nombre, u.apellidos as usuario_apellidos
                          FROM pedidos p 
                          LEFT JOIN sedes s ON p.sede_origen_id = s.id 
                          LEFT JOIN usuarios u ON p.usuario_id = u.id 
                          ORDER BY p.id DESC");
        return $this->db->resultSet();
    }

    public function getProducts() {
        $this->db->query("SELECT p.*, u.abreviatura as unidad 
                          FROM productos p 
                          LEFT JOIN unidades_medida u ON p.unidad_id = u.id
                          WHERE p.estado = 'activo'");
        return $this->db->resultSet();
    }

    public function addOrder($data) {
        // Iniciar transacción
        try {
            $this->db->query("INSERT INTO pedidos (codigo_pedido, sede_origen_id, usuario_id, prioridad, observaciones) 
                              VALUES (:codigo, :sede, :usuario, :prioridad, :obs)");
            
            $this->db->bind(':codigo', $data['codigo']);
            $this->db->bind(':sede', $_SESSION['user_sede_id'] ?? 2); // Default a 2 si es admin general sin sede
            $this->db->bind(':usuario', $_SESSION['user_id']);
            $this->db->bind(':prioridad', $data['prioridad']);
            $this->db->bind(':obs', $data['observaciones']);

            $this->db->execute();
            
            // Obtener el ID del pedido recién insertado
            $this->db->query("SELECT LAST_INSERT_ID() as id");
            $pedido_id = $this->db->single()->id;

            // Insertar detalles
            foreach($data['productos'] as $key => $producto_id) {
                if(!empty($producto_id) && !empty($data['cantidades'][$key])) {
                    $this->db->query("INSERT INTO pedidos_detalles (pedido_id, producto_id, cantidad_solicitada) 
                                      VALUES (:pedido, :producto, :cantidad)");
                    $this->db->bind(':pedido', $pedido_id);
                    $this->db->bind(':producto', $producto_id);
                    $this->db->bind(':cantidad', $data['cantidades'][$key]);
                    $this->db->execute();
                }
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getOrderById($id) {
        $this->db->query("SELECT p.*, s.nombre as sede_nombre, u.nombre as usuario_nombre, u.apellidos as usuario_apellidos 
                          FROM pedidos p 
                          JOIN sedes s ON p.sede_origen_id = s.id 
                          JOIN usuarios u ON p.usuario_id = u.id 
                          WHERE p.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getOrderDetails($id) {
        $this->db->query("SELECT d.*, p.nombre as producto_nombre, p.codigo, um.abreviatura as unidad 
                          FROM pedidos_detalles d 
                          JOIN productos p ON d.producto_id = p.id 
                          JOIN unidades_medida um ON p.unidad_id = um.id 
                          WHERE d.pedido_id = :id");
        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }

    public function dispatchOrder($pedido_id, $usuario_despacho_id) {
        try {
            $almacen_central_id = 1; // ID del almacén central

            // 1. Cambiar estado del pedido
            $this->db->query("UPDATE pedidos SET estado = 'despachado' WHERE id = :id");
            $this->db->bind(':id', $pedido_id);
            $this->db->execute();

            // 2. Obtener detalles para descontar stock
            $detalles = $this->getOrderDetails($pedido_id);
            $pedido = $this->getOrderById($pedido_id);

            foreach($detalles as $det) {
                // Actualizar cantidad entregada al 100% (simplificación para el MVP)
                $this->db->query("UPDATE pedidos_detalles SET cantidad_entregada = cantidad_solicitada, estado_item = 'completo' WHERE id = :id");
                $this->db->bind(':id', $det->id);
                $this->db->execute();

                // Obtener stock actual del almacén
                $this->db->query("SELECT stock_actual FROM stock_sedes WHERE producto_id = :prod AND sede_id = :sede");
                $this->db->bind(':prod', $det->producto_id);
                $this->db->bind(':sede', $almacen_central_id);
                $stockRow = $this->db->single();

                $stock_anterior = $stockRow ? $stockRow->stock_actual : 0;
                $stock_nuevo = $stock_anterior - $det->cantidad_solicitada;

                // Actualizar Stock Almacén Central
                if($stockRow) {
                    $this->db->query("UPDATE stock_sedes SET stock_actual = :nuevo WHERE producto_id = :prod AND sede_id = :sede");
                    $this->db->bind(':nuevo', $stock_nuevo);
                    $this->db->bind(':prod', $det->producto_id);
                    $this->db->bind(':sede', $almacen_central_id);
                    $this->db->execute();
                }

                // Registrar en Kardex (Salida por Traslado)
                $this->db->query("INSERT INTO movimientos_inventario (producto_id, sede_id, usuario_id, tipo_movimiento, cantidad, stock_anterior, stock_nuevo, referencia_id, motivo) 
                                  VALUES (:prod, :sede, :user, 'salida_traslado', :cant, :ant, :nuev, :ref, :motivo)");
                $this->db->bind(':prod', $det->producto_id);
                $this->db->bind(':sede', $almacen_central_id);
                $this->db->bind(':user', $usuario_despacho_id);
                $this->db->bind(':cant', $det->cantidad_solicitada);
                $this->db->bind(':ant', $stock_anterior);
                $this->db->bind(':nuev', $stock_nuevo);
                $this->db->bind(':ref', $pedido_id);
                $this->db->bind(':motivo', 'Despacho Pedido ' . $pedido->codigo_pedido . ' a ' . $pedido->sede_nombre);
                $this->db->execute();
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
