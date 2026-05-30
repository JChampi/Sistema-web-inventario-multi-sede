<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <a href="<?php echo BASE_URL; ?>production" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Selecciona la receta e indica cuánto vas a fabricar.</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-4xl">
                <form action="<?php echo BASE_URL; ?>production/create" method="POST" class="p-8" id="productionForm" onsubmit="return confirm('Esta acción descontará el stock de los ingredientes y aumentará el producto final. ¿Continuar?');">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Receta / Fórmula a ejecutar <span class="text-red-500">*</span></label>
                            <select name="receta_id" id="receta_select" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white shadow-apple">
                                <option value="">Seleccione...</option>
                                <?php foreach($data['recipes'] as $rec): ?>
                                    <option value="<?php echo $rec->id; ?>" data-yield="<?php echo $rec->rendimiento; ?>" data-unit="<?php echo $rec->abreviatura; ?>">
                                        <?php echo $rec->producto_nombre; ?> (Rinde: <?php echo floatval($rec->rendimiento) . ' ' . $rec->abreviatura; ?> base)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Cantidad Final a Obtener <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" step="0.01" name="cantidad_producida" id="cantidad_producida" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 shadow-apple" placeholder="0.00" disabled>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-midnight-500 font-bold" id="final_unit_display">UND</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-midnight-900 mb-4 border-b pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-calculator text-blue-600"></i> Proyección de Consumo (Ingredientes a descontar)
                    </h3>

                    <div class="bg-midnight-50 border border-midnight-200 rounded-xl p-4 mb-6">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-xs text-midnight-500 uppercase">
                                    <th class="pb-3 w-1/2">Insumo</th>
                                    <th class="pb-3 text-right">Cant. Base (Receta)</th>
                                    <th class="pb-3 text-right">Cant. Total a Descontar</th>
                                </tr>
                            </thead>
                            <tbody id="ingredients_preview" class="text-sm divide-y divide-gray-100">
                                <tr>
                                    <td colspan="3" class="p-4 text-center text-midnight-400 italic">Selecciona una receta e ingresa la cantidad a producir para ver el cálculo.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-midnight-100">
                        <a href="<?php echo BASE_URL; ?>production" class="px-6 py-2.5 border border-midnight-200 text-midnight-700 rounded-xl hover:bg-midnight-50 font-medium transition">Cancelar</a>
                        <button type="submit" id="btn_submit" class="px-6 py-2.5 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-medium transition flex items-center gap-2" disabled>
                            <i class="fa-solid fa-play"></i> Ejecutar Producción
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>


<?php require_once '../frontend/views/layouts/footer.php'; ?>
