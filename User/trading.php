<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">
<link href="assets\css\new.css" rel="stylesheet">
<?php
$todayDate = date('Y-m-d');

$queryInvest = mysqli_query($con, "SELECT summaryId,memberId, SUM(dailyIncome) AS dailyIncome FROM meddolic_user_cashback_income_summary WHERE memberId='$memberId' AND investStatus=1");
$valInvest = mysqli_fetch_array($queryInvest);
$summaryId = $valInvest[0];
$memberId = $valInvest[1];
$incomeAmount = $valInvest[2];

$queryIncome = mysqli_query($con, "SELECT SUM(incomeAmount) AS incomeAmount FROM meddolic_user_cashback_income_details WHERE member_id='$memberId'");
$valIncome = mysqli_fetch_array($queryIncome);
$miningIncome = $valIncome[0];

$queryIncomeToday = mysqli_query($con, "SELECT SUM(incomeAmount) AS incomeAmount FROM meddolic_user_cashback_income_details WHERE member_id='$memberId' AND DATE(date_time) = '$todayDate'");
$valIncomeToday = mysqli_fetch_array($queryIncomeToday);
$miningIncomeToday = $valIncomeToday[0];

?>
<style>
    body {

        color: #fff;
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .mining-container {
        background: rgba(13, 17, 28, 0.8);
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        /* margin-top: 30px; */
        backdrop-filter: blur(10px);
    }

    .crypto-card {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        transition: transform 0.3s;
        height: 100%;
    }

    .crypto-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.15);
    }

    .mining-status {
        font-size:20px;
        margin: 20px 0;
        padding: 15px;
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.3);
    }

    .progress {
        height: 20px;
        background: rgba(0, 0, 0, 0.3);
        margin: 20px 0;
        border-radius: 10px;
    }

    .progress-bar {
        background: linear-gradient(to right, #ff8a00, #da1b60);
    }

    .btn-mine {
        background: linear-gradient(to right, #536cf9, #b47fec);
        border: none;
        padding: 15px 30px;
        font-size: 1.2rem;
        font-weight: bold;
        border-radius: 50px;
        transition: all 0.3s;
        width: 100%;
        margin-top: 20px;
    }

    .btn-mine:hover {
        transform: scale(1.05);
        box-shadow: 0 0 20px rgba(238, 168, 73, 0.7);
    }

    .token-value {
        font-size: 30px;
        font-weight: 700;
        margin: 20px 0;
        color: #fdbb2d;
    }

    #miningText {
      font-size:20px;
    }

    .stats-box {
        background: rgba(0, 0, 0, 0.3);
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size:35px;
    }

    .mining-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
        }
    }

    .footer {
        margin-top: 30px;
        padding: 20px;
        text-align: center;
        font-size: 0.9rem;
        opacity: 0.8;
    }
</style>
<body style="font-size: 12px;padding-top: 0">
  <div id="app" style="background: #333;">
    <div data-v-5a05e7201="" class="main">
      <div class="header" style="background:#212529;">
        <div class="goback" style="color: #fff!important">
          <span onclick="window.location.href=`myAssets.php`" class="icon iconfont icon-fanhui"
            style=" font-size: 14px;">
          </span>
          <a href="Fund" style="color: #fff!important"></a>
        </div>
        <p style="color: #fff!important">Mining</p>
      </div>

      <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
  <!-- Main Content -->

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="mining-container text-center">
                    <h1 class="mb-2"><i class="fas fa-digging me-2"></i>Daily Token Mining</h1>
                    <p class="lead">Mine your $<?= isset($incomeAmount) ? $incomeAmount : '0.00'; ?> tokens with just one click</p>

                    <div class="token-value" id="tokenAmount">$<?= isset($incomeAmount) ? $incomeAmount : '0.00'; ?></div>

                    <div class="mining-status">
                        <i class="fas fa-hard-hat me-2"></i>
                        <span id="miningText">Ready to start mining!</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar" id="miningProgress" role="progressbar" style="width: 0%"></div>
                    </div>

                    <button class="btn btn-mine mining-animation" id="mineButton" style="font-size:16px;">
                        <i class="fas fa-play-circle me-2"></i>Start Mining
                    </button>


                    <div class="row mt-2">
                        <div class="col-md-4 mb-2">
                            <div class="stats-box">
                                <div class="icon-circle">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                                <h5>Earnings Every 6 Hours</h5>
                                <p>$<?= isset($incomeAmount) ? $incomeAmount : '0.00'; ?></p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="stats-box">
                                <div class="icon-circle">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <h5>Total Mined</h5>
                                <p id="totalBalance">$<?= isset($miningIncome) ? $miningIncome : '0.00'; ?></p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="stats-box">
                                <div class="icon-circle">
                                    <i class="fas fa-usd"></i>
                                </div>
                                <h5>Today Mined</h5>
                                <p id="todayMined">$<?= isset($miningIncomeToday) ? $miningIncomeToday : '0.00'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

 
      </div>

  
    </div>
    <?php require_once('Include/FooterMenu.php'); ?>
    <?php require_once('Include/Footer.php'); ?>
  </div>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $("#mineButton").click(function() {
            let memberId = "<?= $memberId ?>";
            let summaryId = "<?= $summaryId ?>";
            let incomeAmount = "<?= $incomeAmount ?>";

            // Disable button
            $("#mineButton").prop("disabled", true).html('<i class="fas fa-cog fa-spin me-2"></i>Mining...');

            // Progress bar animation (5s)
            let progress = 0;
            let interval = setInterval(function() {
                progress += 2;
                $("#miningProgress").css("width", progress + "%");

                if (progress >= 100) {
                    clearInterval(interval);

                    // ✅ AJAX request
                    $.ajax({
                        url: "tradingProcess.php",
                        type: "POST",
                        data: {
                            memberId: memberId,
                            summaryId: summaryId,
                            incomeAmount: incomeAmount
                        },
                        success: function(response) {
                            if (response.includes("already mined")) {
                                $("#miningText").html('<i class="fas fa-ban text-warning me-2"></i>' + response);
                                $("#mineButton").html('<i class="fas fa-ban me-2"></i>Already Mined Today');
                            } else if (response.includes("Mining Completed")) {
                                $("#miningText").html('<i class="fas fa-check-circle text-success me-2"></i>' + response);

                                // Update total mined balance
                                let totalBalance = parseFloat($("#totalBalance").text().replace("$", "")) || 0;
                                totalBalance += parseFloat(incomeAmount);
                                $("#totalBalance").text("$" + totalBalance.toFixed(2));

                                $("#mineButton").html('<i class="fas fa-check me-2"></i>Mined Successfully');
                            } else {
                                $("#miningText").html('<i class="fas fa-info-circle text-info me-2"></i>' + response);
                                $("#mineButton").prop("disabled", false).html('<i class="fas fa-play-circle me-2"></i>Start Mining');
                                $("#miningProgress").css("width", "0%");
                            }
                        },
                        error: function() {
                            $("#miningText").html('<i class="fas fa-times-circle text-danger me-2"></i>Error! Please try again.');
                            $("#mineButton").prop("disabled", false).html('<i class="fas fa-play-circle me-2"></i>Start Mining');
                            $("#miningProgress").css("width", "0%");
                        }
                    });
                }
            }, 100); // 100ms × 50 = 5 sec
        });
    });
</script>
</html>