<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <a href="<?php echo BASE_URL; ?>order" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Solicita insumos al almacén central</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-5xl">
                <form action="<?php echo BASE_URL; ?>order/create" method="POST" class="p-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div>
                            <h3 class="text-lg font-semibold text-midnight-900 mb-4 border-b pb-2">Detalles del Pedido</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-midnight-700 mb-1">Prioridad</label>
                                    <select name="prioridad" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                        <option value="baja">Baja (Reposición estándar)</option>
                                        <option value="normal" selected>Normal</option>
                                        <option value="alta">Alta (Se necesita pronto)</option>
                                        <option value="urgente">Urgente (Falta de stock inminente)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-midnight-700 mb-1">Observaciones / Notas</label>
                                    <textarea name="observaciones" rows="3" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="Escribe aquí cualquier indicación para el almacenero..."></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                            <h4 class="text-blue-800 font-semibold mb-2 flex items-center gap-2"><i class="fa-solid fa-circle-info"></i> Información de Entrega</h4>
                            <ul class="text-sm text-blue-700 space-y-2">
                                <li><strong>Sede Solicitante:</strong> <?php echo $_SESSION['user_sede_id'] ? 'Local asignado' : 'Sin Sede (Admin)'; ?></li>
                                <li><strong>Solicitado por:</strong> <?php echo $_SESSION['user_name']; ?></li>
                                <li><strong>Fecha Estimada:</strong> <?php echo date('d/m/Y', strtotime('+1 day')); ?></li>
                            </ul>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-midnight-900 mb-4 border-b pb-2">Productos a Solicitar</h3>

                    <div class="bg-midnight-50 border border-midnight-200 rounded-xl p-4 mb-6">
                        <table class="w-full text-left" id="productos-table">
                            <thead>
                                <tr class="text-xs text-midnight-500 uppercase">
                                    <th class="pb-3 w-2/3">Producto / Insumo</th>
                                    <th class="pb-3 w-1/4">Cantidad Requerida</th>
                                    <th class="pb-3 w-12 text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="productos-body">
                                <tr class="item-row">
                                    <td class="pr-2 pb-2">
                                        <select name="productos[]" required class="w-full px-3 py-2 border border-midnight-200 rounded focus:ring-brand-500 focus:border-brand-500 bg-white text-sm product-select">
                                            <option value="">Selecciona un producto...</option>
                                            <?php foreach($data['products'] as $prod): ?>
                                                <option value="<?php echo $prod->id; ?>" data-unit="<?php echo $prod->unidad; ?>"><?php echo $prod->codigo; ?> - <?php echo $prod->nombre; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td class="pr-2 pb-2">
                                        <div class="relative">
                                            <input type="number" name="cantidades[]" step="0.01" required min="0.1" class="w-full px-3 py-2 border border-midnight-200 rounded focus:ring-brand-500 focus:border-brand-500 text-sm" placeholder="0.00">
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
                            <i class="fa-solid fa-plus-circle"></i> Agregar otra línea
                        </button>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="<?php echo BASE_URL; ?>order" class="px-6 py-2.5 border border-midnight-200 text-midnight-700 rounded-xl hover:bg-midnight-50 font-medium transition">Cancelar</a>
                        <button type="submit" class="px-6 py-2.5 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-medium transition flex items-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i> Enviar Pedido al Almacén
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </main>
</div>


<?php require_once '../frontend/views/layouts/footer.php'; ?>
