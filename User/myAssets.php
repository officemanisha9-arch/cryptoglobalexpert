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

<style>
    /* Reset and Base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: rgba(10, 14, 23, 0.1) url('https://static.vecteezy.com/system/resources/previews/000/550/028/non_2x/bitcoin-digital-currency-with-circuit-abstract-vector-background-for-technology-business-and-online-marketing.jpg') no-repeat center center fixed;
        background-size: cover;
        min-height: 100vh;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: #fff;
        padding-bottom: 70px;
        position: relative;
    }

    /* Overlay for better readability */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(10, 14, 23, 0.21);
        z-index: -1;
    }

    /* Profile Section */
    .profile-section {
        padding: 20px;
        background: rgb(26 34 56 / 0%);
        border-radius: 15px;
        box-shadow: 0 4px 12px rgb(235 163 43);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        position: relative;
        z-index: 1;
        border: 2px solid rgb(255 179 15);
    }

    .profile-content {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .profile-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        border: 2px solid #ffb30f;
        object-fit: cover;
        background: rgba(255, 179, 15, 0.1);
    }

    .profile-details h2 {
        font-size: 22px;
        font-weight: 600;
        color: #fff;
        margin-bottom: 5px;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
    }

    .profile-details .user-id {
        color: #ffb30f;
        font-size: 14px;
        margin-bottom: 8px;
        display: block;
    }

    .user-level {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .level-stars {
        color: #ffb30f;
        font-size: 16px;
        text-shadow: 0 0 5px rgba(255, 179, 15, 0.5);
    }

    .level-text {
        color: #ffb30f;
        font-size: 14px;
        font-weight: 500;
    }

    /* Navigation Menu */
    .nav-section {
        padding: 20px;
        position: relative;
        z-index: 1;
    }

    .nav-grid {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .nav-item {
        padding: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-decoration: none;
        transition: all 0.3s ease;
        background: #00000024;
        border-radius: 15px;
        box-shadow: 0 1px 4px rgb(235 163 43);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        position: relative;
        z-index: 1;
        border: 2px solid rgb(255 179 15);
    }

    .nav-item:hover {
        background: rgba(255, 179, 15, 0.1);
        border-color: rgba(255, 179, 15, 0.4);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .nav-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .nav-icon {
        width: 45px;
        height: 45px;
        background: rgba(255, 179, 15, 0.15);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    /* .nav-item:hover .nav-icon {
        background: rgba(255, 179, 15, 0.25);
        transform: scale(1.05);
    } */

    .nav-icon img {
        width: 24px;
        height: 24px;
        filter: brightness(0) saturate(100%) invert(75%) sepia(90%) saturate(500%) hue-rotate(360deg);
    }

    .nav-text {
        font-size: 16px;
        font-weight: 500;
        color: #fff;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
    }

    .nav-arrow {
        color: #ffb30f;
        font-size: 18px;
        opacity: 0.8;
        transition: all 0.3s ease;
    }

    .nav-item:hover .nav-arrow {
        opacity: 1;
        transform: translateX(3px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .profile-section {
            padding: 15px;
        }

        .profile-avatar {
            width: 60px;
            height: 60px;
        }

        .profile-details h2 {
            font-size: 20px;
        }

        .nav-item {
            padding: 12px 15px;
        }
    }

    @media (max-width: 480px) {
        body {
            padding-bottom: 60px;
        }

        .nav-text {
            font-size: 15px;
        }

        .nav-icon {
            width: 40px;
            height: 40px;
        }

        .nav-icon img {
            width: 22px;
            height: 22px;
        }

        body {
            background-attachment: scroll;
        }
    }

    /* Footer Menu Fix */
    .footer-menu {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(26, 34, 56, 0.95);
        border-top: 1px solid rgba(255, 179, 15, 0.2);
        z-index: 1000;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
</style>

<body>

    <!-- Profile Section -->


    <!-- Navigation Menu -->
    <div class="nav-section">
        <div class="profile-section mb-2">
            <div class="profile-content">
                <img src="assets/img/avatar.png" class="profile-avatar" alt="User Avatar">
                <div class="profile-details">
                    <h2>
                        <?= $userName ?>
                    </h2>
                    <span class="user-id">
                        <?= $userId ?>
                    </span>
                    <div class="user-level">
                        <?php
                        $levelNum = isset($rewardRank) && $rewardRank ? intval($rewardRank) : 0;

                        if ($levelNum <= 0) {
                            echo '<span class="level-text">Beginner</span>';
                        } else {
                            echo '<span class="level-stars">';
                            for ($s = 0; $s < $levelNum; $s++) {
                                echo '★';
                            }
                            echo '</span>';
                            echo '<span class="level-text">( Level ' . htmlspecialchars($levelNum) . ' )</span>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="nav-grid">
            <a href="Profile" class="nav-item">
                <div class="nav-left">
                    <div class="nav-icon">
                        <img src="assets/img/user01.png" alt="Profile">
                    </div>
                    <span class="nav-text">Profile</span>
                </div>
                <i class="bi bi-chevron-right nav-arrow"></i>
            </a>

            <a href="Team" class="nav-item">
                <div class="nav-left">
                    <div class="nav-icon">
                        <img src="assets/img/user02.png" alt="Team">
                    </div>
                    <span class="nav-text">Team</span>
                </div>
                <i class="bi bi-chevron-right nav-arrow"></i>
            </a>

            <a href="Fund" class="nav-item">
                <div class="nav-left">
                    <div class="nav-icon">
                        <img src="assets/img/user04.png" alt="Fund Manager">
                    </div>
                    <span class="nav-text">Fund Manager</span>
                </div>
                <i class="bi bi-chevron-right nav-arrow"></i>
            </a>

            <a href="walletWithdraw" class="nav-item">
                <div class="nav-left">
                    <div class="nav-icon">
                        <img src="assets/img/user07.png" alt="Withdrawal">
                    </div>
                    <span class="nav-text">Withdrawal</span>
                </div>
                <i class="bi bi-chevron-right nav-arrow"></i>
            </a>

            <a href="capitalAmountGet" class="nav-item">
                <div class="nav-left">
                    <div class="nav-icon">
                        <img src="assets/img/user07.png" alt="Capital Amount Get">
                    </div>
                    <span class="nav-text">Capital Amount Get</span>
                </div>
                <i class="bi bi-chevron-right nav-arrow"></i>
            </a>

            <a href="newBusiness" class="nav-item">
                <div class="nav-left">
                    <div class="nav-icon">
                        <img src="assets/img/user04.png" alt="Fund Manager">
                    </div>
                    <span class="nav-text">New Business</span>
                </div>
                <i class="bi bi-chevron-right nav-arrow"></i>
            </a>
            <a href="support" class="nav-item">
                <div class="nav-left">
                    <div class="nav-icon">
                        <img src="assets/img/user08.png" alt="Support">
                    </div>
                    <span class="nav-text">Support</span>
                </div>
                <i class="bi bi-chevron-right nav-arrow"></i>
            </a>
            
        </div>
    </div>

    <?php require_once('Include/FooterMenu.php'); ?>
    <?php require_once('Include/Footer.php'); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>

</body>

</html>