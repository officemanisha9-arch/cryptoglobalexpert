<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\new.css" rel="stylesheet">
<link rel="stylesheet" href="assets\css\public.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style type="text/css">
    body {
        background: #333;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        min-height: 100vh;
        margin: 0;
        padding: 0;
    }

    #app {
        min-height: 100vh;
        padding: 20px;
    }

    .profile-container {
        /* max-width: 500px; */
        margin: 0 auto;
        padding-top: 60px;
    }

    .profile-header {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        text-align: center;
        color: white;
        position: relative;
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6e6e70 0%, #d29f4f 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border: 3px solid white;
        font-size: 32px;
    }

    .profile-name {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .profile-email {
        font-size: 14px;
        opacity: 0.9;
    }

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
</style>

<body style="font-size: 12px;">
    <div id="app">
        <div class="profile-container">
            <button class="back-btn" onclick="window.location.href='myAssets'">
                <i class="fas fa-arrow-left"></i>
            </button>

            <h1 class="page-title">Profile Settings</h1>

            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="profile-name">Welcome Back!</div>
                <div class="profile-email">Manage your account settings</div>
            </div>

            <div class="profile-menu">
                <!--<a href="profileUpdate" class="menu-item">-->
                <!--    <div class="menu-icon profile">-->
                <!--        <i class="fas fa-user-edit"></i>-->
                <!--    </div>-->
                <!--    <div class="menu-content">-->
                <!--        <div class="menu-title">Profile Update</div>-->
                <!--        <div class="menu-desc">Update your personal information</div>-->
                <!--    </div>-->
                <!--    <div class="menu-arrow">-->
                <!--        <i class="fas fa-chevron-right"></i>-->
                <!--    </div>-->
                <!--</a>-->

                <a href="Changepass" class="menu-item">
                    <div class="menu-icon security">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">Change Password</div>
                        <div class="menu-desc">Update your login password</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>

                <a href="ChangeTransactionpass" class="menu-item">
                    <div class="menu-icon transaction">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">Change Transaction Password</div>
                        <div class="menu-desc">Update your transaction security</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>

                <a href="walletAddressAdd" class="menu-item mb-3">
                    <div class="menu-icon wallet">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="menu-content">
                        <div class="menu-title">Wallet Address</div>
                        <div class="menu-desc">Manage your wallet addresses</div>
                    </div>
                    <div class="menu-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <?php require_once('Include/FooterMenu.php'); ?>
    <?php require_once('Include/Footer.php'); ?>
</body>

</html>