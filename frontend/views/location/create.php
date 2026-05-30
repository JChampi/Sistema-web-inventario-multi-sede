<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <a href="<?php echo BASE_URL; ?>location" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Da de alta una nueva sucursal o define tu almacén central</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-3xl">
                <form action="<?php echo BASE_URL; ?>location/create" method="POST" class="p-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Nombre de la Sede/Local <span class="text-red-500">*</span></label>
                            <input type="text" name="nombre" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="Ej: Local Sur Express">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Dirección Física</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-location-dot text-midnight-400"></i>
                                </div>
                                <input type="text" name="direccion" class="pl-10 w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="Av. Principal 123">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Teléfono de Contacto</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-phone text-midnight-400"></i>
                                </div>
                                <input type="text" name="telefono" class="pl-10 w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="(01) 234-5678">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Estado de la Sede</label>
                            <select name="estado" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="activo" selected>Activo (En funcionamiento)</option>
                                <option value="inactivo">Inactivo (Cerrado/En remodelación)</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-brand-50 border border-brand-200 rounded-xl p-6 mb-8 flex gap-4 items-start">
                        <div class="pt-1">
                            <input type="checkbox" name="es_almacen_central" id="es_almacen_central" value="1" class="w-5 h-5 text-brand-600 rounded border-brand-300 focus:ring-brand-500">
                        </div>
                        <div>
                            <label for="es_almacen_central" class="text-base font-bold text-brand-800 block cursor-pointer">Definir como Almacén Central</label>
                            <p class="text-sm text-brand-700 mt-1">Si marcas esta opción, esta sede será la encargada de recibir las compras de proveedores y despachar los pedidos a las demás sucursales. <br><span class="font-bold">Nota:</span> Solo debe haber un almacén central principal lógico operativo para la inyección de compras estándar.</p>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-midnight-100">
                        <a href="<?php echo BASE_URL; ?>location" class="px-6 py-2.5 border border-midnight-200 text-midnight-700 rounded-xl hover:bg-midnight-50 font-medium transition">Cancelar</a>
                        <button type="submit" class="px-6 py-2.5 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-medium transition flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> Guardar Sede
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
