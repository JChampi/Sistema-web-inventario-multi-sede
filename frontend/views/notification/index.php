<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-midnight-900"><i class="fa-solid fa-bell text-brand-700 mr-2"></i> <?php echo $data['title']; ?></h2>
                <p class="text-sm text-midnight-500 mt-1">Revisa todas las alertas del sistema generadas automáticamente según el Kardex y los Pedidos.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Alertas de Stock -->
                <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden flex flex-col">
                    <div class="p-5 border-b border-midnight-100 flex justify-between items-center bg-midnight-50">
                        <h3 class="font-bold text-midnight-900 flex items-center gap-2">
                            <i class="fa-solid fa-arrow-trend-down text-red-500"></i> Alertas de Stock Crítico
                        </h3>
                        <span class="bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full"><?php echo count($data['alertasStock']); ?></span>
                    </div>
                    
                    <div class="p-0 flex-1 overflow-y-auto" style="max-height: 500px;">
                        <?php if(empty($data['alertasStock'])): ?>
                            <div class="p-8 text-center text-midnight-500">
                                <i class="fa-regular fa-face-smile-beam text-4xl text-gray-300 mb-3 block"></i>
                                ¡Excelente! Todos los productos tienen stock saludable.
                            </div>
                        <?php else: ?>
                            <ul class="divide-y divide-gray-100">
                            <?php foreach($data['alertasStock'] as $alerta): ?>
                                <li class="p-4 hover:bg-red-50 transition cursor-default">
                                    <div class="flex justify-between items-start mb-1">
                                        <h4 class="font-bold text-midnight-900 text-sm"><?php echo $alerta->producto_nombre; ?></h4>
                                        <span class="text-xs font-bold text-red-600 bg-red-100 px-2 py-0.5 rounded">¡Crítico!</span>
                                    </div>
                                    <p class="text-xs text-midnight-500 mb-2">Ubicado en: <span class="font-semibold text-midnight-700"><?php echo $alerta->sede_nombre; ?></span></p>
                                    
                                    <div class="flex items-center justify-between text-sm">
                                        <div>
                                            <span class="text-midnight-500 text-xs">Stock Actual</span>
                                            <p class="font-bold text-midnight-900"><?php echo $alerta->stock_actual . ' ' . $alerta->abreviatura; ?></p>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-midnight-500 text-xs">Mínimo Requerido</span>
                                            <p class="font-bold text-midnight-900"><?php echo $alerta->stock_minimo . ' ' . $alerta->abreviatura; ?></p>
                                        </div>
                                    </div>
                                    <div class="mt-2 w-full bg-gray-200 rounded-full h-1.5">
                                        <?php 
                                            $percent = ($alerta->stock_minimo > 0) ? ($alerta->stock_actual / $alerta->stock_minimo) * 100 : 0; 
                                            $percent = min(100, max(0, $percent));
                                        ?>
                                        <div class="bg-red-500 h-1.5 rounded-full" style="width: <?php echo $percent; ?>%"></div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Alertas de Pedidos -->
                <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden flex flex-col">
                    <div class="p-5 border-b border-midnight-100 flex justify-between items-center bg-midnight-50">
                        <h3 class="font-bold text-midnight-900 flex items-center gap-2">
                            <i class="fa-solid fa-truck-ramp-box text-blue-500"></i> Pedidos y Traslados Recientes
                        </h3>
                    </div>
                    
                    <div class="p-0 flex-1 overflow-y-auto" style="max-height: 500px;">
                        <?php if(empty($data['pedidosRecientes'])): ?>
                            <div class="p-8 text-center text-midnight-500">
                                <i class="fa-solid fa-box-open text-4xl text-gray-300 mb-3 block"></i>
                                No hay pedidos registrados recientemente.
                            </div>
                        <?php else: ?>
                            <ul class="divide-y divide-gray-100">
                            <?php foreach($data['pedidosRecientes'] as $pedido): ?>
                                <li class="p-4 hover:bg-blue-50 transition">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-bold text-midnight-900 text-sm">Pedido #<?php echo $pedido->codigo_pedido; ?></h4>
                                        <?php if($pedido->estado == 'pendiente'): ?>
                                            <span class="text-xs font-bold text-amber-600 bg-amber-100 px-2 py-0.5 rounded">Pendiente</span>
                                        <?php elseif($pedido->estado == 'despachado'): ?>
                                            <span class="text-xs font-bold text-blue-600 bg-blue-100 px-2 py-0.5 rounded">Despachado</span>
                                        <?php elseif($pedido->estado == 'entregado'): ?>
                                            <span class="text-xs font-bold text-green-600 bg-green-100 px-2 py-0.5 rounded">Entregado</span>
                                        <?php else: ?>
                                            <span class="text-xs font-bold text-midnight-600 bg-midnight-50 px-2 py-0.5 rounded"><?php echo ucfirst($pedido->estado); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-xs text-midnight-500 mb-2">
                                        Sede Solicitante: <span class="font-semibold text-midnight-700"><?php echo $pedido->sede_nombre; ?></span>
                                    </p>
                                    <div class="flex justify-between items-center mt-3">
                                        <span class="text-[11px] text-midnight-400 font-medium"><i class="fa-regular fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($pedido->fecha_pedido)); ?></span>
                                        <a href="<?php echo BASE_URL; ?>order/view/<?php echo $pedido->id; ?>" class="text-xs font-bold text-brand-700 hover:underline">Ver detalle <i class="fa-solid fa-arrow-right ml-1"></i></a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
