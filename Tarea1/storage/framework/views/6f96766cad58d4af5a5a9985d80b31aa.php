
 
<?php $__env->startSection('title', $publisher['name']); ?>
 
<?php $__env->startSection('content'); ?>
    <a href="/publishers" class="back-link">← Volver a Editoriales</a>
    <div class="detail">
        <h1><?php echo e($publisher['name']); ?></h1>
        <p class="subtitle"><?php echo e($publisher['country']); ?> · Fundada en <?php echo e($publisher['founded']); ?></p>
        <table>
            <tr><th>Campo</th><th>Valor</th></tr>
            <tr><td>País</td><td><?php echo e($publisher['country']); ?></td></tr>
            <tr><td>Año de Fundación</td><td><?php echo e($publisher['founded']); ?></td></tr>
            <tr><td>Género</td><td><?php echo e($publisher['genre']); ?></td></tr>
        </table>
 
        <h3 class="section-title">Libros</h3>
        <ul class="book-list">
            <?php $__currentLoopData = $publisher['books']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="/books/<?php echo e($book['id']); ?>"><?php echo e($book['title']); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tarea1\resources\views/publishers/show.blade.php ENDPATH**/ ?>