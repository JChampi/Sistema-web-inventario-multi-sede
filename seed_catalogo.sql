USE inventory_system;

-- Seed Data para Categorías
INSERT INTO categorias (nombre, descripcion, estado) VALUES 
('Lácteos', 'Quesos, leche, mantequilla', 'activo'),
('Verduras', 'Tomates, cebollas, pimientos', 'activo'),
('Carnes', 'Pepperoni, jamón, salchicha', 'activo'),
('Empaques', 'Cajas de pizza, bolsas', 'activo'),
('Bebidas', 'Gaseosas, aguas', 'activo'),
('Abarrotes', 'Harina, levadura, sal', 'activo');

-- Seed Data para Unidades de Medida
INSERT INTO unidades_medida (nombre, abreviatura, tipo) VALUES 
('Kilogramos', 'KG', 'peso'),
('Gramos', 'GR', 'peso'),
('Litros', 'L', 'volumen'),
('Mililitros', 'ML', 'volumen'),
('Unidades', 'UND', 'unidad'),
('Cajas', 'CAJA', 'unidad'),
('Sacos', 'SACO', 'peso');
