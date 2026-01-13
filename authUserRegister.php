<?php
require('conection.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crypto Global Expert || Register</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">
    <link href="User/assets/css/app.7b22fa66c2af28f12bf32977d4b82694.css" rel="stylesheet">
    <link rel="stylesheet" href="User/assets/css/public.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            background-image: url(User/assets/images/bg.avif);
            background-size: cover;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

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
        .register-box {
            background: #0000007a;
            border-radius: 15px;
            padding: 2rem;
            /* width: 100%; */
            max-width: 400px;
            box-shadow: 0 0 15px rgba(255, 170, 0, 0.7);
            text-align: center;
        }

        .register-box img {
            width: 100px;
            margin-bottom: 1rem;
        }

        .register-box h3 {
            color: #fff;
            margin-bottom: 1rem;
        }

        .register-box form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .register-box input,
        .register-box select {
            padding: 0.8rem;
            border-radius: 10px;
            border: 1px solid #ffaa00;
            font-size: 1rem;
            width: 100%;
            box-sizing: border-box;
        }

        .register-box input:disabled {
            background: #ddd;
            color: #333;
        }

        .register-box button[type="submit"] {
            padding: 0.8rem;
            border: none;
            border-radius: 10px;
            background: #0a3c81;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .register-box button[type="submit"]:hover {
            background: #ec0022;
        }

        .register-box .form-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }

        .register-box .form-footer span {
            cursor: pointer;
            color: #fff;
        }

        .register-box .form-footer span:hover {
            color: #ffaa00;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-box {
                padding: 1.5rem;
            }

            .register-box img {
                width: 50%;
            }

            .register-box input,
            .register-box select,
            .register-box button {
                font-size: 0.9rem;
                padding: 0.6rem;
            }
        }
    </style>
</head>
<?php
error_reporting(1);
unset($_SESSION['tokenSet']);
$randToken = rand(1111, 9999) . time() . date('s');
$newToken = md5($randToken);
$_SESSION['tokenSet'] = $newToken;
$curTime = time();
?>

<body>
    <div id="preloader">
        <img src="assets/images/logo.png" alt="Logo"> <!-- Replace logo.png with your logo -->
    </div>
    <div class="register-box">
        <img src="assets/images/logo.png" alt="Crypto Global Expert Logo">
        <h3>Register</h3>

        <form action="authRegisterProcess" method="POST" enctype="multipart/form-data">
            <?php if (!empty($_GET['affiliateCode'])):
                $query1 = "SELECT name,topup_flag FROM meddolic_user_details WHERE user_id='$_GET[affiliateCode]'";
                $result1 = mysqli_query($con, $query1);
                $val1 = mysqli_fetch_assoc($result1);
                $sponser_name = $val1['name'];
            ?>
                <input name="sponser_id1" disabled value="<?= $_GET['affiliateCode'] ?>">
                <input type="hidden" name="sponser_id" value="<?= $_GET['affiliateCode'] ?>">
                <input disabled value="<?= $sponser_name ?>" placeholder="Sponsor Name">
            <?php else: ?>
                <input name="sponser_id" id="sponser_id" onblur="sponserNewValid(this.value)" placeholder="Sponsor ID"
                    required>
                <input id="sponsorName" placeholder="Sponsor Name" readonly disabled>
            <?php endif; ?>

            <input type="text" name="name" id="name" placeholder="Enter your Name" required>
            <input type="hidden" name="goodFile" value="<?= $newToken ?>">
            <input type="text" name="emailId" id="emailId" placeholder="Email Id" required>
            <input type="text" name="phone" id="phone" placeholder="Phone Number" required>
            <select name="countryId" id="M_COUNTRY" required>
                <option value="">Select Country</option>
                <?php
                $queryCountry = "SELECT * FROM meddolic_config_country_list WHERE status=1 ORDER BY countryName ASC";
                $resultCountry = mysqli_query($con, $queryCountry);
                while ($valCountry = mysqli_fetch_assoc($resultCountry)): ?>
                    <option value="<?= $valCountry['country_id'] ?>" data-phone-code="<?= $valCountry['country_code'] ?>">
                        <?= $valCountry['countryName'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <input type="text" name="loginPassword" id="loginPassword" placeholder="Login Password" required>

            <button type="submit" name="submitRegister">Register</button>
        </form>

        <div class="form-footer">
            <span onclick="window.location.href='User/LoginAuth'">Already have an account?</span>
            <span onclick="window.location.href='User/authPassRecovery'">Forget Password</span>
        </div>
    </div>

    <script src="User/assets/js/jquery.min.js"></script>
    <script src="User/custom.js"></script>
    <script>
        function sponserNewValid(sponser_id) {
            document.getElementById("sponsorName").value = "";
            if (!sponser_id == "") {
                let xmlhttp = window.XMLHttpRequest ? new XMLHttpRequest() : new ActiveXObject("Microsoft.XMLHTTP");
                xmlhttp.onreadystatechange = function() {
                    if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                        var v = xmlhttp.responseText;
                        if (v.trim() != "") {
                            document.getElementById("sponsorName").value = v.trim();
                        } else {
                            alert("Invalid Sponser ID");
                            document.getElementById("sponser_id").value = "";
                        }
                    }
                }
                xmlhttp.open("GET", "getSponserNameAjax?sponserId=" + sponser_id, true);
                xmlhttp.send();
            }
        }
    </script>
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