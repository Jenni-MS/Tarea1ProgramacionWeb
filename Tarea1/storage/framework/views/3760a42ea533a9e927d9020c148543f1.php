
 
<?php $__env->startSection('title', $book['title']); ?>
 
<?php $__env->startSection('content'); ?>
    <a href="/books" class="back-link">← Volver a Libros</a>
    <div class="detail">
        <h1><?php echo e($book['title']); ?></h1>
        <p class="subtitle"><?php echo e($book['edition']); ?> Edition · <?php echo e($book['copyright']); ?></p>
        <table>
            <tr><th>Campo</th><th>Valor</th></tr>
            <tr><td>Edición</td><td><?php echo e($book['edition']); ?></td></tr>
            <tr><td>Año de Copyright</td><td><?php echo e($book['copyright']); ?></td></tr>
            <tr><td>Idioma</td><td><?php echo e($book['language']); ?></td></tr>
            <tr><td>Páginas</td><td><?php echo e($book['pages']); ?></td></tr>
            <tr><td>Autor</td><td><a href="/authors/<?php echo e($book['author_id']); ?>" class="link"><?php echo e($book['author']); ?></a></td></tr>
            <tr><td>Editorial</td><td><a href="/publishers/<?php echo e($book['publisher_id']); ?>" class="link"><?php echo e($book['publisher']); ?></a></td></tr>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tarea1\resources\views/books/show.blade.php ENDPATH**/ ?>