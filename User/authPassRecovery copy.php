<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Crypto Global Expert">
    <meta name="keywords" content="Crypto Global Expert">
    <meta name="author" content="Crypto Global Expert">
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">
    <title>Crypto Global Expert || Login || Dashbaord</title>
    <!-- Google font-->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width,user-scalable=no,initial-scale=1,maximum-scale=1,minimum-scale=1">
    <title>Login</title>
    <link href="assets/css/app.7b22fa66c2af28f12bf32977d4b82694.css" type="text/css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/public.css">
    <link href="assets/layui/layui.css" rel="stylesheet">
    <style>
        #app {
            min-height: 100vh;
            background: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* MAIN LOGIN BOX */
        .box {
            width: 100%;
            max-width: 420px;
            background-color: rgba(204, 204, 204, 0.5);
            border: 1px solid #ffaa00;
            box-shadow: 0 4px 20px rgba(255, 174, 76, .5);
            border-radius: 12px;
            padding: 20px;
        }

        /* LOGO */
        .logo img {
            width: 55%;
            margin: 0 auto 1rem auto;
            display: block;
        }

        /* INPUT WRAPPER */
        ul {
            padding: 0;
            margin: 0;
        }

        li {
            list-style: none;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 10px;
            padding: 10px 12px;
            border: 1px solid #ffaa00;
        }

        li img.lco {
            width: 26px;
            margin-right: 12px;
        }

        input {
            width: 100%;
            border: none !important;
            outline: none;
            background: none;
            font-size: 16px;
        }

        /* LOGIN BUTTON */
        .login {
            width: 90%;
            max-width: 300px;
            margin: auto;
            display: block;
            padding: 12px;
            font-size: 20px;
            border-radius: 25px;
            border: none;
            cursor: pointer;
            background: #212529;
            color: #fff;
        }

        .loadingMore {
            width: 90%;
            max-width: 300px;
            margin: auto;
            padding: 12px;
            font-size: 20px;
            border-radius: 25px;
        }

        /* LINKS */
        .col-xs-4 {
            width: 50%;
            text-align: center;
            font-size: 15px;
            cursor: pointer;
        }

        .col-xs-4 p {
            margin: 5px 0;
            color: #fff !important;
        }

        /* MOBILE ADJUSTMENTS */
        @media (max-width: 480px) {
            .logo img {
                width: 65%;
            }

            li {
                padding: 10px;
            }
        }
    </style>
</head>
<?php require('../conection.php');
error_reporting(1);
unset($_SESSION['passTokenSet']);
$randToken = rand(1111, 9999) . time() . date('s');
$_SESSION['passTokenSet'] = md5($randToken); ?>

<body style="font-size: 12px;padding: 0">
    <div id="app">
        <div class="box">

            <div class="logo">
                <img src="assets/images/logo.png" alt="">
            </div>

            <form method="post" action="con-login">
                <ul style="clear: both; margin-top: .5rem;">

                    <!-- USER ID (UNCHANGED) -->
                    <li>
                        <img src="assets/images/my.png" class="lco">
                        <input type="text" id="inputUserId" name="inputUserId" placeholder="Enter User Id" value="<?php if (isset($_COOKIE["memberUserId"])) {
                                                                                                                        echo $_COOKIE["memberUserId"];
                                                                                                                    } ?>" />


                    </li>

                    <li>
                        <img src="assets/images/pwd.png" class="lco">
                        <input type="mail" placeholder="Enter Email Id" required="required" id="inputEmailId"
                            name="inputEmailId" onkeypress="return catchEnter(event)" value="">
                    </li>
                    <!-- Login Button -->
                    <button id="passSubmit" class="login"
                        onclick="forgotPassValidate('<?= $_SESSION['passTokenSet'] ?>')">Login</button>

                    <!-- Links -->
                    <div class="login-links">
                        <a href="#">Forget Password</a>
                        <a href="#">Register</a>
                    </div>
            </form>
        </div>
    </div>
    </div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/dialog.min.js"></script>
    <script src="assets/js/common.js"></script>
    <script src="assets/layui/layui.js"></script>
    <script src="custom.js"></script>
</body>

</html>