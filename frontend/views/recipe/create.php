<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <a href="<?php echo BASE_URL; ?>recipe" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Diseña un nuevo producto a partir de la suma de otros insumos</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-5xl">
                <form action="<?php echo BASE_URL; ?>recipe/create" method="POST" class="p-8">
                    
                    <div class="bg-brand-50 border border-brand-100 rounded-xl p-6 mb-8 flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-brand-800 mb-1">Producto Final (A Preparar)</label>
                            <select name="producto_compuesto_id" required class="w-full px-4 py-2 border border-brand-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white shadow-apple" id="producto_final_select">
                                <option value="">Seleccione el producto del catálogo...</option>
                                <?php foreach($data['productsToCompose'] as $prod): ?>
                                    <option value="<?php echo $prod->id; ?>" data-unit="<?php echo $prod->unidad; ?>"><?php echo $prod->codigo; ?> - <?php echo $prod->nombre; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-xs text-brand-600 mt-2"><i class="fa-solid fa-circle-info"></i> Si el producto no aparece, créalo primero en el menú "Productos".</p>
                        </div>
                        <div class="w-full md:w-1/3">
                            <label class="block text-sm font-semibold text-brand-800 mb-1">Rendimiento por Preparación</label>
                            <div class="relative">
                                <input type="number" name="rendimiento" step="0.01" required class="w-full px-4 py-2 border border-brand-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 shadow-apple" placeholder="1.00">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-brand-600 font-bold" id="final_unit_display">UND</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-midnight-900 mb-4 border-b pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-flask text-purple-600"></i> Ingredientes necesarios
                    </h3>

                    <div class="bg-midnight-50 border border-midnight-200 rounded-xl p-4 mb-6">
                        <table class="w-full text-left" id="productos-table">
                            <thead>
                                <tr class="text-xs text-midnight-500 uppercase">
                                    <th class="pb-3 w-3/4">Insumo / Ingrediente</th>
                                    <th class="pb-3 w-1/4">Cantidad a descontar</th>
                                    <th class="pb-3 w-12 text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="productos-body">
                                <tr class="item-row">
                                    <td class="pr-2 pb-2">
                                        <select name="ingredientes[]" required class="w-full px-3 py-2 border border-midnight-200 rounded focus:ring-brand-500 focus:border-brand-500 bg-white text-sm product-select">
                                            <option value="">Selecciona insumo...</option>
                                            <?php foreach($data['allProducts'] as $prod): ?>
                                                <option value="<?php echo $prod->id; ?>" data-unit="<?php echo $prod->unidad; ?>"><?php echo $prod->nombre; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td class="pr-2 pb-2">
                                        <div class="relative">
                                            <input type="number" name="cantidades[]" step="0.0001" required min="0.0001" class="w-full px-3 py-2 border border-midnight-200 rounded focus:ring-brand-500 focus:border-brand-500 text-sm qty-input" placeholder="0.0000">
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <span class="text-midnight-500 text-xs font-bold unit-display">UND</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="pb-2 text-center">
                                        <button type="button" class="text-red-500 hover:text-red-700 remove-row"><i class="fa-solid fa-trash-can"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <button type="button" id="add-row" class="mt-2 text-sm text-brand-700 font-medium hover:text-brand-800 flex items-center gap-1">
                            <i class="fa-solid fa-plus-circle"></i> Agregar ingrediente
                        </button>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-medium text-midnight-700 mb-1">Instrucciones de Preparación (Opcional)</label>
                        <textarea name="instrucciones" rows="3" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="Ej. Mezclar la harina con agua tibia, dejar reposar 30 mins..."></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-midnight-100">
                        <button type="submit" class="px-8 py-3 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-bold transition flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> Guardar Receta
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </main>
</div>


<?php require_once '../frontend/views/layouts/footer.php'; ?>
