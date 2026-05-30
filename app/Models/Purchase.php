<?php
class Purchase {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getPurchases() {
        $this->db->query("SELECT c.*, p.nombre_empresa 
                          FROM compras c 
                          JOIN proveedores p ON c.proveedor_id = p.id 
                          ORDER BY c.fecha_compra DESC, c.id DESC");
        return $this->db->resultSet();
    }

    public function getSuppliers() {
        // En un sistema real esto vendría de la DB, para el demo si está vacío insertamos uno
        $this->db->query("SELECT * FROM proveedores");
        $proveedores = $this->db->resultSet();
        if(empty($proveedores)) {
            $this->db->query("INSERT INTO proveedores (nombre_empresa, ruc_dni, contacto) VALUES ('Proveedor Global S.A.', '20123456789', 'Juan Perez')");
            $this->db->execute();
            $this->db->query("SELECT * FROM proveedores");
            return $this->db->resultSet();
        }
        return $proveedores;
    }

    public function getProducts() {
        $this->db->query("SELECT p.*, u.abreviatura as unidad 
                          FROM productos p 
                          LEFT JOIN unidades_medida u ON p.unidad_id = u.id");
        return $this->db->resultSet();
    }

    public function addPurchase($data) {
        try {
            // 1. Insertar la Compra (Cabecera)
            $this->db->query("INSERT INTO compras (proveedor_id, numero_factura, fecha_compra, total) 
                              VALUES (:proveedor, :factura, :fecha, :total)");
            $this->db->bind(':proveedor', $data['proveedor_id']);
            $this->db->bind(':factura', $data['numero_factura']);
            $this->db->bind(':fecha', $data['fecha_compra']);
            $this->db->bind(':total', $data['total']);
            $this->db->execute();
            
            $this->db->query("SELECT LAST_INSERT_ID() as id");
            $compra_id = $this->db->single()->id;

            // Almacén central asume ID 1 (Como se configuró en el seed)
            $almacen_central_id = 1;

            // 2. Procesar Detalles
            foreach($data['productos'] as $key => $producto_id) {
                if(!empty($producto_id) && !empty($data['cantidades'][$key])) {
                    $cantidad = $data['cantidades'][$key];
                    $precio = $data['precios'][$key];
                    $subtotal = $cantidad * $precio;

                    // A) Insertar detalle de compra
                    $this->db->query("INSERT INTO compras_detalles (compra_id, producto_id, cantidad, precio_unitario, subtotal) 
                                      VALUES (:compra, :producto, :cantidad, :precio, :subtotal)");
                    $this->db->bind(':compra', $compra_id);
                    $this->db->bind(':producto', $producto_id);
                    $this->db->bind(':cantidad', $cantidad);
                    $this->db->bind(':precio', $precio);
                    $this->db->bind(':subtotal', $subtotal);
                    $this->db->execute();

                    // B) Actualizar Precio de Compra en el Catálogo de Productos
                    $this->db->query("UPDATE productos SET precio_compra = :precio WHERE id = :id");
                    $this->db->bind(':precio', $precio);
                    $this->db->bind(':id', $producto_id);
                    $this->db->execute();

                    // C) Actualizar / Crear Stock en el Almacén Central
                    $this->db->query("SELECT stock_actual FROM stock_sedes WHERE producto_id = :prod AND sede_id = :sede");
                    $this->db->bind(':prod', $producto_id);
                    $this->db->bind(':sede', $almacen_central_id);
                    $stockRow = $this->db->single();

                    $stock_anterior = 0;
                    if($stockRow) {
                        $stock_anterior = $stockRow->stock_actual;
                        $stock_nuevo = $stock_anterior + $cantidad;
                        $this->db->query("UPDATE stock_sedes SET stock_actual = :nuevo WHERE producto_id = :prod AND sede_id = :sede");
                        $this->db->bind(':nuevo', $stock_nuevo);
                        $this->db->bind(':prod', $producto_id);
                        $this->db->bind(':sede', $almacen_central_id);
                        $this->db->execute();
                    } else {
                        $stock_nuevo = $cantidad;
                        $this->db->query("INSERT INTO stock_sedes (producto_id, sede_id, stock_actual) VALUES (:prod, :sede, :nuevo)");
                        $this->db->bind(':nuevo', $stock_nuevo);
                        $this->db->bind(':prod', $producto_id);
                        $this->db->bind(':sede', $almacen_central_id);
                        $this->db->execute();
                    }

                    // D) Registrar Movimiento en Kardex
                    $this->db->query("INSERT INTO movimientos_inventario (producto_id, sede_id, usuario_id, tipo_movimiento, cantidad, stock_anterior, stock_nuevo, referencia_id, motivo) 
                                      VALUES (:prod, :sede, :user, 'ingreso_compra', :cant, :ant, :nuev, :ref, :motivo)");
                    $this->db->bind(':prod', $producto_id);
                    $this->db->bind(':sede', $almacen_central_id);
                    $this->db->bind(':user', $_SESSION['user_id']);
                    $this->db->bind(':cant', $cantidad);
                    $this->db->bind(':ant', $stock_anterior);
                    $this->db->bind(':nuev', $stock_nuevo);
                    $this->db->bind(':ref', $compra_id);
                    $this->db->bind(':motivo', 'Compra Fac. ' . $data['numero_factura']);
                    $this->db->execute();
                }
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
