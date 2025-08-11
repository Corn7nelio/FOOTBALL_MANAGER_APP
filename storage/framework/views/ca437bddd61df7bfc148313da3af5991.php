<?php $__env->startSection('content'); ?>
    <style>
        body {
            background: url("<?php echo e(asset('images/t3.jpg')); ?>") no-repeat;
            background-size: cover;
        }

        /* Conteneur */
        .match-details {
            max-width: 600px;
            margin: 100px auto;
            background: #026b29ad;
            backdrop-filter: blur(5px);
            padding: 25px;
            border-radius: 15px;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            font-family: Arial, sans-serif;
        }

        /* Titre */
        .match-details h1 {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #ffcc00;
            padding-bottom: 10px;
        }

        /* Lignes */
        .match-details p {
            margin: 12px 0;
            font-size: 1rem;
        }

        .match-details b {
            color: #ffcc00;
        }
    </style>

    <div class="match-details">
        <h1>Détails du match</h1>

        <p><b>Date du match :</b> <?php echo e($match->date); ?></p>
        <p><b>Lieu du match :</b> <?php echo e($match->lieu); ?></p>
        <p><b>Première équipe :</b> <?php echo e($match->equipeA->name); ?></p>
        <p><b>Deuxième équipe :</b> <?php echo e($match->equipeB->name); ?></p>
        <p><b>Score de la première équipe :</b> <?php echo e($match->score_a); ?></p>
        <p><b>Score du deuxième équipe :</b> <?php echo e($match->score_b); ?></p>
        <p><b>Statut du match :</b> <?php echo e($match->statut); ?></p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/matchs/show.blade.php ENDPATH**/ ?>