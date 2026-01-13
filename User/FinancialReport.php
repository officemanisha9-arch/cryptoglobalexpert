<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\new.css" rel="stylesheet">
<link rel="stylesheet" href="assets\css\public.css">
<style type="text/css" title="fading circle style">
    .profile-menu {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .menu-item {
        background: #444;
        border-radius: 15px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .menu-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        background: #edbb3c30;
    }

    .menu-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
    }

    .menu-icon.profile {
        background: linear-gradient(135deg, #9398aa 0%, #a2904b 100%);
    }

    .menu-icon.security {
        background: linear-gradient(135deg, #9398aa 0%, #a2904b 100%);
    }

    .menu-icon.transaction {
        background: linear-gradient(135deg, #9398aa 0%, #a2904b 100%);
    }

    .menu-icon.wallet {
        background: linear-gradient(135deg, #9398aa 0%, #a2904b 100%);
    }

    .menu-content {
        flex: 1;
    }

    .menu-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 5px;
        color: #fff;
    }

    .menu-desc {
        font-size: 12px;
        color: #9ba2ab;
    }

    .menu-arrow {
        color: #ffb30f;
        font-size: 18px;
    }

    .back-btn {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(5px);
    }

    .back-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.05);
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: white;
        text-align: center;
        margin-bottom: 30px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    #app {
        /*background: url(/pic/backurl.jpg) no-repeat;*/
        background-size: cover;
        background-repeat: no-repeat;
        min-height: 100vh;
        background-size: 100% 100%;
        padding: 20px;

    }
</style>

<body style="font-size: 12px;">
    <div id="app" style="background: #333;">
        <div data-v-77f94c0c="" class="main" style="    padding-top: 52px;">
            <button class="back-btn" onclick="window.location.href='myAssets'">
                <i class="fas fa-arrow-left"></i>
            </button>

            <h1 class="page-title">Financial Report</h1>

            <div class="profile-menu">

                <!-- <a data-v-77f94c0c="" href="javascript:void(0)" onclick="location.href=`directIncome`" class="">
                    <li data-v-77f94c0c=""><img data-v-77f94c0c="" src="assets\images\128.png" alt=""
                            style="margin-top: 45px;">
                        <h3 data-v-77f94c0c="" style="margin-top: 13px;">Direct Income</h3>
                        <p data-v-77f94c0c=""></p>
                    </li>
                </a> -->

                <!-- <a href="compoundIncome" class="menu-item">
                    <div class="menu-icon profile">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">Compounding Income</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a> -->
                <a href="directIncome" class="menu-item">
                    <div class="menu-icon profile">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">Referral Income </div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <a href="levelIncome" class="menu-item">
                    <div class="menu-icon profile">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">Level Income</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>

                <a href="welcomeBonus" class="menu-item">
                    <div class="menu-icon profile">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">Welcome Bonus  </div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <a href="roiIncome" class="menu-item">
                    <div class="menu-icon profile">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">ROI Income</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <a href="rewardIncome" class="menu-item">
                    <div class="menu-icon profile">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">cycle Bonus</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <!-- <a data-v-77f94c0c="" href="javascript:void(0)" onclick="location.href=`salaryIncome`" class="">
                    <li data-v-77f94c0c=""><img data-v-77f94c0c="" src="assets\images\127.png" alt="">
                        <h3 data-v-77f94c0c="">Salary Income</h3>
                        <p data-v-77f94c0c=""></p>
                    </li>
                </a> -->
                <!-- <a data-v-77f94c0c="" href="javascript:void(0)" onclick="location.href=`bonus`"
                    class="">
                    <li data-v-77f94c0c="" ><img data-v-77f94c0c=""
                            src="assets\images\128.png"
                            alt="" style="margin-top: 45px;">
                        <h3 data-v-77f94c0c="" style="margin-top: 13px;">Bonus</h3>
                        <p data-v-77f94c0c=""></p>
                    </li>
                </a> -->

            </div>
        </div>
        <?php require_once('Include/FooterMenu.php'); ?>
        <?php require_once('Include/Footer.php'); ?>

</body>

</html>