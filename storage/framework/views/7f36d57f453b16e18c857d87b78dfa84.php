<?php $__env->startSection('content'); ?>

    <h1>Modifier un joueur</h1>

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

    <form action="<?php echo e(route('joueurs.update', $joueur->id)); ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <label for="nom">Nom du joueur : </label>
        <input type="text" name="nom" id="nom" value="<?php echo e(old('nom', $joueur->nom)); ?>">

        <label for="age">Age du joueur : </label>
        <input type="number" name="age" id="age" value="<?php echo e(old('age', $joueur->age)); ?>">

        <label for="length">Taille du joueur : </label>
        <input type="number" name="taille" id="taille" value="<?php echo e(old('taille', $joueur->taille)); ?>">

        <label for="weight">Poids du joueur : </label>
        <input type="number" name="poids" id="poids" value="<?php echo e(old('poids', $joueur->poids)); ?>">

        <label for="photo">Photo du joueur : </label>
        <input type="file" name="photo" id="photo">

        <select id="equipe_id" name="equipe_id" required>
            <option value="">Sélectionner une équipe</option>
            <?php $__currentLoopData = $equipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($equipe->id); ?>" <?php echo e($joueur->equipe_id == $equipe->id ? 'selected' : ''); ?>>
                    <?php echo e($equipe->nom); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <button type="submit"> Mettre à jour </button>
    </form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/joueurs/edit.blade.php ENDPATH**/ ?>