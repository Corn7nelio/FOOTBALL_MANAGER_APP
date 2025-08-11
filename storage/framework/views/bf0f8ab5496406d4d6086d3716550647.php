<?php $__env->startSection('content'); ?>
    <style>
        body {
            background: url("<?php echo e(asset('images/t3.jpg')); ?>") no-repeat;
            background-size: cover;
        }

        h1 {
            color: #fff; 
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
    </style>

    <header class="header">
        <div class="logo"><strong>FOOTMASTER</strong></div>
        <nav class="nav-links">
            <a href="<?php echo e(route('matchs.index')); ?>">Liste des matchs</a>
            <a href="<?php echo e(route('login')); ?>" class="btn-login">Se connecter</a>
        </nav>
    </header>

    <main class="main-content">
        <div class="bienvenu">
            <h1>Bienvenu chez vous !! <br> FOOTMASTER, le score à la une.</h1> <br />
        </div>
        

        <section class="team-grid">
            <?php $__currentLoopData = range(1, 8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="team-card">
                    <img src="<?php echo e($index % 2 == 0 ? asset('images/real.png') : asset('images/barca.png')); ?>"
                        alt="Logo équipe">
                    <h3><?php echo e($index % 2 == 0 ? 'Real Madrid' : 'FC Barcelone'); ?></h3>
                    <p>Année de création : 2015</p>
                    <p>Nombre de joueurs : 22 joueurs</p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/welcome.blade.php ENDPATH**/ ?>