<?php $__env->startSection('content'); ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .page-title {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .btn-create {
            display: inline-block;
            margin: 10px auto;
            padding: 8px 15px;
            background: #4CAF50;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .success-message {
            text-align: center;
            color: green;
            font-weight: bold;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .player-card {
            background: linear-gradient(135deg, #314755, #26a0da);
            color: white;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .player-photo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .player-card h2 {
            font-size: 18px;
            margin: 8px 0;
        }

        .player-card p {
            margin: 3px 0;
        }

        .card-actions {
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .btn {
            padding: 5px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            text-align: center;
        }

        .btn-detail {
            background: #2196F3;
        }

        .btn-edit {
            background: #FFC107;
            color: black;
        }

        .btn-delete {
            background: #F44336;
        }
    </style>


    <h1 class="page-title">Liste des joueurs</h1>

    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('joueurs.create')); ?>" class="btn-create">
            Créer un joueur
        </a>
    <?php endif; ?>

    <?php if($message = Session::get('success')): ?>
        <p class="success-message">
            <?php echo e($message); ?>

        </p>
    <?php endif; ?>

    <div class="cards-container">
        <?php $__currentLoopData = $joueurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $joueur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="player-card">
                <?php if($joueur->photo): ?>
                    <img src="<?php echo e(asset('storage/' . $joueur->photo)); ?>" alt="Photo du joueur" class="player-photo">
                <?php else: ?>
                    <img src="<?php echo e(asset('images/default-avatar.png')); ?>" alt="Photo du joueur" class="player-photo">
                <?php endif; ?>

                <h2><?php echo e(strtoupper($joueur->nom)); ?></h2>
                <p>Âge : <span><?php echo e($joueur->age); ?> ans</span></p>
                <p>Taille : <span><?php echo e($joueur->taille); ?> cm</span></p>
                <p>Poids : <span><?php echo e($joueur->poids); ?> kg</span></p>

                <div class="card-actions">
                    <a href="<?php echo e(route('joueurs.show', $joueur->id)); ?>" class="btn btn-detail">Détails</a>
                    <a href="<?php echo e(route('joueurs.edit', $joueur->id)); ?>" class="btn btn-edit">Modifier</a>
                    <form action="<?php echo e(route('joueurs.destroy', $joueur->id)); ?>" method="post"
                        onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer ce joueur ? Cette action sera irréversible !')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-delete">Supprimer</button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/joueurs/index.blade.php ENDPATH**/ ?>