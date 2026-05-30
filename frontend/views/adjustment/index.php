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
                    <p class="text-sm text-midnight-500">Historial de correcciones manuales y pérdidas de inventario</p>
                </div>
                <a href="<?php echo BASE_URL; ?>adjustment/create" class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-scale-unbalanced"></i> Registrar Ajuste
                </a>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-midnight-50 text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                <th class="p-4 font-semibold">Fecha / Hora</th>
                                <th class="p-4 font-semibold">Producto</th>
                                <th class="p-4 font-semibold">Tipo</th>
                                <th class="p-4 font-semibold text-right">Variación</th>
                                <th class="p-4 font-semibold">Responsable</th>
                                <th class="p-4 font-semibold">Motivo</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php if(empty($data['adjustments'])): ?>
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-midnight-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-clipboard-check text-4xl text-gray-300 mb-3"></i>
                                            <p>No se han registrado ajustes manuales ni mermas en el inventario.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($data['adjustments'] as $adj): ?>
                                <tr class="hover:bg-midnight-50 transition group">
                                    <td class="p-4 text-xs text-midnight-500">
                                        <?php echo date('d/m/Y H:i', strtotime($adj->created_at)); ?>
                                    </td>
                                    <td class="p-4">
                                        <p class="font-bold text-midnight-900"><?php echo $adj->producto_nombre; ?></p>
                                        <p class="text-xs text-midnight-500 font-mono"><?php echo $adj->codigo; ?></p>
                                    </td>
                                    <td class="p-4">
                                        <?php if($adj->tipo_movimiento == 'ajuste_positivo'): ?>
                                            <span class="bg-blue-100 text-blue-700 py-1 px-3 rounded-full text-xs font-semibold">Ajuste Positivo</span>
                                        <?php elseif($adj->tipo_movimiento == 'merma'): ?>
                                            <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-semibold">Merma</span>
                                        <?php else: ?>
                                            <span class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-semibold">Ajuste Negativo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-right">
                                        <?php 
                                            $isPositive = ($adj->tipo_movimiento == 'ajuste_positivo');
                                            $color = $isPositive ? 'text-green-600' : 'text-red-600';
                                            $sign = $isPositive ? '+' : '-';
                                        ?>
                                        <span class="font-bold <?php echo $color; ?>">
                                            <?php echo $sign . ' ' . floatval($adj->cantidad); ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-midnight-600">
                                        <?php echo $adj->usuario_nombre; ?>
                                    </td>
                                    <td class="p-4 text-midnight-600 text-xs italic">
                                        <?php echo $adj->motivo; ?>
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
