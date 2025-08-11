<?php $__env->startSection('content'); ?>

    <h1>Modifier une équipe</h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li> <?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if($message = Session::get('success')): ?>
        <p>
            <?php echo e($message); ?>

        </p>
    <?php endif; ?>

    <form action="<?php echo e(route('equipes.update', $equipe->id)); ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <label for="name">Nom de l'équipe: </label>
        <input type="text" name="name" id="name" value="<?php echo e(old('name', $equipe->name)); ?>">

        <label for="logo">Logo de l'équipe: </label>
        <input type="file" name="logo" id="logo">

        <button type="submit"> Mettre à jour </button>
    </form>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/equipes/edit.blade.php ENDPATH**/ ?>