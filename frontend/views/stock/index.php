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
                    <p class="text-sm text-midnight-500">Historial completo de movimientos de inventario y auditoría (Kardex)</p>
                </div>
                <div class="flex gap-2">
                    <button class="bg-white border border-midnight-200 text-midnight-600 hover:bg-midnight-50 px-4 py-2 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                        <i class="fa-solid fa-file-excel text-green-600"></i> Exportar
                    </button>
                    <button class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                        <i class="fa-solid fa-boxes-packing"></i> Registrar Movimiento
                    </button>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden">
                <div class="p-4 border-b border-midnight-100 bg-midnight-50 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-midnight-400"></i>
                    <h3 class="font-semibold text-midnight-700">Últimos Movimientos (Kardex Global)</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                <th class="p-4 font-semibold">Fecha / Hora</th>
                                <th class="p-4 font-semibold">Producto</th>
                                <th class="p-4 font-semibold">Sede</th>
                                <th class="p-4 font-semibold">Tipo Movimiento</th>
                                <th class="p-4 font-semibold text-right">Cant.</th>
                                <th class="p-4 font-semibold text-right">Saldo Final</th>
                                <th class="p-4 font-semibold">Responsable</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php if(empty($data['kardex'])): ?>
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-midnight-500">
                                        <i class="fa-solid fa-folder-open text-4xl text-gray-300 mb-3 block"></i>
                                        Aún no hay movimientos de inventario registrados.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($data['kardex'] as $mov): ?>
                                <tr class="hover:bg-midnight-50 transition group">
                                    <td class="p-4 text-midnight-600 text-xs"><?php echo date('d/m/Y H:i:s', strtotime($mov->created_at)); ?></td>
                                    <td class="p-4">
                                        <p class="font-semibold text-midnight-900"><?php echo $mov->producto_nombre; ?></p>
                                        <p class="text-xs text-midnight-500"><?php echo $mov->codigo; ?></p>
                                    </td>
                                    <td class="p-4 text-midnight-600"><?php echo $mov->sede_nombre; ?></td>
                                    <td class="p-4">
                                        <?php 
                                            $tipoClass = 'text-midnight-600';
                                            $icon = 'fa-circle-dot';
                                            if (strpos($mov->tipo_movimiento, 'ingreso') !== false || strpos($mov->tipo_movimiento, 'positivo') !== false) {
                                                $tipoClass = 'text-green-600 bg-green-50';
                                                $icon = 'fa-arrow-trend-up';
                                            } else if (strpos($mov->tipo_movimiento, 'salida') !== false || strpos($mov->tipo_movimiento, 'negativo') !== false || $mov->tipo_movimiento == 'merma') {
                                                $tipoClass = 'text-red-600 bg-red-50';
                                                $icon = 'fa-arrow-trend-down';
                                            }
                                        ?>
                                        <span class="px-2 py-1 rounded text-xs font-semibold uppercase tracking-wide inline-flex items-center gap-1 <?php echo $tipoClass; ?>">
                                            <i class="fa-solid <?php echo $icon; ?>"></i>
                                            <?php echo str_replace('_', ' ', $mov->tipo_movimiento); ?>
                                        </span>
                                    </td>
                                    <td class="p-4 font-bold text-right <?php echo (strpos($tipoClass, 'green') !== false) ? 'text-green-600' : 'text-red-600'; ?>">
                                        <?php echo (strpos($tipoClass, 'green') !== false ? '+' : '-') . $mov->cantidad; ?>
                                    </td>
                                    <td class="p-4 font-bold text-midnight-900 text-right">
                                        <?php echo $mov->stock_nuevo; ?>
                                    </td>
                                    <td class="p-4 text-midnight-600 text-xs">
                                        <?php echo $mov->usuario_nombre . ' ' . $mov->usuario_apellidos; ?>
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
