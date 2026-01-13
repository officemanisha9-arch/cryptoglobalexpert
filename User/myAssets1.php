<!DOCTYPE html>
<html lang="en" data-dpr="1">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php');
?>

<!-- CSS Files -->
<link href="assets/css/customDash.css" rel="stylesheet">
<link href="assets/css/new.css" rel="stylesheet">

<!-- LAYUI Slider -->


<style>
    /* GENERAL PAGE */
    body {
        background: #333;
        min-height: 130vh;
        margin: 0;
        font-family: Arial, sans-serif;
    }

    /* HEADER USER SECTION */
    .my-head-con {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: #222;
        border-radius: 10px;
        margin: 15px;
    }

    .my-head-con img {
        width: 70px;
        height: 70px;
        border-radius: 50%;
    }

    .my-head-item h3 {
        color: #fff;
        margin: 0;
        font-size: 22px;
    }

    .my-head-item span {
        color: #ccc;
    }

    /* NAVIGATION MENU */
    .my-nav {
        margin: 20px;
    }

    .my-nav ul {
        display: grid;
        /* grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)) !important; */
        grid-template-columns: repeat(3, 5fr) !important;
        gap: 15px;
        padding: 0;
        list-style: none;
    }

    .my-nav li {
        background: #444;
        border-radius: 12px;
        padding: 5px 10px;
        transition: 0.3s;
        display: flex;
        /* flex-direction: row; */
        align-items: center;
    }

    .my-nav li i {
        color: #ffb30f !important;
    }

    .my-nav li:hover {
        background: #555;
    }

    .my-nav a {
        color: white;
        text-decoration: none;
        display: block;
    }

    .my-nav img {
        width: 40px;
        height: 40px;
        margin-bottom: 8px;
    }

    /* POPUP */
    .popup {
        display: none;
        position: fixed;
        inset: 0;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 999;
        text-align: center;
    }

    .popup p {
        margin-top: 40vh;
        font-size: 28px;
        color: #fff;
    }

    /* RESPONSIVE */
    @media (max-width: 600px) {
        .my-head-con {
            padding: 15px;
            gap: 12px;
        }

        .my-head-item h3 {
            font-size: 18px;
        }

        .my-nav ul {
            grid-template-columns: repeat(1, 1fr) !important;
        }

        .my-nav img {
            width: 35px;
            height: 35px;
        }
    }

    @media (min-width: 768px) {
        .my-nav ul {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }
</style>

<body>

    <div class="my-head-con">
        <div id="avatar">
            <img src="assets/img/avatar.png" />
        </div>
        <div>
            <h3><?= $userName ?></h3>
            <span><?= $userId ?></span>
            <div class="metal">
                <?php
                $levelNum = isset($rewardRank) && $rewardRank ? intval($rewardRank) : 0;

                if ($levelNum <= 0) {
                    echo '<span class="level-output" style="margin-left: 0 !important;">Beginner</span>';
                } else {
                    echo '<span class="level-output">';
                    for ($s = 0; $s < $levelNum; $s++) {
                        echo '<span class="level-star">&#9733;</span>';
                    }
                    echo '<span class="level-text">( Level ' . htmlspecialchars($levelNum) . ' )</span>';
                    echo '</span>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- NAVIGATION -->
    <div class="my-nav">
        <ul>

            <li>
                <a href="Profile">
                    <img src="assets/img/user01.png">
                    <span>Profile</span>
                </a>
                <i class="bi bi-chevron-right"></i>

            </li>

            <li>
                <a href="Team">
                    <img src="assets/img/user02.png">
                    <span>Team</span>
                </a>
                <i class="bi bi-chevron-right"></i>

            </li>

            <!--<li>-->
            <!--    <a href="FinancialReport">-->
            <!--        <img src="assets/img/user03.png">-->
            <!--        <span>Financial Report</span>-->
            <!--    </a>-->
            <!--    <i class="bi bi-chevron-right"></i>-->

            <!--</li>-->

            <li>
                <a href="Fund">
                    <img src="assets/img/user04.png">
                    <span>Fund Manager</span>
                </a>
                <i class="bi bi-chevron-right"></i>

            </li>

            <li>
                <a href="walletWithdraw">
                    <img src="assets/img/user07.png">
                    <span>Withdrawal</span>
                </a>
                <i class="bi bi-chevron-right"></i>

            </li>
            <li>
               <a href="capitalAmountGet">
                   <img src="assets/img/user07.png">
                   <span>capital Amount Get</span>
               </a>
               <i class="bi bi-chevron-right"></i>

            </li>

            <li>
                <a href="support">
                    <img src="assets/img/user08.png">
                    <span>Support</span>
                </a>
                <i class="bi bi-chevron-right"></i>

            </li>

        </ul>

        <?php require_once('Include/FooterMenu.php'); ?>
    </div>

    <?php require_once('Include/Footer.php'); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>

</body>

</html>