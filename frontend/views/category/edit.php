<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <a href="<?php echo BASE_URL; ?>category" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-midnight-500 hover:bg-midnight-50 transition shadow-apple">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Actualizar la información de la categoría</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-2xl">
                <form action="<?php echo BASE_URL; ?>category/edit/<?php echo $data['category']->id; ?>" method="POST" class="p-8">
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Nombre de la Categoría <span class="text-red-500">*</span></label>
                            <input type="text" name="nombre" required value="<?php echo $data['category']->nombre; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Descripción Breve</label>
                            <textarea name="descripcion" rows="3" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500"><?php echo $data['category']->descripcion; ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Estado</label>
                            <select name="estado" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 bg-white">
                                <option value="activo" <?php echo ($data['category']->estado == 'activo') ? 'selected' : ''; ?>>Activo</option>
                                <option value="inactivo" <?php echo ($data['category']->estado == 'inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 mt-6 border-t border-midnight-100">
                        <a href="<?php echo BASE_URL; ?>category" class="px-6 py-2.5 border border-midnight-200 text-midnight-700 rounded-xl hover:bg-midnight-50 font-medium transition">Cancelar</a>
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
