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
                    <p class="text-sm text-midnight-500">Actualiza los datos, accesos o contraseña del empleado</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-4xl">
                <form action="<?php echo BASE_URL; ?>user/edit/<?php echo $data['user']->id; ?>" method="POST" class="p-8">
                    
                    <h3 class="text-lg font-semibold text-midnight-900 mb-4 border-b pb-2"><i class="fa-solid fa-address-card text-brand-700"></i> Datos Personales</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Nombre(s) <span class="text-red-500">*</span></label>
                            <input type="text" name="nombre" required value="<?php echo $data['user']->nombre; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Apellidos <span class="text-red-500">*</span></label>
                            <input type="text" name="apellidos" required value="<?php echo $data['user']->apellidos; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Teléfono</label>
                            <input type="text" name="telefono" value="<?php echo $data['user']->telefono; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-midnight-900 mb-4 border-b pb-2"><i class="fa-solid fa-shield-halved text-brand-700"></i> Accesos y Permisos</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 bg-midnight-50 p-6 rounded-xl border border-midnight-100">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Correo Electrónico (Login) <span class="text-red-500">*</span></label>
                            <input type="email" name="email" required value="<?php echo $data['user']->email; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Nueva Contraseña <span class="text-xs text-midnight-500 font-normal">(Dejar en blanco para mantener actual)</span></label>
                            <input type="password" name="password" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="••••••••">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Rol de Usuario <span class="text-red-500">*</span></label>
                            <select name="rol_id" required class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <?php foreach($data['roles'] as $rol): ?>
                                    <option value="<?php echo $rol->id; ?>" <?php echo ($rol->id == $data['user']->rol_id) ? 'selected' : ''; ?>>
                                        <?php echo $rol->nombre; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Asignar a Sede (Opcional)</label>
                            <select name="sede_id" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="">-- Acceso Global / Todas las sedes --</option>
                                <?php foreach($data['sedes'] as $sede): ?>
                                    <option value="<?php echo $sede->id; ?>" <?php echo ($sede->id == $data['user']->sede_id) ? 'selected' : ''; ?>>
                                        <?php echo $sede->nombre; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Estado de la Cuenta</label>
                            <select name="estado" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="activo" <?php echo ($data['user']->estado == 'activo') ? 'selected' : ''; ?>>Activo (Puede acceder al sistema)</option>
                                <option value="inactivo" <?php echo ($data['user']->estado == 'inactivo') ? 'selected' : ''; ?>>Inactivo (Acceso suspendido)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-midnight-100">
                        <a href="<?php echo BASE_URL; ?>user" class="px-6 py-2.5 border border-midnight-200 text-midnight-700 rounded-xl hover:bg-midnight-50 font-medium transition">Cancelar</a>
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
