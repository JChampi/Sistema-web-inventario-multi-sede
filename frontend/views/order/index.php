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
                    <p class="text-sm text-midnight-500">Administra los requerimientos enviados al almacén central</p>
                </div>
                <a href="<?php echo BASE_URL; ?>order/create" class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Crear Pedido
                </a>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-midnight-50 text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                <th class="p-4 font-semibold">Cód. Pedido</th>
                                <th class="p-4 font-semibold">Sede Origen</th>
                                <th class="p-4 font-semibold">Solicitante</th>
                                <th class="p-4 font-semibold">Fecha</th>
                                <th class="p-4 font-semibold">Prioridad</th>
                                <th class="p-4 font-semibold text-center">Estado</th>
                                <th class="p-4 font-semibold text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php if(empty($data['orders'])): ?>
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-midnight-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-clipboard-list text-4xl text-gray-300 mb-3"></i>
                                            <p>No hay pedidos registrados en el sistema.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($data['orders'] as $order): ?>
                                <tr class="hover:bg-midnight-50 transition group">
                                    <td class="p-4 font-bold text-midnight-900"><?php echo $order->codigo_pedido; ?></td>
                                    <td class="p-4">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-store text-midnight-400"></i>
                                            <span class="font-medium text-midnight-700"><?php echo $order->sede_nombre ?: 'Sin Sede'; ?></span>
                                        </div>
                                    </td>
                                    <td class="p-4 text-midnight-600"><?php echo $order->usuario_nombre . ' ' . $order->usuario_apellidos; ?></td>
                                    <td class="p-4 text-midnight-600"><?php echo date('d/m/Y H:i', strtotime($order->fecha_pedido)); ?></td>
                                    
                                    <td class="p-4">
                                        <?php if($order->prioridad == 'alta' || $order->prioridad == 'urgente'): ?>
                                            <span class="text-red-600 font-semibold"><i class="fa-solid fa-fire text-red-500"></i> <?php echo ucfirst($order->prioridad); ?></span>
                                        <?php else: ?>
                                            <span class="text-midnight-600"><?php echo ucfirst($order->prioridad); ?></span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="p-4 text-center">
                                        <?php 
                                            $badgeClass = 'bg-midnight-50 text-midnight-700';
                                            if($order->estado == 'pendiente') $badgeClass = 'bg-orange-100 text-orange-700';
                                            if($order->estado == 'preparando') $badgeClass = 'bg-blue-100 text-blue-700';
                                            if($order->estado == 'despachado') $badgeClass = 'bg-purple-100 text-purple-700';
                                            if($order->estado == 'entregado') $badgeClass = 'bg-green-100 text-green-700';
                                        ?>
                                        <span class="<?php echo $badgeClass; ?> py-1 px-3 rounded-full text-xs font-semibold uppercase tracking-wide"><?php echo $order->estado; ?></span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="<?php echo BASE_URL; ?>order/show/<?php echo $order->id; ?>" class="w-8 h-8 rounded border border-midnight-200 text-midnight-600 hover:bg-midnight-50 flex items-center justify-center transition" title="Ver Detalles">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        </div>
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
