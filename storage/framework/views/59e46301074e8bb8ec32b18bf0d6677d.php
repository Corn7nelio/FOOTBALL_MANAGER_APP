<!DOCTYPE html>
<html>

<head>
    <title>Connexion</title>
</head>



<body>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            backdrop-filter: (50px);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: url("<?php echo e(asset('images/t3.jpg')); ?>") no-repeat;
            background-size: cover;
        }

        header {
            padding: 20px;
            text-align: center;
        }

        .login-container {
            border: 3px solid #ddd;
            background-color: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(5px);
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 25px;
            font-size: 1.8rem;
            font-weight: bold;
            color: #fff;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            font-weight: 500;
            display: block;
            margin-bottom: 6px;
            color: #fff;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 0.95rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 5px rgba(37, 99, 235, 0.3);
        }

        .btn-login {
            background: #2563eb;
            color: white;
            padding: 12px;
            border-radius: 8px;
            border: none;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn-login:hover {
            background: #1e40af;
            transform: translateY(-2px);
        }

        .login-links {
            margin-top: 15px;
        }

        .login-links a {
            color: #fff;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .login-links a:hover {
            text-decoration: underline;
        }

        .error-message {
            margin-top: 10px;
            color: #ce2f04;
            font-size: 0.9rem;
        }
    </style>


    
    <?php $__env->startSection('content'); ?>
        <div class="login-container">
            <h2>Connexion</h2>
            <form method="POST" action="<?php echo e(route('login.post')); ?>" class="login-form">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" required placeholder="Votre adresse email">
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe :</label>
                    <input type="password" id="password" name="password" required placeholder="Votre mot de passe">
                </div>

                <button type="submit" class="btn-login">
                    Se connecter
                </button>
            </form>

            <div class="login-links">
                <a href="<?php echo e(route('password.request')); ?>">Mot de passe oublié ?</a>
            </div>

            <?php if(session('error')): ?>
                <p class="error-message"><?php echo e(session('error')); ?> </p>
            <?php endif; ?>
        </div>
    <?php $__env->stopSection(); ?>
</body>

</html>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/auth/login.blade.php ENDPATH**/ ?>