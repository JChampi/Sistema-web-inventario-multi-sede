<?php 
$rol = $_SESSION['user_role_id'] ?? null; 
// 1: Admin, 2: Almacen, 3: Local
?>
<!-- Sidebar -->
<aside id="sidebar" class="w-64 glass-sidebar shadow-2xl hidden md:flex flex-col z-20 relative transition-all duration-300 border-r border-midnight-800">
    <div class="p-6 bg-midnight-950 text-white flex items-center justify-center space-x-3 border-b border-midnight-800">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-brand-400 flex items-center justify-center shadow-apple">
            <i class="fa-solid fa-boxes-stacked text-xl"></i>
        </div>
        <span class="text-2xl font-black tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-white to-midnight-200">INV PRO</span>
    </div>
    
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto custom-scrollbar">
        <a href="<?php echo BASE_URL; ?>dashboard" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-chart-pie w-5 group-hover:scale-110 transition-transform"></i>
            <span>Dashboard</span>
        </a>
        
        <p class="text-[10px] font-bold text-midnight-500 uppercase tracking-widest pt-5 pb-2 px-3">Inventario</p>
        
        <a href="<?php echo BASE_URL; ?>product" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'product') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-box-open w-5 group-hover:scale-110 transition-transform"></i>
            <span>Productos</span>
        </a>
        
        <?php if($rol == 1 || $rol == 2): ?>
        <a href="<?php echo BASE_URL; ?>category" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'category') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-layer-group w-5 group-hover:scale-110 transition-transform"></i>
            <span>Categorías</span>
        </a>
        <a href="<?php echo BASE_URL; ?>recipe" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'recipe') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-blender w-5 group-hover:scale-110 transition-transform"></i>
            <span>Recetas / Fórmulas</span>
        </a>
        <a href="<?php echo BASE_URL; ?>production" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'production') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-industry w-5 group-hover:scale-110 transition-transform"></i>
            <span>Producción</span>
        </a>
        <a href="<?php echo BASE_URL; ?>adjustment" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'adjustment') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-scale-unbalanced w-5 group-hover:scale-110 transition-transform"></i>
            <span>Ajustes / Mermas</span>
        </a>
        <?php endif; ?>

        <p class="text-[10px] font-bold text-midnight-500 uppercase tracking-widest pt-5 pb-2 px-3">Operaciones</p>
        
        <a href="<?php echo BASE_URL; ?>order" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'order') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-cart-flatbed w-5 group-hover:scale-110 transition-transform"></i>
            <span>Pedidos Internos</span>
        </a>
        
        <?php if($rol == 1 || $rol == 2): ?>
        <a href="<?php echo BASE_URL; ?>purchase" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'purchase') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-truck-fast w-5 group-hover:scale-110 transition-transform"></i>
            <span>Compras</span>
        </a>
        <a href="<?php echo BASE_URL; ?>stock" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'stock') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-clipboard-check w-5 group-hover:scale-110 transition-transform"></i>
            <span>Kardex / Movimientos</span>
        </a>
        <?php endif; ?>

        <?php if($rol == 1): ?>
        <p class="text-[10px] font-bold text-midnight-500 uppercase tracking-widest pt-5 pb-2 px-3">Administración</p>
        
        <a href="<?php echo BASE_URL; ?>location" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'location') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-building w-5 group-hover:scale-110 transition-transform"></i>
            <span>Sedes y Áreas</span>
        </a>
        <a href="<?php echo BASE_URL; ?>user" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'user') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-users-gear w-5 group-hover:scale-110 transition-transform"></i>
            <span>Usuarios y Roles</span>
        </a>
        <a href="<?php echo BASE_URL; ?>settings" class="flex items-center space-x-3 <?php echo (strpos($_SERVER['REQUEST_URI'], 'settings') !== false) ? 'text-white bg-brand-600 shadow-apple' : 'text-midnight-300 hover:text-white hover:bg-midnight-800'; ?> p-3 rounded-xl font-medium transition-all group">
            <i class="fa-solid fa-gear w-5 group-hover:scale-110 transition-transform"></i>
            <span>Configuración</span>
        </a>
        <?php endif; ?>
    </nav>
    
    <div class="p-4 border-t border-midnight-800 bg-midnight-950">
        <a href="<?php echo BASE_URL; ?>auth/logout" class="flex items-center space-x-3 text-red-400 hover:text-white hover:bg-red-500/20 p-3 rounded-xl font-medium transition-all group w-full">
            <i class="fa-solid fa-right-from-bracket w-5 group-hover:-translate-x-1 transition-transform"></i>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</aside>
