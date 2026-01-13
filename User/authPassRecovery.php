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
        /* Preloader styles */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #00000097;
            /* background color */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }

        #preloader.hide {
            opacity: 0;
            visibility: hidden;
        }

        /* Logo animation */
        #preloader img {
            width: 150px;
            /* adjust logo size */
            animation: spinFade 1.5s ease-in-out forwards;
            /* spin + fade */
            opacity: 0;
            /* start invisible for fade-in */
        }

        @keyframes spinFade {
            0% {
                transform: rotate(0deg);
                opacity: 1;
            }

            /* 50% {
        transform: rotate(180deg);
        opacity: 0;
       
      } */

            100% {
                transform: rotate(360deg);
                opacity: 0;
                /* fade out */
            }
        }

        #app {
            min-height: 100vh;
            background: #00000075;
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
    <div id="preloader">
        <img src="assets/images/logo.png" alt="Logo"> <!-- Replace logo.png with your logo -->
    </div>
    <div id="app">

        <div data-v-c38e88821="" class="main">
            <div style="height: 100px;margin-top:-3rem;">
                <div align="center"><img src="assets/images/login.jpg" alt=""
                        style="width: 50%;margin-top: 100px;display: none;"></div>
            </div>
            <div data-v-c38e8882="" class="p3" style="margin-top:.5rem;">
                <p data-v-c38e8882=""></p>
                <div data-v-c38e8882="" class="title">
                    <div data-v-c38e8882="" class="line"></div>
                </div>
            </div>

            <div data-v-c38e8882="" class="box"
                style="margin-top:3rem;background-color: rgb(0 0 0 / 73%) ;box-shadow: 0 0.00333rem 0.133333rem 0.03333rem #ffae4c;">
                <ul data-v-c38e8882="" style=" clear: both;margin-top:0.5rem;">
                    <div style="width:80%;margin:0 auto;text-align: center;"><img src="assets/images/logo.png" alt=""
                            style="width: 50%;height:80%;background-size: 100% 100%;"></div>
                    <li data-v-c38e8882=""><img data-v-c38e8882="" src="assets/images/my.png" alt="" class="lco">
                        <input type="text" data-v-c38e8882="" class="form-control" id="inputUserId" name="inputUserId"
                            placeholder="Enter User Id" required value="<?php if (isset($_COOKIE["memberUserId"])) {
                                                                            echo $_COOKIE["memberUserId"];
                                                                        } ?>" />
                    <li data-v-c38e8882=""><img data-v-c38e8882="" src="assets/images/pwd.png" alt="" class="lco">
                        <input data-v-c38e8882="" type="mail" placeholder="Enter Email Id" required="required"
                            id="inputEmailId" name="inputEmailId" onkeypress="return catchEnter(event)" value="">
                    </li>
                </ul>

                <div data-v-c38e8882="" style="margin-top: 1rem;">
                    <button id="passSubmit" data-v-c38e8882="" class="login"
                        style="font-size: 20px;background: #0a3c81;border-radius: 25px;"
                        onclick="forgotPassValidate('<?= $_SESSION['passTokenSet'] ?>')">Reset</button>
                    <button disabled data-v-c38e8882=""
                        style="display:  none;font-size: 20px;background: #9ecd32;border-radius: 25px;"
                        class="login loadingMore">Validating Data...</button>
                </div>
                <div data-v-c38e8882="" style=" margin-top: 5px;">

                    <div data-v-c38e8882="" class="col-xs-4" onclick="window.location.href=`LoginAuth`"
                        style="padding: 0px;color:#000;">
                        <p data-v-c38e8882="" style="color: #fff;">Login</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script>
        // Hide preloader when page loads with a delay
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');

            // Delay in milliseconds (3000ms = 3 seconds)
            setTimeout(() => {
                preloader.classList.add('hide');

                // Show main content after preloader hides
                document.getElementById('content').style.display = 'block';
            }, 1000);
        });
    </script>
    <script charset="utf-8" src="assets/js/jquery.min.js"></script>
    <script charset="utf-8" src="assets/js/dialog.min.js"></script>
    <script charset="utf-8" src="assets/js/common.js"></script>
    <script src="assets/layui/layui.js"></script>
    <script src="assets/js/jquery.min.js"></script>
    <script src="custom.js"></script>
</body>

</html>