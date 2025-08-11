

<?php $__env->startSection('content'); ?>
    <style>
        body {
            background: url("<?php echo e(asset('images/crm.webp')); ?>") no-repeat;
            background-size: cover;
        }

        .accueil-nav-bar {

            margin: auto;
            margin-top: 200px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 8px solid #ce2f04;

            nav,
            ul {
                margin: auto;
                display: flex;
                flex-direction: row;
                gap: 100px;
                justify-content: center;
                align-items: center;



                list-style-type: none;
                font-size: 25px;
                font-weight: bolder;
            }

            width: 800px;
            height: 200px;
            background-color: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);

            a {
                text-decoration: none;
                color: #ce2f04;
            }
        }

        @media (max-width: 832px) {

            .accueil-nav-bar {

                margin: auto;
                margin-top: 120px;
                border-radius: 50px;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 8px solid #ce2f04;

                nav,
                ul {
                    margin: auto;
                    display: flex;
                    flex-direction: row;
                    gap: 50px;
                    justify-content: center;
                    align-items: center;



                    list-style-type: none;
                    font-size: 25px;
                    font-weight: bolder;
                }

                width: 600px;
                height: 150px;
                background-color: rgba(255, 255, 255, 0.3);
                backdrop-filter: blur(5px);

                a {
                    text-decoration: none;
                    color: #ce2f04;
                }
            }
        }

        @media (max-width: 630px) {

            .accueil-nav-bar {

                margin: auto;
                margin-top: 100px;
                border-radius: 25px;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 5px solid #ce2f04;

                nav,
                ul {
                    margin: auto;
                    display: flex;
                    flex-direction: row;
                    gap: 25px;
                    justify-content: center;
                    align-items: center;



                    list-style-type: none;
                    font-size: 20px;
                    font-weight: bold;
                }

                width: 400px;
                height: 100px;
                background-color: rgba(255, 255, 255, 0.3);
                backdrop-filter: blur(5px);

                a {
                    text-decoration: none;
                    color: #ce2f04;
                }
            }
        }

        @media (max-width: 430px) {

            .accueil-nav-bar {

                margin: auto;
                margin-top: 100px;
                border-radius: 25px;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 4px solid #ce2f04;

                nav,
                ul {
                    margin: auto;
                    display: flex;
                    flex-direction: row;
                    gap: 5px;
                    justify-content: center;
                    align-items: center;



                    list-style-type: none;
                    font-size: 15px;
                    font-weight: bold;
                }

                width: 250px;
                height: 60px;
                background-color: rgba(255, 255, 255, 0.3);
                backdrop-filter: blur(5px);

                a {
                    text-decoration: none;
                    color: #ce2f04;
                }
            }
        }
    </style>

    <div class="accueil-nav-bar">
        <nav>
            <ul>

                <li>
                    <a href="<?php echo e(route('matchs.create')); ?>">
                        Matchs
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('equipes.create')); ?>">
                        Equipes
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('joueurs.create')); ?>">
                        Joueurs
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('buts.create')); ?>">
                        Buts
                    </a>
                </li>

            </ul>
        </nav>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/accueilLogin.blade.php ENDPATH**/ ?>