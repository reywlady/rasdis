<?php $__env->startSection('title', 'Estaciones'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Gestión de Estaciones</h2>
        <a href="<?php echo e(route('stations.create')); ?>" 
           class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Nueva Estación
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($stations->isEmpty()): ?>
        <div class="bg-yellow-100 border border-yellow-400 p-4 rounded-lg">
            <p class="text-yellow-700">No hay estaciones registradas.</p>
            <a href="<?php echo e(route('stations.create')); ?>" 
               class="inline-block mt-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Crear la primera estación
            </a>
        </div>
    <?php else: ?>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="bg-gray-100">
                    <th class="py-3 px-4 border-b text-left">Nombre</th>
                    <th class="py-3 px-4 border-b text-left">Alias</th>
                    <th class="py-3 px-4 border-b text-left">Coordenadas</th>
                    <th class="py-3 px-4 border-b text-left">Código DANE</th>
                    <th class="py-3 px-4 border-b text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $stations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $station): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b"><?php echo e($station->stname); ?></td>
                    <td class="py-3 px-4 border-b"><?php echo e($station->stalias); ?></td>
                    <td class="py-3 px-4 border-b text-sm">
                        X: <?php echo e($station->stxx); ?><br>
                        Y: <?php echo e($station->styy); ?><br>
                        Z: <?php echo e($station->stzz); ?>

                    </td>
                    <td class="py-3 px-4 border-b"><?php echo e($station->stcoddane); ?></td>
                    <td class="py-3 px-4 border-b">
                        <div class="flex space-x-2">
                            <a href="<?php echo e(route('stations.edit', $station)); ?>" 
                               class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm">
                                Editar
                            </a>
                            <form action="<?php echo e(route('stations.destroy', $station)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded text-sm"
                                        onclick="return confirm('¿Está seguro de eliminar la estación <?php echo e($station->stname); ?>?')">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/rasdis/resources/views/stations/index.blade.php ENDPATH**/ ?>