<?php $__env->startSection('content'); ?>


    <style>
        body {
            background: url("<?php echo e(asset('images/t3.jpg')); ?>") no-repeat;
            background-size: cover;
        }

        h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            color: #0417c0;
            margin-bottom: 20px;
        }

        /* Message d'erreur */
        .alert {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert ul {
            margin: 0;
            padding-left: 20px;
        }

        /* Formulaire global */
        form {
            max-width: 500px;
            /* background: #fff; */
            background-color: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
            margin: 0 auto;
            padding: 25px;
            border-radius: 15px;
            border:5px solid #0417c0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        /* Labels */
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
        }

        /* Inputs et selects */
        input[type="date"],
        input[type="text"],
        input[type="number"],
        select {
            width: 90%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 0.95rem;
            margin-bottom: 15px;
            transition: border-color 0.2s ease;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2d89ef;
            box-shadow: 0 0 5px rgba(45, 137, 239, 0.3);
        }

        /* Bouton */
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #0417c0;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button[type="submit"]:hover {
            background: #000000;
        }
    </style>

    <h1>Créer un match</h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li> <?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('matchs.store')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <label for="date">Date du match : </label>
        <input type="date" name="date" id="date"> <br /><br />

        <label for="address">Lieu du match : </label>
        <input type="text" name="lieu" id="lieu"> <br /><br />

        <select id="equipe_a_id" name="equipe_a_id" required>
            <option value="">Sélectionné la première équipe : </option>
            <?php $__currentLoopData = $equipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($equipe->id); ?>"><?php echo e($equipe->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select> <br /><br />

        <select id="equipe_b_id" name="equipe_b_id" required>
            <option value="">Sélectionné la deuxième équipe : </option>
            <?php $__currentLoopData = $equipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($equipe->id); ?>"><?php echo e($equipe->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select> <br /><br />

        <label for="score">Score de la première équipe : </label>
        <input type="number" name="score_a" id="score_a"><br /><br />

        <label for="score">Score du deuxième équipe : </label>
        <input type="number" name="score_b" id="score_b"><br /><br />

        <label for="statut">Statut du match : </label>
        <select name="statut" id="statut">
            <option value="prévu" <?php echo e(old('statut', $match->statut ?? '') == 'prévu' ? 'selected' : ''); ?>>Prévu</option>
            <option value="en cours" <?php echo e(old('statut', $match->statut ?? '') == 'en cours' ? 'selected' : ''); ?>>En cours
            </option>
            <option value="terminé" <?php echo e(old('statut', $match->statut ?? '') == 'terminé' ? 'selected' : ''); ?>>Terminé
            </option>
        </select><br /><br />

        <button type="submit"> Créer un match </button>
    </form>

    <br /><br />

    <div style="text-align: center; margin-top: 20px;">
        <a href="<?php echo e(route('matchs.index')); ?>" style="color:#fff ; font-weight:bold; font-size:25px; text-decoration:none"> LISTE DES MATCHS </a>
    </div>

     <br /><br />

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/matchs/create.blade.php ENDPATH**/ ?>