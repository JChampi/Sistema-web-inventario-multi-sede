<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="flex h-screen bg-midnight-50">
    <?php require_once '../frontend/views/layouts/sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-hidden">
        <?php require_once '../frontend/views/layouts/topbar.php'; ?>

        <div class="flex-1 overflow-y-auto p-6 bg-midnight-50">
            
            <div class="mb-6 flex items-center gap-4">
                <div class="w-10 h-10 bg-brand-100 text-brand-700 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-gear"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-midnight-900"><?php echo $data['title']; ?></h2>
                    <p class="text-sm text-midnight-500">Personaliza los datos globales que aparecerán en los reportes del sistema.</p>
                </div>
            </div>

            <?php if(isset($data['success'])): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex gap-2 items-center">
                    <i class="fa-solid fa-circle-check"></i> <?php echo $data['success']; ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-2xl shadow-apple border border-midnight-100 overflow-hidden max-w-4xl">
                <form action="<?php echo BASE_URL; ?>settings" method="POST" class="p-8">
                    
                    <h3 class="text-lg font-semibold text-brand-700 border-b border-brand-100 pb-2 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-building"></i> Información de la Empresa
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Nombre Comercial o Razón Social <span class="text-red-500">*</span></label>
                            <input type="text" name="nombre_empresa" required value="<?php echo $data['settings']->nombre_empresa ?? ''; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500 font-bold text-midnight-900">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">RUC / DNI / RUT</label>
                            <input type="text" name="ruc_dni" value="<?php echo $data['settings']->ruc_dni ?? ''; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Teléfono Global</label>
                            <input type="text" name="telefono" value="<?php echo $data['settings']->telefono ?? ''; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Dirección Legal / Sede Principal</label>
                            <input type="text" name="direccion" value="<?php echo $data['settings']->direccion ?? ''; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold text-brand-700 border-b border-brand-100 pb-2 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-money-bill-transfer"></i> Preferencias Contables
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Símbolo de Moneda</label>
                            <input type="text" name="moneda" value="<?php echo $data['settings']->moneda ?? 'USD'; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="Ej: USD, EUR, MXN">
                            <p class="text-xs text-midnight-400 mt-1">Este símbolo se usará en el Dashboard y compras.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-midnight-700 mb-1">Impuesto a las Ventas (IVA/IGV) %</label>
                            <input type="number" step="0.01" name="impuesto" value="<?php echo $data['settings']->impuesto ?? '18.00'; ?>" class="w-full px-4 py-2 border border-midnight-200 rounded-xl focus:ring-brand-500 focus:border-brand-500" placeholder="18.00">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-midnight-100">
                        <button type="submit" class="px-8 py-3 bg-brand-700 text-white rounded-xl hover:bg-brand-800 shadow-apple font-bold transition flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> Guardar Cambios
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
