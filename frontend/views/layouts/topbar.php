<!-- Top Navbar -->
<header class="glass-effect shadow-apple z-10 h-16 flex items-center justify-between px-6 border-b border-midnight-200 sticky top-0">
    <div class="flex items-center">
        <button id="mobileMenuBtn" class="md:hidden text-midnight-500 focus:outline-none hover:text-brand-600 transition-colors">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
        <h2 class="text-xl font-bold text-midnight-900 ml-4 hidden sm:block"><?php echo isset($data['title']) ? $data['title'] : ''; ?></h2>
    </div>
    
    <div class="flex items-center space-x-4">
        <div class="relative">
            <button id="notificationBtn" class="text-midnight-500 hover:text-brand-600 transition-colors relative focus:outline-none mt-1 p-2 rounded-full hover:bg-midnight-100">
                <i class="fa-regular fa-bell text-xl"></i>
                <?php if(isset($data['global_alerts']) && count($data['global_alerts']) > 0): ?>
                    <span class="absolute top-0 right-0 bg-red-500 text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center font-bold shadow-apple border-2 border-white">
                        <?php echo count($data['global_alerts']); ?>
                    </span>
                <?php endif; ?>
            </button>
            
            <div id="notificationDropdown" class="hidden absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-apple-hover border border-midnight-100 overflow-hidden z-50">
                <div class="p-3 border-b border-midnight-100 bg-midnight-50 flex justify-between items-center">
                    <span class="font-bold text-midnight-900 text-sm"><i class="fa-solid fa-bell text-brand-600 mr-1"></i> Alertas del Sistema</span>
                    <span class="text-[11px] text-midnight-500 hover:text-brand-600 cursor-pointer font-medium transition-colors">Actualizado ahora</span>
                </div>
                <div class="max-h-64 overflow-y-auto">
                    <?php if(isset($data['global_alerts']) && !empty($data['global_alerts'])): ?>
                        <?php foreach($data['global_alerts'] as $alerta): ?>
                        <a href="<?php echo BASE_URL; ?>notification" class="p-3 border-b border-midnight-50 hover:bg-brand-50 cursor-pointer flex gap-3 transition-colors block">
                            <div class="w-8 h-8 rounded-full bg-red-50 text-red-500 flex items-center justify-center flex-shrink-0 border border-red-100">
                                <i class="fa-solid fa-arrow-trend-down"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-midnight-900 leading-tight">Stock Crítico: <?php echo $alerta->producto_nombre; ?></p>
                                <p class="text-xs text-midnight-500 mt-0.5">Sede: <?php echo $alerta->sede_nombre; ?>. Quedan <?php echo $alerta->stock_actual . ' ' . $alerta->abreviatura; ?>.</p>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-6 text-center text-midnight-400">
                            <i class="fa-regular fa-bell-slash text-3xl mb-3 text-midnight-200"></i>
                            <p class="text-sm font-medium">Todo en orden, no hay alertas.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <a href="<?php echo BASE_URL; ?>notification" class="p-2.5 border-t border-midnight-100 text-center bg-midnight-50 hover:bg-midnight-100 cursor-pointer transition-colors block">
                    <span class="text-xs font-bold text-brand-600">Ir al Centro de Notificaciones</span>
                </a>
            </div>
        </div>
        
        <div class="flex items-center space-x-3 border-l pl-4 border-midnight-200 cursor-pointer hover:opacity-80 transition-opacity">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name']); ?>&background=7c3aed&color=fff&rounded=true&bold=true" alt="User" class="h-9 w-9 rounded-full shadow-apple border-2 border-white">
            <div class="hidden md:block">
                <p class="text-sm font-bold text-midnight-900 leading-tight"><?php echo $_SESSION['user_name']; ?></p>
                <p class="text-xs text-midnight-500 font-medium">Administrador</p>
            </div>
            <i class="fa-solid fa-chevron-down text-xs text-midnight-400 ml-2"></i>
        </div>
    </div>
</header>
