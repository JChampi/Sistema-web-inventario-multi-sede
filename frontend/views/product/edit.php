<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <a href="<?php echo BASE_URL; ?>product" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Actualizar la información de este producto o insumo</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-4xl">
                <form action="<?php echo BASE_URL; ?>product/edit/<?php echo $data['product']->id; ?>" method="POST" class="p-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Código / SKU <span class="text-red-500">*</span></label>
                            <input type="text" name="codigo" required value="<?php echo $data['product']->codigo; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Nombre del Producto <span class="text-red-500">*</span></label>
                            <input type="text" name="nombre" required value="<?php echo $data['product']->nombre; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Descripción</label>
                            <textarea name="descripcion" rows="3" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500"><?php echo $data['product']->descripcion; ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Categoría <span class="text-red-500">*</span></label>
                            <select name="categoria_id" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="">Seleccione...</option>
                                <?php foreach($data['categories'] as $cat): ?>
                                    <option value="<?php echo $cat->id; ?>" <?php echo ($cat->id == $data['product']->categoria_id) ? 'selected' : ''; ?>>
                                        <?php echo $cat->nombre; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Unidad de Medida <span class="text-red-500">*</span></label>
                            <select name="unidad_id" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="">Seleccione...</option>
                                <?php foreach($data['units'] as $unit): ?>
                                    <option value="<?php echo $unit->id; ?>" <?php echo ($unit->id == $data['product']->unidad_id) ? 'selected' : ''; ?>>
                                        <?php echo $unit->nombre; ?> (<?php echo $unit->abreviatura; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Precio Compra Base</label>
                            <input type="number" step="0.01" name="precio_compra" value="<?php echo $data['product']->precio_compra; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-midnight-900 mb-4 border-b pb-2"><i class="fa-solid fa-boxes-stacked text-brand-700"></i> Niveles de Stock</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 bg-midnight-50 p-6 rounded-xl border border-midnight-100">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Stock Mínimo</label>
                            <input type="number" step="0.01" name="stock_minimo" value="<?php echo $data['product']->stock_minimo; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1 text-red-600">Stock Crítico</label>
                            <input type="number" step="0.01" name="stock_critico" value="<?php echo $data['product']->stock_critico; ?>" class="w-full px-4 py-2 border border-red-300 rounded-xl focus:ring-red-500 focus:border-red-500 bg-red-50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Stock Máximo</label>
                            <input type="number" step="0.01" name="stock_maximo" value="<?php echo $data['product']->stock_maximo; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-midnight-100">
                        <a href="<?php echo BASE_URL; ?>product" class="px-6 py-2.5 border border-midnight-200 text-midnight-700 rounded-xl hover:bg-midnight-50 font-medium transition">Cancelar</a>
                        <button type="submit" class="px-6 py-2.5 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-medium transition flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> Guardar Cambios
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
