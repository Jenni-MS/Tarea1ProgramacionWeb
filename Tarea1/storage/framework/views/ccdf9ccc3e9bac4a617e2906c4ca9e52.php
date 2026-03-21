
 
<?php $__env->startSection('title', 'Editoriales'); ?>
 
<?php $__env->startSection('content'); ?>
    <h1>Editoriales</h1>
    <div class="card-grid">
        <?php $__currentLoopData = $publishers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $publisher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <h2><a href="/publishers/<?php echo e($publisher['id']); ?>"><?php echo e($publisher['name']); ?></a></h2>
                <p><strong>País:</strong> <?php echo e($publisher['country']); ?></p>
                <p><strong>Fundada:</strong> <?php echo e($publisher['founded']); ?></p>
                <p><strong>Género:</strong> <?php echo e($publisher['genre']); ?></p>
                <span class="meta"><?php echo e(count($publisher['books'])); ?> libros</span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tarea1\resources\views/publishers/index.blade.php ENDPATH**/ ?>