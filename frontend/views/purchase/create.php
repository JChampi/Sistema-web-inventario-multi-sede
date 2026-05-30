<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <a href="<?php echo BASE_URL; ?>purchase" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Ingreso de mercancía al almacén central e inyección de stock</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-6xl">
                <form action="<?php echo BASE_URL; ?>purchase/create" method="POST" class="p-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Proveedor</label>
                            <select name="proveedor_id" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="">Seleccione el proveedor...</option>
                                <?php foreach($data['suppliers'] as $sup): ?>
                                    <option value="<?php echo $sup->id; ?>"><?php echo $sup->nombre_empresa; ?> (<?php echo $sup->ruc_dni; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">N° Factura / Boleta</label>
                            <input type="text" name="numero_factura" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="F001-00142">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Fecha de Compra</label>
                            <input type="date" name="fecha_compra" required value="<?php echo date('Y-m-d'); ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-midnight-900 mb-4 border-b pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-boxes-packing text-brand-700"></i> Detalle de Ingreso (Suma al Stock)
                    </h3>

                    <div class="bg-midnight-50 border border-midnight-200 rounded-xl p-4 mb-6">
                        <table class="w-full text-left" id="productos-table">
                            <thead>
                                <tr class="text-xs text-midnight-500 uppercase">
                                    <th class="pb-3 w-1/2">Producto</th>
                                    <th class="pb-3 w-1/6">Cantidad</th>
                                    <th class="pb-3 w-1/6">Precio Unit. ($)</th>
                                    <th class="pb-3 w-1/6">Subtotal</th>
                                    <th class="pb-3 w-12 text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="productos-body">
                                <tr class="item-row">
                                    <td class="pr-2 pb-2">
                                        <select name="productos[]" required class="w-full px-3 py-2 border border-midnight-200 rounded focus:ring-brand-500 focus:border-brand-500 bg-white text-sm product-select">
                                            <option value="">Selecciona producto...</option>
                                            <?php foreach($data['products'] as $prod): ?>
                                                <option value="<?php echo $prod->id; ?>" data-unit="<?php echo $prod->unidad; ?>"><?php echo $prod->nombre; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td class="pr-2 pb-2">
                                        <div class="relative">
                                            <input type="number" name="cantidades[]" step="0.01" required min="0.1" class="w-full px-3 py-2 border border-midnight-200 rounded focus:ring-brand-500 focus:border-brand-500 text-sm qty-input" placeholder="0.00">
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <span class="text-midnight-500 text-xs font-bold unit-display">UND</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="pr-2 pb-2">
                                        <input type="number" name="precios[]" step="0.01" required min="0" class="w-full px-3 py-2 border border-midnight-200 rounded focus:ring-brand-500 focus:border-brand-500 text-sm price-input" placeholder="0.00">
                                    </td>
                                    <td class="pr-2 pb-2">
                                        <input type="text" readonly class="w-full px-3 py-2 border-transparent bg-transparent text-sm font-bold text-midnight-700 subtotal-display" value="$0.00">
                                    </td>
                                    <td class="pb-2 text-center">
                                        <button type="button" class="text-red-500 hover:text-red-700 remove-row"><i class="fa-solid fa-trash-can"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <div class="flex justify-between items-center mt-4">
                            <button type="button" id="add-row" class="text-sm text-brand-700 font-medium hover:text-brand-800 flex items-center gap-1">
                                <i class="fa-solid fa-plus-circle"></i> Agregar producto
                            </button>
                            <div class="text-xl font-bold text-midnight-900">
                                Total: <span id="gran-total" class="text-brand-700">$0.00</span>
                                <input type="hidden" name="total" id="total-input" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-midnight-100">
                        <button type="submit" class="px-8 py-3 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-bold transition flex items-center gap-2">
                            <i class="fa-solid fa-check"></i> Registrar Compra e Inyectar Stock
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </main>
</div>


<?php require_once '../frontend/views/layouts/footer.php'; ?>
