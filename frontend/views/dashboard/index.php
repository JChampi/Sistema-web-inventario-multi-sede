<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <!-- Sidebar -->
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden">
        <!-- Topbar -->
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <!-- Dashboard Content -->
        <div class="flex-1 overflow-y-auto p-8 bg-transparent">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-midnight-900 tracking-tight">Panel de Control</h2>
                    <p class="text-sm text-midnight-500 mt-1">Bienvenido de nuevo. Aquí tienes el resumen de hoy.</p>
                </div>
                <div class="flex gap-4">
                    <button class="bg-white border border-midnight-200 text-midnight-700 hover:text-brand-600 hover:border-brand-300 shadow-apple hover:shadow-apple px-6 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2">
                        <i class="fa-solid fa-download"></i> Reporte
                    </button>
                    <a href="<?php echo BASE_URL; ?>order/create" class="bg-brand-600 hover:bg-brand-700 text-white px-6 py-2.5 rounded-xl shadow-apple hover:shadow-apple-hover font-semibold transition-all hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Nuevo Pedido
                    </a>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 p-6 flex items-center gap-5 hover:shadow-apple-hover hover:-translate-y-1 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-midnight-500 font-bold uppercase tracking-widest">Pedidos de Hoy</p>
                        <h3 class="text-3xl font-black text-midnight-900 mt-1"><?php echo $data['pedidos_hoy']; ?></h3>
                    </div>
                </div>
                
                <!-- Card 2 -->
                <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 p-6 flex items-center gap-5 hover:shadow-apple-hover hover:-translate-y-1 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-midnight-500 font-bold uppercase tracking-widest">Valor Inventario</p>
                        <h3 class="text-3xl font-black text-midnight-900 mt-1">$<?php echo number_format($data['valor_inventario'], 2); ?></h3>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 p-6 flex items-center gap-5 hover:shadow-apple-hover hover:-translate-y-1 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl group-hover:bg-rose-500 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-midnight-500 font-bold uppercase tracking-widest">Insumos Críticos</p>
                        <h3 class="text-3xl font-black text-midnight-900 mt-1"><?php echo $data['insumos_criticos']; ?></h3>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 p-6 flex items-center gap-5 hover:shadow-apple-hover hover:-translate-y-1 transition-all group">
                    <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl group-hover:bg-purple-500 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-midnight-500 font-bold uppercase tracking-widest">Sedes Activas</p>
                        <h3 class="text-3xl font-black text-midnight-900 mt-1"><?php echo $data['sedes_activas']; ?></h3>
                    </div>
                </div>
            </div>

            <!-- Charts and Tables Area -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Recent Orders Table -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-midnight-100 flex justify-between items-center bg-transparent">
                        <h3 class="font-bold text-midnight-900 text-lg">Pedidos Internos Recientes</h3>
                        <a href="<?php echo BASE_URL; ?>order" class="text-sm text-brand-600 font-bold hover:text-brand-800 transition-colors bg-brand-50 hover:bg-brand-100 px-4 py-1.5 rounded-xl">Ver todos</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-midnight-50 text-midnight-500 text-[11px] uppercase tracking-widest border-b border-midnight-100">
                                    <th class="px-6 py-4 font-semibold">ID Pedido</th>
                                    <th class="px-6 py-4 font-semibold">Sede Destino</th>
                                    <th class="px-6 py-4 font-semibold">Fecha</th>
                                    <th class="px-6 py-4 font-semibold">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-midnight-100">
                                <?php if(empty($data['pedidos_recientes'])): ?>
                                    <tr>
                                        <td colspan="4" class="p-8 text-center text-midnight-500">No hay pedidos recientes.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($data['pedidos_recientes'] as $pedido): ?>
                                    <tr class="table-row-hover transition-colors">
                                        <td class="px-6 py-4 font-bold text-midnight-900"><?php echo $pedido->codigo_pedido; ?></td>
                                        <td class="px-6 py-4 text-midnight-600 font-medium"><?php echo $pedido->sede_nombre; ?></td>
                                        <td class="px-6 py-4 text-midnight-500"><?php echo date('d M Y, H:i', strtotime($pedido->fecha_pedido)); ?></td>
                                        <td class="px-6 py-4">
                                            <?php 
                                            $badgeClass = 'bg-midnight-100 text-midnight-700';
                                            if($pedido->estado == 'pendiente') $badgeClass = 'bg-amber-100 text-amber-700';
                                            if($pedido->estado == 'despachado') $badgeClass = 'bg-blue-100 text-blue-700';
                                            if($pedido->estado == 'entregado') $badgeClass = 'bg-emerald-100 text-emerald-700';
                                            ?>
                                            <span class="py-1 px-3 rounded-full text-xs font-bold tracking-wide <?php echo $badgeClass; ?>"><?php echo ucfirst($pedido->estado); ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Stock Alerts -->
                <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden flex flex-col">
                    <div class="px-6 py-5 border-b border-midnight-100 flex justify-between items-center bg-transparent">
                        <h3 class="font-bold text-midnight-900 text-lg flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                            Alertas de Stock
                        </h3>
                    </div>
                    <div class="p-0 flex-1 flex flex-col">
                        <?php if(empty($data['alertas_stock'])): ?>
                            <div class="p-8 text-center text-midnight-500 flex flex-col items-center justify-center flex-1">
                                <div class="w-16 h-16 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center text-3xl mb-4">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <p class="font-medium">Niveles óptimos.</p>
                                <p class="text-xs mt-1">Todo el inventario está sano.</p>
                            </div>
                        <?php else: ?>
                            <ul class="divide-y divide-midnight-100 flex-1 overflow-y-auto">
                                <?php foreach($data['alertas_stock'] as $alerta): ?>
                                <li class="p-5 hover:bg-midnight-50 transition-colors flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center border border-red-100">
                                            <i class="fa-solid fa-arrow-trend-down"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-midnight-900 leading-tight"><?php echo $alerta->producto_nombre; ?></p>
                                            <p class="text-xs text-midnight-500 mt-0.5"><?php echo $alerta->sede_nombre; ?></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-black text-red-600"><?php echo $alerta->stock_actual . ' ' . $alerta->abreviatura; ?></p>
                                        <p class="text-[10px] font-bold text-midnight-400 uppercase tracking-widest mt-0.5">Min: <?php echo $alerta->stock_minimo; ?></p>
                                    </div>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <?php if(!empty($data['alertas_stock'])): ?>
                        <div class="p-4 border-t border-midnight-100 text-center bg-midnight-50/50">
                            <a href="<?php echo BASE_URL; ?>purchase/create" class="text-sm text-brand-600 font-bold hover:text-brand-700 transition-colors">Reabastecer Insumos &rarr;</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
