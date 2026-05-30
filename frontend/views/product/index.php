<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900">Catálogo de Productos</h2>
                    <p class="text-sm text-midnight-500">Gestiona todos los insumos y productos del sistema</p>
                </div>
                <a href="<?php echo BASE_URL; ?>product/create" class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Nuevo Producto
                </a>
            </div>

            <!-- Filter & Search -->
            <div class="bg-white p-4 rounded-xl shadow-apple border border-midnight-100 mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">
                <div class="relative w-full md:w-96">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-search text-midnight-400"></i>
                    </div>
                    <input type="text" class="pl-10 w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 text-sm transition-colors" placeholder="Buscar por código o nombre...">
                </div>
                <div class="flex gap-2 w-full md:w-auto">
                    <select class="px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 text-sm text-midnight-600 bg-white">
                        <option>Todas las categorías</option>
                    </select>
                    <button class="px-4 py-2 border border-midnight-200 rounded-xl text-midnight-600 hover:bg-midnight-50 transition text-sm flex items-center gap-2">
                        <i class="fa-solid fa-filter"></i> Filtros
                    </button>
                </div>
            </div>

            <?php if(isset($_GET['error']) && $_GET['error'] == 'has_dependencies'): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <i class="fa-solid fa-triangle-exclamation"></i> No se puede eliminar el producto porque tiene movimientos en el Kardex o pertenece a una receta.
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6">
                    <i class="fa-solid fa-circle-check"></i> Producto eliminado correctamente.
                </div>
            <?php endif; ?>

            <!-- Table Section -->
            <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-midnight-50 text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                <th class="p-4 font-semibold">Código</th>
                                <th class="p-4 font-semibold">Producto</th>
                                <th class="p-4 font-semibold">Categoría</th>
                                <th class="p-4 font-semibold">Stock</th>
                                <th class="p-4 font-semibold">Precio Compra</th>
                                <th class="p-4 font-semibold text-center">Estado</th>
                                <th class="p-4 font-semibold text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php if(empty($data['products'])): ?>
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-midnight-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-box-open text-4xl text-gray-300 mb-3"></i>
                                            <p>No hay productos registrados en el sistema.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($data['products'] as $product): ?>
                                <tr class="hover:bg-midnight-50 transition group">
                                    <td class="p-4 text-midnight-500 font-medium"><?php echo $product->codigo; ?></td>
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded bg-midnight-50 flex items-center justify-center text-midnight-400">
                                                <i class="fa-solid fa-image"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-midnight-900"><?php echo $product->nombre; ?></p>
                                                <p class="text-xs text-midnight-500"><?php echo $product->unidad; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4 text-midnight-600">
                                        <span class="bg-midnight-50 text-midnight-600 py-1 px-2 rounded text-xs"><?php echo $product->categoria_nombre; ?></span>
                                    </td>
                                    <td class="p-4">
                                        <span class="font-semibold text-midnight-900">0.00</span> <span class="text-xs text-midnight-500"><?php echo $product->unidad; ?></span>
                                    </td>
                                    <td class="p-4 text-midnight-600">$<?php echo number_format($product->precio_compra, 2); ?></td>
                                    <td class="p-4 text-center">
                                        <?php if($product->estado == 'activo'): ?>
                                            <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-semibold">Activo</span>
                                        <?php else: ?>
                                            <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-semibold">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-right">
                                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <a href="<?php echo BASE_URL; ?>product/edit/<?php echo $product->id; ?>" class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition" title="Editar">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>product/delete/<?php echo $product->id; ?>" onclick="return confirm('¿Eliminar producto?');" class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition" title="Eliminar">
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
                
                <!-- Pagination -->
                <div class="p-4 border-t border-midnight-100 flex items-center justify-between text-sm text-midnight-500">
                    <p>Mostrando <span class="font-medium text-midnight-900">0</span> a <span class="font-medium text-midnight-900">0</span> de <span class="font-medium text-midnight-900">0</span> resultados</p>
                    <div class="flex gap-1">
                        <button class="w-8 h-8 rounded border border-midnight-200 flex items-center justify-center hover:bg-midnight-50 disabled:opacity-50"><i class="fa-solid fa-chevron-left"></i></button>
                        <button class="w-8 h-8 rounded bg-brand-700 text-white flex items-center justify-center font-medium">1</button>
                        <button class="w-8 h-8 rounded border border-midnight-200 flex items-center justify-center hover:bg-midnight-50 disabled:opacity-50"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
