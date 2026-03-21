
 
<?php $__env->startSection('title', 'Libros'); ?>
 
<?php $__env->startSection('content'); ?>
    <h1>Libros</h1>
    <div class="card-grid">
        <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <h2><a href="/books/<?php echo e($book['id']); ?>"><?php echo e($book['title']); ?></a></h2>
                <p><strong>Edición:</strong> <?php echo e($book['edition']); ?></p>
                <p><strong>Año:</strong> <?php echo e($book['copyright']); ?></p>
                <p><strong>Páginas:</strong> <?php echo e($book['pages']); ?></p>
                <p><strong>Autor:</strong> <a href="/authors/<?php echo e($book['author_id']); ?>" style="color:#1a1a2e; font-weight:600; border-bottom:2px solid #e8c547; text-decoration:none;"><?php echo e($book['author']); ?></a></p>
                <p><strong>Editorial:</strong> <a href="/publishers/<?php echo e($book['publisher_id']); ?>" style="color:#1a1a2e; font-weight:600; border-bottom:2px solid #e8c547; text-decoration:none;"><?php echo e($book['publisher']); ?></a></p>
                <span class="meta"><?php echo e($book['language']); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tarea1\resources\views/books/index.blade.php ENDPATH**/ ?>