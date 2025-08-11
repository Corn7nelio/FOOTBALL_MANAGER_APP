<?php $__env->startSection('content'); ?>
    <style>
        /* Titre */
        h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            color: white;
            margin-bottom: 20px;
        }

        /* Page */
        body {
            font-family: Arial, sans-serif;
            /* background-color: #038c33; */
            /* Vert football */
            margin: 0;
            padding: 20px;

            background: url("<?php echo e(asset('images/t3.jpg')); ?>") no-repeat;
            background-size: cover;
        }

        /* Bouton Créer un match */
        .create-btn {
            display: block;
            width: fit-content;
            margin: 0 auto 30px;
            padding: 12px 20px;
            background: #ffcc00;
            color: #000;
            font-weight: bold;
            text-decoration: none;
            border-radius: 25px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            transition: 0.3s;
        }

        .create-btn:hover {
            background: #e6b800;
        }

        /* Carte de match */
        .match-card {
            background: #026b29cc;
            backdrop-filter: blur(5px);
            border-radius: 15px;
            padding: 20px;
            color: white;
            text-align: center;
            max-width: 600px;
            margin: 0 auto 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        /* Ligne centrale du score */
        .score-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
        }

        /* Équipes */
        .team {
            width: 40%;
            text-align: center;
        }

        .team img {
            width: 50px;
            height: 50px;
        }

        .team-name {
            margin-top: 8px;
            font-weight: bold;
        }

        /* Score */
        .score {
            font-size: 2rem;
            font-weight: bold;
        }

        /* Statut */
        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            background: red;
            font-size: 0.8rem;
            margin-top: 5px;
        }

        /* Actions */
        .match-actions {
            margin-top: 15px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .match-actions a,
        .match-actions button {
            background: #ffcc00;
            color: black;
            padding: 6px 12px;
            border-radius: 20px;
            border: none;
            font-size: 0.9rem;
            text-decoration: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .match-actions a:hover,
        .match-actions button:hover {
            background: #e6b800;
        }

        .match-actions button {
            background: #ff4d4d;
            color: white;
        }

        .match-actions button:hover {
            background: #cc0000;
        }
    </style>
    <h1>Liste des matchs</h1>

    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('matchs.create')); ?>" class="create-btn">
            Créer un match
        </a>
    <?php endif; ?>

    <?php if($message = Session::get('success')): ?>
        <p class="success-message"><?php echo e($message); ?></p>
    <?php endif; ?>

    <?php $__currentLoopData = $matchs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="match-card">
            <div><?php echo e($match->lieu); ?> | <?php echo e($match->date); ?></div>

            <div class="score-line">
                <div class="team">
                    <img src="/images/equipes/<?php echo e($match->equipeA->logo ?? 'default.png'); ?>"
                        alt="Logo <?php echo e($match->equipeA->name); ?>">
                    <div class="team-name"><?php echo e($match->equipeA->name); ?></div>
                </div>

                <div class="score">
                    <?php echo e($match->score_a); ?> - <?php echo e($match->score_b); ?>

                    <div class="status"><?php echo e(ucfirst($match->statut)); ?></div>
                </div>

                <div class="team">
                    <img src="/images/equipes/<?php echo e($match->equipeB->logo ?? 'default.png'); ?>"
                        alt="Logo <?php echo e($match->equipeB->name); ?>">
                    <div class="team-name"><?php echo e($match->equipeB->name); ?></div>
                </div>
            </div>

            <div class="match-actions">
                <a href="<?php echo e(route('matchs.show', $match->id)); ?>">Détails</a>
                <a href="<?php echo e(route('matchs.edit', $match->id)); ?>">Modifier</a>
                <form action="<?php echo e(route('matchs.destroy', $match->id)); ?>" method="post"
                    onsubmit="return confirm('Êtes-vous sûr(e) ?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit">Supprimer</button>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/matchs/index.blade.php ENDPATH**/ ?>