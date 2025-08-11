
<?php $__env->startSection('content'); ?>
    <h2>Mot de passe oublié</h2>
    <form method="POST" action="<?php echo e(route('password.email')); ?>">
        <?php echo csrf_field(); ?>
        <label>Email :</label>
        <input type="email" name="email" required>
        <br>
        <button type="submit">Envoyer le lien de réinitialisation</button>
    </form>
    <?php if(session('status')): ?>
        <p style="color:green;"><?php echo e(session('status')); ?></p>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/auth/forgot.blade.php ENDPATH**/ ?>