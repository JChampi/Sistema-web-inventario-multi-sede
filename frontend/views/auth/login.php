<?php require_once '../frontend/views/layouts/header.php'; ?>

<div class="min-h-screen flex items-center justify-center bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1553413077-190dd305871c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1935&q=80');">
    <div class="absolute inset-0 bg-black opacity-60"></div>
    
    <div class="relative w-full max-w-md z-10 px-4">
        <div class="glass-effect rounded-2xl shadow-2xl overflow-hidden transform transition-all hover:scale-105 duration-300">
            <!-- Header Card -->
            <div class="bg-brand-700 p-6 text-center">
                <h1 class="text-3xl font-bold text-white tracking-wider flex items-center justify-center gap-3">
                    <i class="fa-solid fa-boxes-stacked"></i> <?php echo APP_NAME; ?>
                </h1>
                <p class="text-brand-100 mt-2 text-sm">Sistema de Gestión Multi-Sede</p>
            </div>

            <!-- Body Card -->
            <div class="p-8">
                <h2 class="text-2xl font-semibold text-midnight-900 mb-6 text-center">Iniciar Sesión</h2>
                
                <form action="<?php echo BASE_URL; ?>auth/login" method="POST" class="space-y-5">
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-midnight-700 mb-1">Correo Electrónico</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-envelope text-midnight-400"></i>
                            </div>
                            <input type="email" name="email" id="email" 
                                class="pl-10 w-full px-4 py-2 border <?php echo (!empty($data['email_err'])) ? 'border-red-500' : 'border-midnight-200'; ?> rounded-xl focus:ring-brand-500 focus:border-brand-500 transition-colors" 
                                placeholder="admin@empresa.com" value="<?php echo $data['email']; ?>" required>
                        </div>
                        <span class="text-red-500 text-xs mt-1 block"><?php echo $data['email_err']; ?></span>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-midnight-700 mb-1">Contraseña</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-midnight-400"></i>
                            </div>
                            <input type="password" name="password" id="password" 
                                class="pl-10 w-full px-4 py-2 border <?php echo (!empty($data['password_err'])) ? 'border-red-500' : 'border-midnight-200'; ?> rounded-xl focus:ring-brand-500 focus:border-brand-500 transition-colors" 
                                placeholder="••••••••" required>
                        </div>
                        <span class="text-red-500 text-xs mt-1 block"><?php echo $data['password_err']; ?></span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" name="remember_me" type="checkbox" class="h-4 w-4 text-brand-600 focus:ring-brand-500 border-midnight-200 rounded">
                            <label for="remember_me" class="ml-2 block text-sm text-midnight-700">
                                Recordarme
                            </label>
                        </div>
                        <div class="text-sm">
                            <a href="#" class="font-medium text-brand-700 hover:text-brand-500 transition-colors">¿Olvidaste tu contraseña?</a>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-apple text-sm font-medium text-white bg-brand-700 hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors duration-200">
                            Ingresar al Sistema <i class="fa-solid fa-arrow-right-to-bracket ml-2 mt-1"></i>
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="bg-midnight-50 border-t border-midnight-100 p-4 text-center">
                <p class="text-xs text-midnight-500">&copy; <?php echo date('Y'); ?> Empresa S.A.C. Todos los derechos reservados.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../frontend/views/layouts/footer.php'; ?>
