<?php $__env->startSection('content'); ?>
    <h1>Détails de l'équipe</h1>
    <p><b>Nom :</b> <?php echo e($equipe->name); ?></p>
    <?php if($equipe->logo): ?>
        <img src="<?php echo e(asset('storage/' . $equipe->logo)); ?>" alt="Logo de l'équipe" style="width: 80px; height: 80px;">
    <?php else: ?>
        <img src="<?php echo e(asset('images/default-avatar.png')); ?>" alt="Photo de profil par défaut" style="width: 80px; height: 80px; border-radius: 50%;">
    <?php endif; ?>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/equipes/show.blade.php ENDPATH**/ ?>