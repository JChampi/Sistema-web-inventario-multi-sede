<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <a href="<?php echo BASE_URL; ?>adjustment" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Corrige discrepancias de stock por vencimiento, pérdida o conteo.</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-3xl">
                <form action="<?php echo BASE_URL; ?>adjustment/create" method="POST" class="p-8" onsubmit="return confirm('Esta acción afectará el stock general y quedará registrada permanentemente en el Kardex. ¿Deseas continuar?');">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Insumo / Producto a modificar <span class="text-red-500">*</span></label>
                            <select name="producto_id" id="producto_id" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white shadow-apple">
                                <option value="">Seleccione el producto...</option>
                                <?php foreach($data['products'] as $prod): ?>
                                    <option value="<?php echo $prod->id; ?>" data-unit="<?php echo $prod->abreviatura; ?>">
                                        <?php echo $prod->codigo; ?> - <?php echo $prod->nombre; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Tipo de Ajuste <span class="text-red-500">*</span></label>
                            <select name="tipo_movimiento" id="tipo_movimiento" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white shadow-apple">
                                <option value="">Seleccione el tipo...</option>
                                <option value="ajuste_positivo">Ajuste Positivo (+)</option>
                                <option value="ajuste_negativo">Ajuste Negativo (-)</option>
                                <option value="merma">Merma / Pérdida (-)</option>
                            </select>
                            <p class="text-xs text-midnight-500 mt-1" id="tipo_help">Define si esto sumará o restará stock.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Cantidad de Variación <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" step="0.01" min="0.01" name="cantidad" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 shadow-apple" placeholder="0.00">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-midnight-500 font-bold" id="unit_display">UND</span>
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Motivo / Justificación de la corrección <span class="text-red-500">*</span></label>
                            <textarea name="motivo" required rows="3" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 shadow-apple" placeholder="Ej: Las manzanas se descompusieron debido a una falla en el frigorífico."></textarea>
                        </div>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6 flex gap-3 text-sm text-yellow-800">
                        <i class="fa-solid fa-triangle-exclamation mt-1"></i>
                        <p><strong>Atención:</strong> Los ajustes de inventario impactan directamente en la valoración contable del almacén. Toda corrección será enlazada a tu usuario (<strong><?php echo $_SESSION['user_name']; ?></strong>) para fines de auditoría.</p>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-midnight-100">
                        <a href="<?php echo BASE_URL; ?>adjustment" class="px-6 py-2.5 border border-midnight-200 text-midnight-700 rounded-xl hover:bg-midnight-50 font-medium transition">Cancelar</a>
                        <button type="submit" class="px-6 py-2.5 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-medium transition flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> Procesar Ajuste
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>


<?php require_once '../frontend/views/layouts/footer.php'; ?>
