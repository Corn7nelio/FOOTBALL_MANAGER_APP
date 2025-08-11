<?php $__env->startSection('content'); ?>

    <h1>Créer une équipe</h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li> <?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('equipes.store')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <label for="name">Nom de l'équipe: </label>
        <input type="text" name="name" id="name"> <br /><br />

        <label for="logo">Logo de l'équipe: </label>
        <input type="file" name="logo" id="logo"><br /><br />

        <button type="submit"> Créer une équipe </button>
    </form>

    <a href="<?php echo e(route('equipes.index')); ?>">Liste des équipes</a>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/equipes/create.blade.php ENDPATH**/ ?>