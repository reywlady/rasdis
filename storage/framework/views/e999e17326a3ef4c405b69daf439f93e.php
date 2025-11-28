<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'GUNCOL'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-xl font-bold">Sistema GUNCOL</h1>
                    <span class="bg-blue-500 px-2 py-1 rounded text-sm">
                        <?php echo e(Auth::user()->isJefeNodo() ? 'Jefe de Nodo' : 'Estación'); ?>

                    </span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Bienvenido, <?php echo e(Auth::user()->usname); ?></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-700 px-3 py-1 rounded text-sm">
                            Finalizar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6">
        <?php if(Auth::user()->isJefeNodo() || Auth::user()->isEstacion()): ?>
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <nav class="flex space-x-4">
                <?php if(Auth::user()->isJefeNodo() || Auth::user()->isEstacion()): ?>
                    <a href="<?php echo e(route('stations.index')); ?>" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 <?php echo e(request()->routeIs('stations.*') ? 'bg-blue-700' : ''); ?>">
                        Registrar Estación
                    </a>
                <?php endif; ?>
                
                <?php if(Auth::user()->isJefeNodo() || Auth::user()->isEstacion()): ?>
                    <a href="<?php echo e(route('alerts.index')); ?>" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 <?php echo e(request()->routeIs('alerts.*') ? 'bg-blue-700' : ''); ?>">
                        Estado Alerta
                    </a>
                <?php endif; ?>
                
                <?php if(Auth::user()->isJefeNodo()): ?>
                    <a href="<?php echo e(route('locations.index')); ?>" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 <?php echo e(request()->routeIs('locations.*') ? 'bg-blue-700' : ''); ?>">
                        Localización
                    </a>
                    
                    <a href="<?php echo e(route('reports.index')); ?>" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 <?php echo e(request()->routeIs('reports.*') ? 'bg-blue-700' : ''); ?>">
                        Reporte
                    </a>
                <?php endif; ?>
            </nav>
        </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH /var/www/html/rasdis/resources/views/layouts/app.blade.php ENDPATH**/ ?>