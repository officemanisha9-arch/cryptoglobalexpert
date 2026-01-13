<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful || User Dashboard</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">

    <link href="User/assets/css/app.7b22fa66c2af28f12bf32977d4b82694.css" rel="stylesheet">
    <link rel="stylesheet" href="User/assets/css/public.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #222;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .success-box {
            background: #444;
            padding: 2rem;
            border-radius: 15px;
            max-width: 450px;
            width: 100%;
            text-align: center;
            box-shadow: 0 0 15px rgba(255, 170, 0, 0.7);
        }

        .success-box img {
            width: 100px;
            margin-bottom: 1rem;
        }

        .success-box h3 {
            color: #fff;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .success-box .form-group {
            text-align: left;
            margin-bottom: 1rem;
        }

        .success-box label {
            color: #fff;
            display: block;
            margin-bottom: 0.3rem;
            font-weight: bold;
        }

        .success-box input {
            width: 100%;
            padding: 0.7rem;
            border-radius: 10px;
            border: 1px solid #ffaa00;
            font-size: 1rem;
            background: #fff;
        }

        .success-box .btn {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.8rem 1.5rem;
            background: #ec0022;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }

        .success-box .btn:hover {
            background: #ff7420;
        }

        .success-box p {
            color: #fff;
            margin-top: 1rem;
            font-size: 1rem;
        }

        .success-box a {
            color: #ff942a;
            text-decoration: none;
            font-weight: bold;
        }

        .success-box a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .success-box {
                padding: 1.5rem;
            }

            .success-box h3 {
                font-size: 1.3rem;
            }

            .success-box input {
                font-size: 0.9rem;
            }

            .success-box .btn {
                font-size: 0.9rem;
                padding: 0.7rem 1.2rem;
            }
        }
    </style>
</head>
<?php require('conection.php');
$newMember = $_GET['glowCoco'];
$glowCoco = base64_decode($newMember);
$queryNew = mysqli_query($con, "SELECT name,user_id,password,sponser_id,trnPassword FROM meddolic_user_details WHERE member_id='$_SESSION[newDevineToken]' AND user_type=2");
$valNew = mysqli_fetch_assoc($queryNew);
$newName = $valNew['name'];
$newUserId = $valNew['user_id'];
$password = $valNew['password'];
$trnPassword = $valNew['trnPassword'];

$sponser_id = $valNew['sponser_id']; ?>

<body>
    <div class="success-box">
        <img src="assets/images/logo.png" alt="Crypto Global Expert Logo">
        <h3>Registration Successful!</h3>

        <form>
            <div class="form-group">
                <label>User ID</label>
                <input value="<?= $newUserId ?>" readonly>
            </div>
            <div class="form-group">
                <label>Name</label>
                <input value="<?= $newName ?>" readonly>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input value="<?= $password ?>" readonly>
            </div>
            <div class="form-group">
                <label>Trn Password</label>
                <input value="<?= $trnPassword ?>" readonly>
            </div>

            <a class="btn" href="User">Go to Login</a>

            <p>Already have an account? <a href="User">Sign in</a></p>
        </form>
    </div>
</body>

</html>