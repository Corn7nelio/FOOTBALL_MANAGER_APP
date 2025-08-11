<?php $__env->startSection('content'); ?>
    <h1>Liste des buts</h1>

    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('buts.create')); ?>">
            Créer un but
        </a>
    <?php endif; ?>

    <?php if($message = Session::get('success')): ?>
        <p>
            <?php echo e($message); ?>

        </p>
    <?php endif; ?>

    <?php $__currentLoopData = $buts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $but): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <p>
            <b>Le buteur : </b> <?php echo e($but->joueur_id); ?><br />
            <b>Le match : </b> <?php echo e($but->match_id); ?><br />
            <b>Minute : </b> <?php echo e($but->minute); ?><br />
            <b>Seconde : </b> <?php echo e($but->seconde); ?><br />

            <a href="<?php echo e(route('buts.show', $match->id)); ?>">
                Détails
            </a> |
            <a href="<?php echo e(route('buts.edit', $match->id)); ?>">
                Modifier
            </a> |
        <form action="<?php echo e(route('buts.destroy', $match->id)); ?>" method="post"
            onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer ce but ? Cette action sera irréversible !')">
            <?php echo csrf_field(); ?>

            <?php echo method_field('DELETE'); ?>
            <button type="submit">
                Supprimer
            </button>
        </form>
        </p>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/buts/index.blade.php ENDPATH**/ ?>