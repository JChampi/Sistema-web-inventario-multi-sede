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
                    <p class="text-sm text-midnight-500">Configura la estructura física de la empresa y sus áreas internas</p>
                </div>
                <a href="<?php echo BASE_URL; ?>location/create" class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Añadir Sede
                </a>
            </div>
            <?php if(isset($_GET['error']) && $_GET['error'] == 'has_dependencies'): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <i class="fa-solid fa-triangle-exclamation"></i> No se puede eliminar la sede porque tiene usuarios o stock asociado.
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6">
                    <i class="fa-solid fa-circle-check"></i> Sede eliminada correctamente.
                </div>
            <?php endif; ?>

            <!-- Grid de Sedes -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                <?php if(empty($data['sedes'])): ?>
                    <div class="col-span-full p-8 text-center text-midnight-500 bg-white rounded-xl shadow-apple border border-midnight-100">
                        <i class="fa-solid fa-shop text-4xl text-gray-300 mb-3 block"></i>
                        No hay sedes configuradas.
                    </div>
                <?php else: ?>
                    <?php foreach($data['sedes'] as $sede): ?>
                    <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden flex flex-col group transition hover:shadow-apple">
                        <!-- Card Header -->
                        <div class="p-5 border-b border-midnight-100 flex justify-between items-start <?php echo $sede->es_almacen_central ? 'bg-brand-50 border-brand-100' : ''; ?>">
                            <div class="flex gap-3 items-center">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl <?php echo $sede->es_almacen_central ? 'bg-brand-700 text-white shadow-apple' : 'bg-midnight-50 text-midnight-600'; ?>">
                                    <i class="fa-solid <?php echo $sede->es_almacen_central ? 'fa-building-shield' : 'fa-shop'; ?>"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-midnight-900 text-lg leading-tight"><?php echo $sede->nombre; ?></h3>
                                    <?php if($sede->es_almacen_central): ?>
                                        <span class="text-xs font-bold text-brand-700 uppercase tracking-wider">Almacén Central</span>
                                    <?php else: ?>
                                        <span class="text-xs text-midnight-500">Sucursal / Local</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <!-- Acciones rápidas (ocultas hasta hover) -->
                            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="<?php echo BASE_URL; ?>location/edit/<?php echo $sede->id; ?>" class="w-8 h-8 rounded text-blue-600 hover:bg-blue-50 flex items-center justify-center" title="Editar"><i class="fa-solid fa-pen"></i></a>
                                <a href="<?php echo BASE_URL; ?>location/delete/<?php echo $sede->id; ?>" onclick="return confirm('¿Eliminar sede?');" class="w-8 h-8 rounded text-red-600 hover:bg-red-50 flex items-center justify-center" title="Eliminar"><i class="fa-solid fa-trash-can"></i></a>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-5 flex-1 text-sm text-midnight-600 space-y-2">
                            <p class="flex items-start gap-2">
                                <i class="fa-solid fa-location-dot mt-1 text-midnight-400 w-4"></i>
                                <span><?php echo $sede->direccion ?: 'Sin dirección registrada'; ?></span>
                            </p>
                            <p class="flex items-center gap-2">
                                <i class="fa-solid fa-phone text-midnight-400 w-4"></i>
                                <span><?php echo $sede->telefono ?: 'Sin teléfono'; ?></span>
                            </p>
                            <p class="flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-midnight-400 w-4"></i>
                                Estado: 
                                <?php if($sede->estado == 'activo'): ?>
                                    <span class="text-green-600 font-semibold">Activo</span>
                                <?php else: ?>
                                    <span class="text-red-600 font-semibold">Inactivo</span>
                                <?php endif; ?>
                            </p>
                        </div>

                        <!-- Áreas de la sede -->
                        <div class="p-5 bg-midnight-50 border-t border-midnight-100">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-semibold text-midnight-500 uppercase tracking-wider">Áreas Internas (<?php echo $sede->total_areas; ?>)</span>
                                <button class="text-xs font-semibold text-brand-700 hover:text-brand-800"><i class="fa-solid fa-plus"></i> Nueva Área</button>
                            </div>
                            
                            <?php if(empty($sede->areas)): ?>
                                <p class="text-xs text-midnight-400 italic">No hay áreas configuradas. (Ej. Cocina, Barra)</p>
                            <?php else: ?>
                                <div class="flex flex-wrap gap-2">
                                    <?php foreach($sede->areas as $area): ?>
                                        <span class="px-3 py-1 bg-white border border-midnight-200 rounded-full text-xs font-medium text-midnight-700 shadow-apple flex items-center gap-1 group/area hover:border-brand-300 transition cursor-default">
                                            <?php echo $area->nombre; ?>
                                            <i class="fa-solid fa-xmark text-gray-300 hover:text-red-500 cursor-pointer opacity-0 group-hover/area:opacity-100 transition"></i>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
