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
                    <p class="text-sm text-midnight-500">Gestión de personal, roles, accesos y permisos al sistema</p>
                </div>
                <a href="<?php echo BASE_URL; ?>user/create" class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i> Nuevo Usuario
                </a>
            </div>

            <?php if(isset($_GET['error']) && $_GET['error'] == 'self_delete'): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <i class="fa-solid fa-triangle-exclamation"></i> No puedes eliminar tu propia cuenta mientras estás logueado.
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['error']) && $_GET['error'] == 'has_dependencies'): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <i class="fa-solid fa-triangle-exclamation"></i> No se puede eliminar el usuario porque tiene registros asociados (producciones, movimientos, pedidos).
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6">
                    <i class="fa-solid fa-circle-check"></i> Usuario eliminado correctamente.
                </div>
            <?php endif; ?>

            <!-- Table Section -->
            <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-midnight-50 text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                <th class="p-4 font-semibold">Usuario</th>
                                <th class="p-4 font-semibold">Correo Electrónico</th>
                                <th class="p-4 font-semibold">Rol Asignado</th>
                                <th class="p-4 font-semibold">Sede / Local</th>
                                <th class="p-4 font-semibold text-center">Estado</th>
                                <th class="p-4 font-semibold text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php if(empty($data['users'])): ?>
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-midnight-500">
                                        <p>No hay usuarios registrados.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($data['users'] as $user): ?>
                                <tr class="hover:bg-midnight-50 transition group">
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user->nombre . ' ' . $user->apellidos); ?>&background=random&color=fff" class="w-10 h-10 rounded-full shadow-apple">
                                            <div>
                                                <p class="font-bold text-midnight-900"><?php echo $user->nombre . ' ' . $user->apellidos; ?></p>
                                                <p class="text-xs text-midnight-500"><?php echo $user->telefono ?: 'Sin teléfono'; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4 text-midnight-600"><?php echo $user->email; ?></td>
                                    <td class="p-4">
                                        <?php if($user->rol_nombre == 'Super Admin'): ?>
                                            <span class="text-xs font-bold text-red-600 bg-red-50 py-1 px-2 rounded-md border border-red-100"><i class="fa-solid fa-crown mr-1"></i> <?php echo $user->rol_nombre; ?></span>
                                        <?php else: ?>
                                            <span class="text-xs font-semibold text-blue-700 bg-blue-50 py-1 px-2 rounded-md border border-blue-100"><?php echo $user->rol_nombre; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-midnight-600 font-medium flex items-center gap-2">
                                        <?php if($user->sede_nombre): ?>
                                            <i class="fa-solid fa-shop text-midnight-400"></i> <?php echo $user->sede_nombre; ?>
                                        <?php else: ?>
                                            <i class="fa-solid fa-globe text-midnight-400"></i> Todas las sedes
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-center">
                                        <?php if($user->estado == 'activo'): ?>
                                            <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-semibold">Activo</span>
                                        <?php elseif($user->estado == 'bloqueado'): ?>
                                            <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-semibold">Bloqueado</span>
                                        <?php else: ?>
                                            <span class="bg-midnight-50 text-midnight-600 py-1 px-3 rounded-full text-xs font-semibold">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-right">
                                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <a href="<?php echo BASE_URL; ?>user/edit/<?php echo $user->id; ?>" class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition" title="Editar Perfil y Permisos">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>user/delete/<?php echo $user->id; ?>" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');" class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition" title="Eliminar Usuario">
                                                <i class="fa-solid fa-trash-can"></i>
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
