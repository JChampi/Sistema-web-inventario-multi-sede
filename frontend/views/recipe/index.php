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
                    <p class="text-sm text-midnight-500">Configura la mezcla de insumos para crear productos finales o semielaborados</p>
                </div>
                <a href="<?php echo BASE_URL; ?>recipe/create" class="bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-xl shadow-apple font-medium transition flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Nueva Receta
                </a>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-xl shadow-apple border border-midnight-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-midnight-50 text-midnight-500 text-xs uppercase tracking-wider border-b border-midnight-100">
                                <th class="p-4 font-semibold">Cód. Final</th>
                                <th class="p-4 font-semibold">Producto Compuesto</th>
                                <th class="p-4 font-semibold">Rendimiento (Por Lote)</th>
                                <th class="p-4 font-semibold text-center">Cant. Ingredientes</th>
                                <th class="p-4 font-semibold text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            <?php if(empty($data['recipes'])): ?>
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-midnight-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-blender text-4xl text-gray-300 mb-3"></i>
                                            <p>Aún no has configurado ninguna receta o producto compuesto.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($data['recipes'] as $recipe): ?>
                                <tr class="hover:bg-midnight-50 transition group">
                                    <td class="p-4 font-bold text-midnight-900"><?php echo $recipe->codigo; ?></td>
                                    <td class="p-4 text-midnight-700 font-medium flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center text-xs">
                                            <i class="fa-solid fa-bowl-food"></i>
                                        </div>
                                        <?php echo $recipe->producto_nombre; ?>
                                    </td>
                                    <td class="p-4 text-midnight-600 font-semibold text-brand-700">
                                        <?php echo $recipe->rendimiento . ' ' . $recipe->unidad; ?>
                                    </td>
                                    <td class="p-4 text-center">
                                        <span class="bg-midnight-50 text-midnight-700 py-1 px-3 rounded-full text-xs font-semibold">
                                            <?php echo $recipe->total_ingredientes; ?> insumos
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <button class="w-8 h-8 rounded border border-midnight-200 text-midnight-600 hover:bg-midnight-50 flex items-center justify-center transition" title="Ver Detalles">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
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
