<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            color: #000;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.5);
            /* background: radial-gradient(circle,rgba(37, 99, 235, 1) 36%, rgba(255, 255, 255, 1) 100%, rgba(255, 255, 255, 1) 100%); */
            background-color: #000;
        }

        .logo {
            font-size: 1.2em;
            font-weight: bold;
            color: #fff;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
        }

        .btn-login {
            background-color: #2563eb;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .main-content {
            text-align: center;
            padding: 10px 20px;
        }

        .main-content h1 {
            font-size: 3em;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 1.1em;
            color: #555;
            margin-bottom: 50px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .team-card {
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            background-color: rgba(0, 0, 0, 0.3);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(5px);

            &:hover {
                transform: translateY(-15px);
                cursor: pointer;
                transition: 1s;
            }
        }

        .team-card img {
            height: 80px;
            margin-bottom: 15px;
        }

        .team-card h3 {
            font-size: 1.2em;
            margin-bottom: 10px;
            color: rgb(225, 27, 27);
        }

        .team-card p {
            margin: 5px 0;
            font-size: 0.95em;
            color: #fff;
        }

        .btn-detail {
            background-color: #2563eb;
            color: #fff;
            border: none;
            padding: 8px 16px;
            margin-top: 10px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>


    <?php echo $__env->yieldContent('content'); ?>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\FootMaster\resources\views/layout/base.blade.php ENDPATH**/ ?>