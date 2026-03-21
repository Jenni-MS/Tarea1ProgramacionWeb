
 
<?php $__env->startSection('title', $author['name']); ?>
 
<?php $__env->startSection('content'); ?>
    <a href="/authors" class="back-link">← Volver a Autores</a>
    <div class="detail">
        <h1><?php echo e($author['name']); ?></h1>
        <p class="subtitle"><?php echo e($author['nationality']); ?> · Nacido en <?php echo e($author['birth_year']); ?></p>
        <table>
            <tr><th>Campo</th><th>Valor</th></tr>
            <tr><td>Nacionalidad</td><td><?php echo e($author['nationality']); ?></td></tr>
            <tr><td>Año de Nacimiento</td><td><?php echo e($author['birth_year']); ?></td></tr>
            <tr><td>Áreas</td><td><?php echo e($author['fields']); ?></td></tr>
        </table>
 
        <h3 class="section-title">Libros</h3>
        <ul class="book-list">
            <?php $__currentLoopData = $author['books']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="/books/<?php echo e($book['id']); ?>"><?php echo e($book['title']); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tarea1\resources\views/authors/show.blade.php ENDPATH**/ ?>