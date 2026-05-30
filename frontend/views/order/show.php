<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4 justify-between">
                <div class="flex items-center gap-4">
                    <a href="<?php echo BASE_URL; ?>order" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                        <p class="text-sm text-midnight-500">Revisa la solicitud, verifica el stock y procede con el despacho.</p>
                    </div>
                </div>
                
                <?php if($data['pedido']->estado == 'pendiente'): ?>
                <form action="<?php echo BASE_URL; ?>order/dispatch/<?php echo $data['pedido']->id; ?>" method="POST" onsubmit="return confirm('¿Confirmas que se despachará este pedido y se descontará el stock del almacén central?');">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-xl shadow-apple font-bold transition flex items-center gap-2">
                        <i class="fa-solid fa-truck-fast"></i> Aprobar y Despachar Pedido
                    </button>
                </form>
                <?php endif; ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Información General -->
                <div class="bg-white rounded-xl shadow-apple border border-midnight-100 p-6 md:col-span-1">
                    <h3 class="text-lg font-bold text-midnight-900 mb-4 border-b pb-2"><i class="fa-solid fa-circle-info text-brand-700"></i> Datos del Pedido</h3>
                    
                    <div class="space-y-4 text-sm">
                        <div>
                            <p class="text-midnight-500 font-semibold mb-1">Estado Actual</p>
                            <?php 
                                $badgeClass = 'bg-midnight-50 text-midnight-700';
                                if($data['pedido']->estado == 'pendiente') $badgeClass = 'bg-yellow-100 text-yellow-700';
                                if($data['pedido']->estado == 'despachado') $badgeClass = 'bg-blue-100 text-blue-700';
                                if($data['pedido']->estado == 'entregado') $badgeClass = 'bg-green-100 text-green-700';
                            ?>
                            <span class="py-1 px-3 rounded-full font-bold uppercase tracking-wide <?php echo $badgeClass; ?>">
                                <?php echo $data['pedido']->estado; ?>
                            </span>
                        </div>
                        <div>
                            <p class="text-midnight-500 font-semibold">Sede Solicitante</p>
                            <p class="font-bold text-midnight-900 text-lg"><i class="fa-solid fa-shop text-midnight-400"></i> <?php echo $data['pedido']->sede_nombre; ?></p>
                        </div>
                        <div>
                            <p class="text-midnight-500 font-semibold">Solicitado por</p>
                            <p class="font-medium text-midnight-900"><?php echo $data['pedido']->usuario_nombre . ' ' . $data['pedido']->usuario_apellidos; ?></p>
                        </div>
                        <div>
                            <p class="text-midnight-500 font-semibold">Fecha de Pedido</p>
                            <p class="font-medium text-midnight-900"><?php echo date('d/m/Y h:i A', strtotime($data['pedido']->fecha_pedido)); ?></p>
                        </div>
                        <div>
                            <p class="text-midnight-500 font-semibold">Prioridad</p>
                            <p class="font-bold text-midnight-900 uppercase"><?php echo $data['pedido']->prioridad; ?></p>
                        </div>
                        <?php if($data['pedido']->observaciones): ?>
                        <div class="bg-yellow-50 p-3 rounded border border-yellow-200 mt-4">
                            <p class="text-yellow-800 font-semibold text-xs mb-1"><i class="fa-solid fa-comment"></i> Observaciones</p>
                            <p class="text-yellow-700 italic"><?php echo $data['pedido']->observaciones; ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Detalles de Productos -->
                <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden md:col-span-2">
                    <div class="p-6 border-b border-midnight-100 bg-midnight-50">
                        <h3 class="text-lg font-bold text-midnight-900"><i class="fa-solid fa-boxes-packing text-brand-700"></i> Lista de Insumos Solicitados</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-white text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                    <th class="p-4 font-semibold">Código</th>
                                    <th class="p-4 font-semibold">Producto</th>
                                    <th class="p-4 font-semibold text-right">Cant. Solicitada</th>
                                    <th class="p-4 font-semibold text-right">Cant. Entregada</th>
                                    <th class="p-4 font-semibold text-center">Estado Ítem</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-100">
                                <?php foreach($data['detalles'] as $item): ?>
                                <tr class="hover:bg-midnight-50 transition">
                                    <td class="p-4 text-xs font-mono text-midnight-500"><?php echo $item->codigo; ?></td>
                                    <td class="p-4 font-bold text-midnight-900"><?php echo $item->producto_nombre; ?></td>
                                    <td class="p-4 text-right font-bold text-brand-700"><?php echo floatval($item->cantidad_solicitada) . ' ' . $item->unidad; ?></td>
                                    <td class="p-4 text-right font-bold text-green-600"><?php echo floatval($item->cantidad_entregada) . ' ' . $item->unidad; ?></td>
                                    <td class="p-4 text-center">
                                        <?php if($item->estado_item == 'completo'): ?>
                                            <i class="fa-solid fa-circle-check text-green-500" title="Completo"></i>
                                        <?php elseif($item->estado_item == 'pendiente'): ?>
                                            <i class="fa-solid fa-clock text-yellow-500" title="Pendiente"></i>
                                        <?php else: ?>
                                            <i class="fa-solid fa-circle-exclamation text-red-500" title="Parcial / Sin Stock"></i>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
