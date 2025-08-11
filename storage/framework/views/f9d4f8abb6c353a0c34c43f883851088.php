<?php $__env->startSection('content'); ?>

    <h1>Modifier un match</h1>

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

    <form action="<?php echo e(route('matchs.update', $match->id)); ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <label for="date">Date du match : </label>
        <input type="date" name="date" id="date" value="<?php echo e(old('date', $match->date)); ?>"> <br /><br />

        <label for="lieu">Lieu du match : </label>
        <input type="text" name="lieu" id="lieu" value="<?php echo e(old('lieu', $match->lieu)); ?>"> <br /><br />

        <select id="equipe_a_id" name="equipe_a_id" required>
            <option value="">Sélectionner la première équipe :</option>
            <?php $__currentLoopData = $equipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($equipe->id); ?>" <?php echo e($match->equipe_a_id == $equipe->id ? 'selected' : ''); ?>><?php echo e($equipe->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select> <br /><br />

        <select id="equipe_b_id" name="equipe_b_id" required>
            <option value="">Sélectionner la deuxième équipe :</option>
            <?php $__currentLoopData = $equipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($equipe->id); ?>" <?php echo e($match->equipe_b_id == $equipe->id ? 'selected' : ''); ?>><?php echo e($equipe->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select> <br /><br />

        <label for="score_a">Score de la première équipe : </label>
        <input type="number" name="score_a" id="score_a" value="<?php echo e(old('score_a', $match->score_a)); ?>"><br /><br />

        <label for="score_b">Score du deuxième équipe : </label>
        <input type="number" name="score_b" id="score_b" value="<?php echo e(old('score_b', $match->score_b)); ?>"><br /><br />

        <label for="statut">Statut du match : </label>
        <select name="statut" id="statut">
            <option value="prévu" <?php echo e(old('statut', $match->statut ?? '') == 'prévu' ? 'selected' : ''); ?>>Prévu</option>
            <option value="en cours" <?php echo e(old('statut', $match->statut ?? '') == 'en cours' ? 'selected' : ''); ?>>En cours
            </option>
            <option value="terminé" <?php echo e(old('statut', $match->statut ?? '') == 'terminé' ? 'selected' : ''); ?>>Terminé
            </option>
        </select><br /><br />

        <button type="submit"> Mettre à jour </button>
    </form>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/matchs/edit.blade.php ENDPATH**/ ?>