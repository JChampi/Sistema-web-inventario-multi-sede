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
                    <p class="text-sm text-midnight-500">Historial de lotes producidos (Descuenta ingredientes, suma producto final)</p>
                </div>
                <a href="<?php echo BASE_URL; ?>production/create" class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-play"></i> Iniciar Producción
                </a>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-midnight-50 text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                <th class="p-4 font-semibold">ID / Fecha</th>
                                <th class="p-4 font-semibold">Producto Fabricado</th>
                                <th class="p-4 font-semibold text-right">Cantidad Obtenida</th>
                                <th class="p-4 font-semibold">Sede Producción</th>
                                <th class="p-4 font-semibold">Responsable</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php if(empty($data['productions'])): ?>
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-midnight-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-industry text-4xl text-gray-300 mb-3"></i>
                                            <p>No se han registrado producciones aún.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($data['productions'] as $prod): ?>
                                <tr class="hover:bg-midnight-50 transition group">
                                    <td class="p-4">
                                        <span class="font-bold text-midnight-900 block">LOTE-<?php echo str_pad($prod->id, 4, '0', STR_PAD_LEFT); ?></span>
                                        <span class="text-xs text-midnight-500"><?php echo date('d/m/Y H:i', strtotime($prod->fecha_produccion)); ?></span>
                                    </td>
                                    <td class="p-4">
                                        <p class="font-bold text-midnight-900"><?php echo $prod->producto_nombre; ?></p>
                                        <p class="text-xs text-midnight-500 font-mono"><?php echo $prod->codigo; ?></p>
                                    </td>
                                    <td class="p-4 text-right">
                                        <span class="font-bold text-green-600 bg-green-50 px-2 py-1 rounded border border-green-100">
                                            + <?php echo floatval($prod->cantidad_producida) . ' ' . $prod->abreviatura; ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-midnight-600">
                                        <i class="fa-solid fa-building-shield text-brand-700 mr-1"></i> <?php echo $prod->sede_nombre; ?>
                                    </td>
                                    <td class="p-4 text-midnight-600">
                                        <?php echo $prod->usuario_nombre; ?>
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
