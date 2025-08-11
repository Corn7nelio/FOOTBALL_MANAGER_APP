<?php $__env->startSection('content'); ?>

    <h1>Créer un Joueur</h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li> <?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('joueurs.store')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <label for="name">Nom du joueur : </label>
        <input type="text" name="nom" id="name"><br /><br />

        <label for="age">Age du joueur : </label>
        <input type="number" name="age" id="age"><br /><br />

        <label for="length">Taille du joueur : </label>
        <input type="number" name="taille" id="taille"><br /><br />

        <label for="weight">Poids du joueur : </label>
        <input type="number" name="poids" id="poids"><br /><br />

        <label for="photo">Photo du joueur : </label>
        <input type="file" name="photo" id="photo"><br /><br />

        <select id="equipe_id" name="equipe_id" required>
            <option value="">Sélectionné une équipe</option>
            <?php $__currentLoopData = $equipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($equipe->id); ?>"><?php echo e($equipe->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select><br /><br />

        <button type="submit"> Créer un joueur </button>
    </form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/joueurs/create.blade.php ENDPATH**/ ?>