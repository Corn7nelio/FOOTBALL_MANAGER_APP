<?php $__env->startSection('content'); ?>

    <h1>Créer un but</h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li> <?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('buts.store')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <select id="joueur_id" name="joueur_id" required>
            <option value="">Sélectionner le buteur : </option>
            <?php $__currentLoopData = $joueurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $joueur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($joueur->id); ?>"><?php echo e($joueur->nom); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select> <br /><br />

        <select id="match_id" name="match_id" required>
            <option value="">Sélectionner le match : </option>
            <?php $__currentLoopData = $matchs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($match->id); ?>"><?php echo e($match->id); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select> <br /><br />

        <label for="minute">Minute : </label>
        <input type="number" name="minute" id="minute"><br /><br />

        <label for="seconde">Seconde : </label>
        <input type="number" name="seconde" id="seconde"><br /><br />

        <button type="submit"> Créer un but </button>
    </form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/buts/create.blade.php ENDPATH**/ ?>