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
                    <p class="text-sm text-midnight-500">Agrupa y organiza tus insumos y productos finales</p>
                </div>
                <a href="<?php echo BASE_URL; ?>category/create" class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Nueva Categoría
                </a>
            </div>
            <?php if(isset($_GET['error']) && $_GET['error'] == 'has_products'): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <i class="fa-solid fa-triangle-exclamation"></i> No se puede eliminar la categoría porque tiene productos asociados.
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6">
                    <i class="fa-solid fa-circle-check"></i> Categoría eliminada correctamente.
                </div>
            <?php endif; ?>

            <!-- Table Section -->
            <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-midnight-50 text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                <th class="p-4 font-semibold">Nombre de la Categoría</th>
                                <th class="p-4 font-semibold text-center">Productos Asociados</th>
                                <th class="p-4 font-semibold text-center">Estado</th>
                                <th class="p-4 font-semibold text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php if(empty($data['categories'])): ?>
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-midnight-500">No hay categorías registradas.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($data['categories'] as $cat): ?>
                                <tr class="hover:bg-midnight-50 transition">
                                    <td class="p-4">
                                        <p class="font-bold text-midnight-900"><?php echo $cat->nombre; ?></p>
                                        <p class="text-xs text-midnight-500"><?php echo $cat->descripcion; ?></p>
                                    </td>
                                    <td class="p-4 text-center">
                                        <span class="bg-midnight-50 text-midnight-700 py-1 px-3 rounded-full text-xs font-semibold"><?php echo $cat->total_productos; ?> productos</span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <?php if($cat->estado == 'activo'): ?>
                                            <span class="text-green-600 font-semibold"><i class="fa-solid fa-check"></i> Activo</span>
                                        <?php else: ?>
                                            <span class="text-red-600 font-semibold"><i class="fa-solid fa-xmark"></i> Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="<?php echo BASE_URL; ?>category/edit/<?php echo $cat->id; ?>" class="w-8 h-8 rounded text-blue-600 hover:bg-blue-50 transition flex items-center justify-center" title="Editar">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>category/delete/<?php echo $cat->id; ?>" onclick="return confirm('¿Estás seguro de eliminar esta categoría?');" class="w-8 h-8 rounded text-red-600 hover:bg-red-50 transition flex items-center justify-center" title="Eliminar">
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
