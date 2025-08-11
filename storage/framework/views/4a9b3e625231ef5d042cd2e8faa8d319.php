<?php $__env->startSection('content'); ?>
    <style>
        body {
            background: linear-gradient(90deg, #0d1b3d, #142850);
            font-family: Arial, sans-serif;
            color: white;
            margin: 0;
            padding: 0;
        }

        .player-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 40px;
            max-width: 1000px;
            margin: auto;
        }

        .player-info {
            flex: 1;
        }

        .stats {
            display: flex;
            gap: 40px;
            margin-bottom: 30px;
        }

        .stat {
            text-align: center;
        }

        .stat .value {
            font-size: 3rem;
            font-weight: bold;
            color: #ffcc00;
            display: block;
        }

        .stat .label {
            font-size: 0.9rem;
            letter-spacing: 1px;
            opacity: 0.8;
        }

        .details h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .team {
            font-size: 1.2rem;
        }

        .player-photo img {
            width: 300px;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        }
    </style>


    <div class="player-container">
        <div class="player-info">
            <div class="stats">
                <div class="stat">
                    <span class="value"><?php echo e($joueur->age); ?></span>
                    <span class="label">ÂGE</span>
                </div>
                <div class="stat">
                    <span class="value"><?php echo e($joueur->taille); ?> cm</span>
                    <span class="label">TAILLE</span>
                </div>
                <div class="stat">
                    <span class="value"><?php echo e($joueur->poids); ?> kg</span>
                    <span class="label">POIDS</span>
                </div>
            </div>

            <div class="details">
                <h1><?php echo e($joueur->name); ?></h1>
                <p class="team">
                    Équipe : <strong><?php echo e($joueur->equipe ? $joueur->equipe->name : 'Aucune équipe'); ?></strong>
                </p>
            </div>
        </div>

        <div class="player-photo">
            <?php if($joueur->photo): ?>
                <img src="<?php echo e(asset('storage/' . $joueur->photo)); ?>" alt="Photo du joueur">
            <?php else: ?>
                <img src="<?php echo e(asset('images/default-avatar.png')); ?>" alt="Photo du joueur">
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/joueurs/show.blade.php ENDPATH**/ ?>