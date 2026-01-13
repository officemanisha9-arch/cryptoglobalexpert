<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\new.css" rel="stylesheet">
<link rel="stylesheet" href="assets\css\public.css">


<body style="font-size: 12px;">
    <div id="app" style="background: #333;">
        <div data-v-77f94c0c="" class="main" style="    padding-top: 52px;">
            <button class="back-btn" onclick="window.location.href='javascript:history.back()'">
                <i class="fas fa-arrow-left"></i>
            </button>

            <h1 class="page-title">Fund Manager</h1>

            <div class="profile-menu">

                <!--<a href="FundRequest" class="menu-item">-->
                <!--    <div class="menu-icon profile">-->
                <!--        <i class="fas fa-file-signature"></i>-->
                <!--    </div>-->
                <!--    <div class="menu-content">-->
                <!--        <div class="menu-title">Fund Request</div>-->
                <!--    </div>-->
                <!--    <div class="menu-arrow">-->
                <!--        <i class="fas fa-chevron-right"></i>-->
                <!--    </div>-->
                <!--</a>-->

                <!-- <a data-v-77f94c0c="" href="javascript:void(0)" onclick="location.href=`interTransfer`"
                    class="">
                    <li data-v-77f94c0c="" ><img data-v-77f94c0c=""
                            src="assets\images\128.png"
                            alt="" >
                        <h3 data-v-77f94c0c="">Inter Transfer</h3>
                        <p data-v-77f94c0c=""></p>
                    </li>
                </a> -->

                <!-- <a href="fundTransfer" class="menu-item">
                    <div class="menu-icon profile">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">P2P Transfer</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a> -->
<a href="mainToFund" class="menu-item">
                    <div class="menu-icon profile">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">Income TO Fund Wallet</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <a href="fundTransferHistory" class="menu-item">
                    <div class="menu-icon profile">
                        <i class="fas fa-arrow-circle-up"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">Fund Receive History</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>


                </ul>
            </div>
        </div>
        <?php require_once('Include/Footer.php'); ?>

</body>

</html>