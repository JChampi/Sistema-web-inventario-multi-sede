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
                    <p class="text-sm text-midnight-500">Actualizar la información de la sede o local</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-2xl">
                <form action="<?php echo BASE_URL; ?>location/edit/<?php echo $data['sede']->id; ?>" method="POST" class="p-8">
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Nombre de la Sede / Local <span class="text-red-500">*</span></label>
                            <input type="text" name="nombre" required value="<?php echo $data['sede']->nombre; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Dirección Completa</label>
                            <input type="text" name="direccion" value="<?php echo $data['sede']->direccion; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Teléfono de Contacto</label>
                            <input type="text" name="telefono" value="<?php echo $data['sede']->telefono; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>

                        <div class="p-4 bg-midnight-50 rounded-xl border border-midnight-100 flex items-start gap-3">
                            <div class="pt-1">
                                <input type="checkbox" name="es_almacen_central" id="es_almacen_central" value="1" <?php echo ($data['sede']->es_almacen_central) ? 'checked' : ''; ?> class="w-5 h-5 text-brand-700 rounded border-midnight-200 focus:ring-brand-500">
                            </div>
                            <div>
                                <label for="es_almacen_central" class="font-medium text-midnight-900 block cursor-pointer">Esta sede es el Almacén Central</label>
                                <p class="text-xs text-midnight-500 mt-1">Si marcas esta opción, esta sede será responsable de despachar todos los pedidos internos de las demás sucursales.</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Estado de Operación</label>
                            <select name="estado" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="activo" <?php echo ($data['sede']->estado == 'activo') ? 'selected' : ''; ?>>Sede Activa</option>
                                <option value="inactivo" <?php echo ($data['sede']->estado == 'inactivo') ? 'selected' : ''; ?>>Sede Cerrada / Inactiva</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 mt-6 border-t border-midnight-100">
                        <a href="<?php echo BASE_URL; ?>location" class="px-6 py-2.5 border border-midnight-200 text-midnight-700 rounded-xl hover:bg-midnight-50 font-medium transition">Cancelar</a>
                        <button type="submit" class="px-6 py-2.5 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-medium transition flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> Guardar Cambios
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
