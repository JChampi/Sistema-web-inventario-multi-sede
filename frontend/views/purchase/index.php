<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Historial de reabastecimiento y facturas de proveedores</p>
                </div>
                <a href="<?php echo BASE_URL; ?>purchase/create" class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Registrar Compra
                </a>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-midnight-50 text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                <th class="p-4 font-semibold">N° Factura</th>
                                <th class="p-4 font-semibold">Proveedor</th>
                                <th class="p-4 font-semibold">Fecha de Compra</th>
                                <th class="p-4 font-semibold">Total Facturado</th>
                                <th class="p-4 font-semibold text-center">Estado</th>
                                <th class="p-4 font-semibold text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php if(empty($data['purchases'])): ?>
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-midnight-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-file-invoice-dollar text-4xl text-gray-300 mb-3"></i>
                                            <p>No hay compras registradas. El almacén central no ha recibido insumos.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($data['purchases'] as $purchase): ?>
                                <tr class="hover:bg-midnight-50 transition group">
                                    <td class="p-4 font-bold text-midnight-900"><?php echo $purchase->numero_factura; ?></td>
                                    <td class="p-4 text-midnight-700 font-medium"><?php echo $purchase->nombre_empresa; ?></td>
                                    <td class="p-4 text-midnight-600"><?php echo date('d/m/Y', strtotime($purchase->fecha_compra)); ?></td>
                                    <td class="p-4 font-bold text-brand-700">$<?php echo number_format($purchase->total, 2); ?></td>
                                    <td class="p-4 text-center">
                                        <?php if($purchase->estado == 'completada'): ?>
                                            <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-semibold">Ingresado a Stock</span>
                                        <?php else: ?>
                                            <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-semibold">Anulada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-right">
                                        <button class="w-8 h-8 rounded border border-midnight-200 text-midnight-600 hover:bg-midnight-50 flex items-center justify-center transition" title="Ver Detalles">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
