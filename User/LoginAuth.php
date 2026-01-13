<!DOCTYPE html>
<html data-dpr="1" lang="en" style="font-size: 16px;">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crypto Global Expert || Login || Dashboard</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">

    <link rel="stylesheet" href="assets/css/app.7b22fa66c2af28f12bf32977d4b82694.css">
    <link rel="stylesheet" href="assets/css/public.css">
    <link rel="stylesheet" href="assets/layui/layui.css">

    <style>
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

    #preloader img {
      width: 150px;
      animation: slideFade 1.8s ease-in-out infinite;
    }

    @keyframes slideFade {
      0% {
        transform: translateY(30px);
        opacity: 0;
      }

      40% {
        transform: translateY(0);
        opacity: 1;
      }

      80% {
        transform: translateY(0);
        opacity: 1;
      }

      100% {
        transform: translateY(-30px);
        opacity: 0;
      }
    }

        /* BACKGROUND */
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
            background-color: rgb(6 6 6 / 34%);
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
            background: #0e499b;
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

<body style="padding: 0; margin: 0;">

    <div id="app">

        <div class="main">
            <div id="preloader">
                <img src="assets/images/logo.png" alt="Logo"> <!-- Replace logo.png with your logo -->
            </div>
            <div class="box">

                <div class="logo">
                    <img src="assets/images/logo.png" alt="">
                </div>

                <form method="post" action="con-login">

                    <ul style="clear: both; margin-top: .5rem;">

                        <!-- USER ID (UNCHANGED) -->
                        <li>
                            <img src="assets/images/my.png" class="lco">
                            <input type="text" id="inputUserId" placeholder="User Id" required value="<?php if (isset($_COOKIE['memberUserId'])) {
                                                                                                            echo $_COOKIE['memberUserId'];
                                                                                                        } ?>">
                        </li>

                        <!-- PASSWORD (UNCHANGED) -->
                        <li>
                            <img src="assets/images/pwd.png" class="lco">
                            <input type="password" name="password" placeholder="Login password" name="login[password]"
                                id="inputPassword" required onkeypress="return catchEnter(event)">
                        </li>

                    </ul>

                    <div style="margin-top: 1rem; text-align:center;">
                        <button type="button" id="loginSubmit" onclick="LoginValidate()" class="login">
                            Login
                        </button>

                        <button disabled class="login loadingMore" style="display:none; background:#9ecd32;">
                            Validating Data...
                        </button>
                    </div>

                </form>

                <div style="margin-top: 10px; display:flex; justify-content:space-between;">
                    <div class="col-xs-4" onclick="window.location.href='authPassRecovery'">
                        <p>Forget Password</p>
                    </div>

                    <div class="col-xs-4" onclick="window.location.href='../authUserRegister'">
                        <p>Register</p>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- ORIGINAL JS FILES (UNCHANGED) -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/dialog.min.js"></script>
    <script src="assets/js/common.js"></script>
    <script src="assets/layui/layui.js"></script>
    <script src="custom.js"></script>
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

</body>

</html>