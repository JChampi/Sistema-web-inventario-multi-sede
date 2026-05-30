<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <a href="<?php echo BASE_URL; ?>user" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Crea credenciales y asigna accesos a nuevos empleados</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-4xl">
                <form action="<?php echo BASE_URL; ?>user/create" method="POST" class="p-8">
                    
                    <h3 class="text-lg font-semibold text-brand-700 border-b border-brand-100 pb-2 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-id-card"></i> Datos Personales
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Nombre <span class="text-red-500">*</span></label>
                            <input type="text" name="nombre" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="Ej: Carlos">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Apellidos <span class="text-red-500">*</span></label>
                            <input type="text" name="apellidos" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="Ej: Gómez">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Correo Electrónico (Para Login) <span class="text-red-500">*</span></label>
                            <input type="email" name="email" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="empleado@empresa.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Contraseña de Acceso <span class="text-red-500">*</span></label>
                            <input type="password" name="password" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="••••••••">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Teléfono</label>
                            <input type="text" name="telefono" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="+51 987654321">
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-brand-700 border-b border-brand-100 pb-2 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-key"></i> Roles y Configuración de Sistema
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Rol en el Sistema <span class="text-red-500">*</span></label>
                            <select name="rol_id" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="">Seleccione un rol...</option>
                                <?php foreach($data['roles'] as $rol): ?>
                                    <option value="<?php echo $rol->id; ?>"><?php echo $rol->nombre; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Sede/Local Asignado</label>
                            <select name="sede_id" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="">Ninguna / Todas (Nivel Global)</option>
                                <?php foreach($data['sedes'] as $sede): ?>
                                    <option value="<?php echo $sede->id; ?>"><?php echo $sede->nombre; ?> <?php echo $sede->es_almacen_central ? '(Almacén Central)' : ''; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Estado de la Cuenta</label>
                            <select name="estado" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="activo" selected>Activo (Permitir Login)</option>
                                <option value="inactivo">Inactivo</option>
                                <option value="bloqueado">Bloqueado</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-midnight-100">
                        <a href="<?php echo BASE_URL; ?>user" class="px-6 py-2.5 border border-midnight-200 text-midnight-700 rounded-xl hover:bg-midnight-50 font-medium transition">Cancelar</a>
                        <button type="submit" class="px-6 py-2.5 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-medium transition flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> Guardar Usuario
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
