<?php $__env->startSection('content'); ?>
    <style>
        .container {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }

        /* Titre */
        .title {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        /* Bouton principal (créer équipe) */
        .actions {
            text-align: right;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-create {
            background-color: #27ae60;
        }

        .btn-info {
            background-color: #3498db;
        }

        .btn-warning {
            background-color: #148e06;
        }

        .btn-danger {
            background-color: #000000;
        }

        /* Effet hover sur tous les boutons */
        .btn:hover {
            opacity: 0.85;
        }

        /* Message succès */
        .alert-success {
            background-color: #2ecc71;
            color: white;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Grille des équipes */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        /* Carte équipe */
        .team-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s;
        }

        .team-card:hover {
            transform: translateY(-3px);
        }

        /* Images */
        .team-logo {
            width: 300px;
            height: 300px;
            object-fit: contain;

            img {
                width: 300px;
                height: 300px;
                border: 50%;
            }
        }

        .team-avatar {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
        }

        /* Nom équipe */
        .team-name {
            margin: 10px 0;
            font-size: 18px;
            color: #34495e;
        }

        /* Actions boutons */
        .team-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }
    </style>



    <div class="container">

        <h1 class="title">Liste des Équipes</h1>

        <?php if(auth()->guard()->check()): ?>
            <div class="actions">
                <a href="<?php echo e(route('equipes.create')); ?>" class="btn btn-create">
                    Créer une équipe
                </a>
            </div>
        <?php endif; ?>

        <div class="actions">
            <a href="<?php echo e(route('accueilLogin')); ?>" class="btn btn-create">
                Retour au centre des onglets
            </a>
        </div>

        <?php if($message = Session::get('success')): ?>
            <div class="alert-success">
                <?php echo e($message); ?>

            </div>
        <?php endif; ?>

        <div class="team-grid">
            <?php $__currentLoopData = $equipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="team-card">
                    <?php if($equipe->logo): ?>
                        <img src="<?php echo e(asset('storage/' . $equipe->logo)); ?>" alt="Logo de l'équipe" class="team-logo">
                    <?php else: ?>
                        <img src="<?php echo e(asset('images/default-avatar.png')); ?>" alt="Photo de profil" class="team-avatar">
                    <?php endif; ?>

                    <h2 class="team-name"><?php echo e($equipe->name); ?></h2>

                    <div class="team-actions">
                        <a href="<?php echo e(route('equipes.show', $equipe->id)); ?>" class="btn btn-info">Détails</a>
                        <a href="<?php echo e(route('equipes.edit', $equipe->id)); ?>" class="btn btn-warning">Modifier</a>
                        <form action="<?php echo e(route('equipes.destroy', $equipe->id)); ?>" method="post"
                            onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette équipe ? Cette action sera irréversible !')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/equipes/index.blade.php ENDPATH**/ ?>