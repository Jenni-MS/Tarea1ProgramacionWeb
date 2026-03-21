
 
<?php $__env->startSection('title', 'Autores'); ?>
 
<?php $__env->startSection('content'); ?>
    <h1>Autores</h1>
    <div class="card-grid">
        <?php $__currentLoopData = $authors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <h2><a href="/authors/<?php echo e($author['id']); ?>"><?php echo e($author['name']); ?></a></h2>
                <p><strong>Nacionalidad:</strong> <?php echo e($author['nationality']); ?></p>
                <p><strong>Año de nacimiento:</strong> <?php echo e($author['birth_year']); ?></p>
                <p><strong>Campos:</strong> <?php echo e($author['fields']); ?></p>
                <span class="meta"><?php echo e(count($author['books'])); ?> libros</span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tarea1\resources\views/authors/index.blade.php ENDPATH**/ ?>