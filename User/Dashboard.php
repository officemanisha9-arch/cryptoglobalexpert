<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customDash.css" rel="stylesheet">
<link href="assets\css\new.css" rel="stylesheet">
<?php
$todayDate = date('Y-m-d');
$d = date('Y-m-d H:i:s');
$queryFo = mysqli_query($con, "SELECT member_id,wallet,fundWallet,topup_flag,activation_date,date_time,rewardRank FROM meddolic_user_details WHERE member_id='$memberId'");
$valFo = mysqli_fetch_assoc($queryFo);
$wallet = $valFo['wallet'];
$memberId = $valFo['member_id'];
$fundWallet = $valFo['fundWallet'];
$topup_flag = $valFo['topup_flag'];
$joinDate = $valFo['date_time'];
$rewardRank = $valFo['rewardRank'];
$activation_date = $valFo['activation_date'];

$queryWelcome = mysqli_query($con, "SELECT SUM(signupBonus) FROM meddolic_user_signup_bonus WHERE memberId='$memberId'");
$valWelcome = mysqli_fetch_array($queryWelcome);
$welcomeIncome = $valWelcome[0];

$queryLevel = mysqli_query($con, "SELECT SUM(levelIncome) FROM meddolic_user_level_income WHERE memberId='$memberId' AND releaseStatus=1");
$valLevel = mysqli_fetch_array($queryLevel);
$levelIncome = $valLevel[0];

$queryROI = mysqli_query($con, "SELECT SUM(incomeAmount) from meddolic_user_cashback_income_details WHERE  member_id='$memberId' AND status=1");
$valROI = mysqli_fetch_array($queryROI);
$roiIncome = $valROI[0];

$querydirect = mysqli_query($con, "SELECT SUM(referralIncome) from meddolic_user_sponsor_income WHERE  memberId='$memberId' AND releaseStatus=1");
$valdirect = mysqli_fetch_array($querydirect);
$directIncome = $valdirect[0];

$queryCycle = mysqli_query($con, "SELECT SUM(rewardIncome) FROM meddolic_user_reward_income WHERE memberId='$memberId' AND releaseStatus=1");
$valCycle = mysqli_fetch_array($queryCycle);
$totalCycle = $valCycle[0];

$totalEarning = $levelIncome + $roiIncome + $welcomeIncome + $directIncome + $totalCycle;

$queryWithdraw = mysqli_query($con, "SELECT SUM(amount) FROM meddolic_user_wallet_withdrawal_crypto WHERE member_id='$memberId' AND released=1");
$valWithdraw = mysqli_fetch_array($queryWithdraw);
$totalWithdraw = $valWithdraw[0];

$queryInvest = mysqli_query($con, "SELECT SUM(investPrice) FROM meddolic_user_activation_details WHERE member_id='$memberId' AND status=1");
$valInvest = mysqli_fetch_array($queryInvest);
$totalInvest = $valInvest[0];

$queryNews = mysqli_query($con, "SELECT news,newStatus FROM meddolic_config_news_list WHERE newStatus=1");
$valNews = mysqli_fetch_assoc($queryNews);
?>

<script>
  layui.use('carousel', function() {
    var carousel = layui.carousel;

    carousel.render({
      elem: '#test1',
      width: '100%',
      arrow: 'always',
      height: '150px',

    });
  });

  //注意：选项卡 依赖 element 模块，否则无法进行功能性操作
  layui.use('element', function() {
    var element = layui.element;

    //…
  });
</script>

<body>
  <div id="app">
    <div class="main" style="background: #333;">
      <div id="" style="    background: rgb(0, 0, 0);height: 150px;width: 100%;    height: 230px !important;">
        <form action="" method="POST">
          <input type="hidden" name="summaryId" value="<?= $summaryId ?>">
          <input type="hidden" name="memberId" value="<?= $memberId ?>">
          <img src="assets/images/3.gif" alt="img" style="       height: 230px; width: 100%;">

        </form>
        <div class="main_list" style="margin:0px !important;">
          <div class="container" style="padding:0px; display: initial;">

            <div class="tradingview-widget-container" style="margin-bottom: 20px; margin-top: 14px;">
              <div class="tradingview-widget-container__widget"></div>
              <script type="text/javascript"
                src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
                {
                  "symbols": [{
                      "proName": "FOREXCOM:SPXUSD",
                      "title": "S&P 500 Index"
                    },
                    {
                      "proName": "FOREXCOM:NSXUSD",
                      "title": "US 100 Cash CFD"
                    },
                    {
                      "proName": "FX_IDC:EURUSD",
                      "title": "EUR to USD"
                    },
                    {
                      "proName": "BITSTAMP:BTCUSD",
                      "title": "Bitcoin"
                    },
                    {
                      "proName": "BITSTAMP:ETHUSD",
                      "title": "Ethereum"
                    }
                  ],
                  "showSymbolLogo": true,
                  "isTransparent": false,
                  "displayMode": "compact",
                  "colorTheme": "dark",
                  "locale": "en"
                }
              </script>
            </div>

            <style>
              .custum {
                display: flex;
                flex-direction: row;
                justify-content: center;
              }

              @media screen and (max-width: 786px) {
                .custum {
                  display: flex;
                  flex-direction: column;
                }
              }
            </style>
            <div class="custum">
              <div class="item col-lg-5 col-11  trade-bg-card" style="background: #222;
                        border-radius: 10px;
                        border: 2px solid #bbb6b6;
                        padding: 10px;
                        break-inside: avoid;
                    }">
                <div class="l_right">
                  <div class="timer-box" style="
                              font-size:18px;
                              font-weight:600;
                              color:#fff;
                              /* background:linear-gradient(135deg, #1a237e 0%, #0f2027 100%); */
                              /* padding:15px;
                              border-radius:10px;
                              display:flex;
                              flex-direction:column;
                              align-items:center;
                              gap:12px;
                            width: 521px;
                            height: 130px; */
                          ">
                    <label style="text-align:center; display: flex;
                      justify-content: center;">Referral Link</label>

                    <input id="referralId" type="hidden" readonly
                      value="https://cryptoglobalexpert.com/authUserRegister?affiliateCode=<?= $userId ?>">

                    <!-- Button Row -->
                    <div style="
            display:flex;
            flex-wrap:wrap;
            gap:10px;
            justify-content:center;
        ">

                      <!-- Copy -->
                      <a href="javascript:void(0)" onclick="copyLink('referralId')" style="
                display:flex;
                align-items:center;
                gap:5px;
                font-weight:bold;
                padding:6px 12px;
                background:#28a745;
                color:#fff;
                border-radius:5px;
                text-decoration:none;
                font-size:15px;
            ">
                        <i class="fa fa-copy"></i> Copy
                      </a>

                      <!-- WhatsApp -->
                      <a target="_blank"
                        href="https://api.whatsapp.com/send?phone=&text=https://cryptoglobalexpert.com/authUserRegister?affiliateCode=<?= $userId ?>"
                        style="
                display:flex;
                align-items:center;
                gap:5px;
                font-weight:bold;
                padding:6px 12px;
                background:#25D366;
                color:#fff;
                border-radius:5px;
                text-decoration:none;
                font-size:15px;
            ">
                        <i class="fab fa-whatsapp"></i> Whatsapp
                      </a>

                      <!-- Facebook -->
                      <a target="_blank"
                        href="http://www.facebook.com/sharer/sharer.php?u=https://cryptoglobalexpert.com/authUserRegister?affiliateCode=<?= $userId ?>&quote=text"
                        style="
                display:flex;
                align-items:center;
                gap:5px;
                font-weight:bold;
                padding:6px 12px;
                background:#1877F2;
                color:#fff;
                border-radius:5px;
                text-decoration:none;
                font-size:15px;
            ">
                        <i class="fab fa-facebook-f"></i>
                        Facebook
                      </a>

                      <!-- Telegram -->
                      <a target="_blank"
                        href="https://telegram.me/share/url?url=https://cryptoglobalexpert.com/authUserRegister?affiliateCode=<?= $userId ?>&text=text"
                        style="
                display:flex;
                align-items:center;
                gap:5px;
                font-weight:bold;
                padding:6px 12px;
                background:#0088cc;
                color:#fff;
                border-radius:5px;
                text-decoration:none;
                font-size:15px;
            ">
                        <i class="fa fa-paper-plane"></i> Telegram
                      </a>
 <!-- Telegram -->
                      <a target="_blank"
                        href="support"
                        style="
                display:flex;
                align-items:center;
                gap:5px;
                font-weight:bold;
                padding:6px 12px;
                background:#0088cc;
                color:#fff;
                border-radius:5px;
                text-decoration:none;
                font-size:15px;
            ">
                        <i class="fa fa-paper-support"></i> Support
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <!-- 🔔 NOTICE BELOW REFERRAL -->
                  <div class="dash-notice-bottom">
                    <i class="fas fa-bullhorn"></i>
                    <?php if (!empty($valNews) && $valNews['newStatus'] == 1 && !empty($valNews['news'])) { ?>
                      <span><?= htmlspecialchars($valNews['news']); ?></span>
                    <?php } else { ?>
                      <span>Welcome to Crypto Global Expert</span>
                    <?php } ?>
                  </div>
              <div class="item col-lg-5 col-11  trade-bg-card" style="background: #222;
                        border-radius: 10px;
                        border: 2px solid #bbb6b6;
                        padding: 10px;
                        break-inside: avoid;
                    ">
                <div class="l_right">
                  <div class="l_meta">
                    <div class="metal">
                      <span style="font-size:11px;">User Name : <?= isset($userName) ? $userName : 'N/A'; ?></span>
                    </div>
                    <div class="metal">
                      <span style="font-size:11px;">User ID : <?= isset($userId) ? $userId : 'N/A'; ?></span>
                    </div>
                    <div class="metal">
                      <span style="font-size:11px;">Level :</span>

                      <?php
                      $levelNum = isset($rewardRank) && $rewardRank ? intval($rewardRank) : 0;

                      if ($levelNum <= 0) {
                        echo '<span class="level-output">Beginner</span>';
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
                    <div class="metal">
                      <span>Status:
                        <?php if ($topup_flag == 0): ?>
                          <span class="btn btn-sm btn-danger"
                            style="color:#fff; font-weight:bold;display: inline;">IN-Active</span>
                        <?php elseif ($topup_flag == 1): ?>
                          <span class="btn btn-sm btn-success"
                            style="color:#fff; font-weight:bold;display: inline;">ACTIVE</span>
                        <?php endif; ?>
                      </span>
                    </div>
                    <div class="metal">
                      <span style="font-size:11px;">Activation
                        Date: <?= isset($activation_date) ? $activation_date : 'N/A'; ?></span>
                    </div>
                  </div>
                </div>
              </div>

            </div>

            
              <div class="trade-box   trade-bg-card">
                <div class="trade-box-content">

                  <div class="trade-left">
                    <h3>🚀 Trade Now</h3>
                    <p>Start today & earn from live trades</p>
                  </div>

                  <div class="trade-right">
                    <a href="trade" class="trade-link">
                      <button class="trade-btn">
                        GO TRADE →
                      </button>
                    </a>
                  </div>

                </div>
              </div>
            <div class="income-box col" style="background: #0000008c !important; padding-bottom: 100px;">
                
                 <!-- Card 8 -->
              <div class="item  trade-bg-card">
                <div class="l_right">
                  <a href="totalincome" style="text-decoration:none;">
                    <div class="l_meta">
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#fff;font-size: 15px;font-weight: 600;">TOTAL EARNING</h3>
                        </span>
                      </div>
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#ffb30f;font-size: 15px;font-weight: 600;">
                            $ <?= isset($totalEarning) ? $totalEarning : '0.00'; ?>
                          </h3>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
              </div>

              <!-- Card 9 -->
              <div class="item trade-bg-card">
                <div class="l_right">
                  <a href="incomewallet" style="text-decoration:none;">
                    <div class="l_meta">
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#fff;font-size: 15px;font-weight: 600;">INCOME WALLET</h3>
                        </span>
                      </div>
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#ffb30f;font-size: 15px;font-weight: 600;">
                            $ <?= isset($incomeWallet) ? $incomeWallet : '0.00'; ?>
                          </h3>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
              </div>

              <!-- Card 10 -->
              <div class="item trade-bg-card">
                <div class="l_right">
                  <a href="fundncome" style="text-decoration:none;">
                    <div class="l_meta">
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#fff;font-size: 15px;font-weight: 600;">FUND WALLET</h3>
                        </span>
                      </div>
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#ffb30f;font-size: 15px;font-weight: 600;">
                            $ <?= isset($fundWallet) ? $fundWallet : '0.00'; ?>
                          </h3>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
              </div>

              <!-- Card 3 -->
              <div class="item trade-bg-card">
                <div class="l_right">
                  <a href="roiIncome" style="text-decoration:none;">
                    <div class="l_meta">
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#fff;font-size: 15px;font-weight: 600;">COMPOUNDING INCOME</h3>
                        </span>
                      </div>
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#ffb30f;font-size: 15px;font-weight: 600;">
                            $ <?= isset($roiIncome) ? $roiIncome : '0.00'; ?>
                          </h3>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
              </div>


              <!-- Continue with all other cards in the same pattern... -->

              <!-- Card 5 -->
              <div class="item trade-bg-card">
                <div class="l_right">
                  <a href="levelIncome" style="text-decoration:none;">
                    <div class="l_meta">
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#fff;font-size: 15px;font-weight: 600;">LEVEL INCOME</h3>
                        </span>
                      </div>
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#ffb30f;font-size: 15px;font-weight: 600;">
                            $ <?= isset($levelIncome) ? $levelIncome : '0.00'; ?>
                          </h3>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
              </div>

              <!-- Card 6 -->
              <div class="item trade-bg-card">
                <div class="l_right">
                  <a href="welcomeBonus" style="text-decoration:none;">
                    <div class="l_meta">
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#fff;font-size: 15px;font-weight: 600;">WELCOME BONUS</h3>
                        </span>
                      </div>
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#ffb30f;font-size: 15px;font-weight: 600;">
                            $ <?= isset($welcomeIncome) ? $welcomeIncome : '0.00'; ?>
                          </h3>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
              </div>

              <!-- Card 7 -->
              <div class="item trade-bg-card">
                <div class="l_right">
                  <a href="directIncome" style="text-decoration:none;">
                    <div class="l_meta">
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#fff;font-size: 15px;font-weight: 600;">REFERRAL INCOME</h3>
                        </span>
                      </div>
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#ffb30f;font-size: 15px;font-weight: 600;">
                            $ <?= isset($directIncome) ? $directIncome : '0.00'; ?> </h3>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
              <!-- Card 7 -->
              <div class="item trade-bg-card">
                <div class="l_right">
                  <a href="rewardIncome" style="text-decoration:none;">
                    <div class="l_meta">
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#fff;font-size: 15px;font-weight: 600;">CYCLE BONUS</h3>
                        </span>
                      </div>
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#ffb30f;font-size: 15px;font-weight: 600;">
                            $ <?= isset($totalCycle) ? $totalCycle : '0.00'; ?> </h3>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
              <div class="item trade-bg-card">
                <div class="l_right">
                  <a href="walletWithdraw" style="text-decoration:none;">
                    <div class="l_meta">
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#fff;font-size: 15px;font-weight: 600;">TOTAL WITHDRAWL</h3>
                        </span>
                      </div>
                      <div class="metal">
                        <span class="l_desc">
                          <h3 style="color:#ffb30f;font-size: 15px;font-weight: 600;">
                            $ <?= isset($totalWithdraw) ? $totalWithdraw : '0.00'; ?> </h3>
                        </span>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <button type="button" id="modalShow" data-toggle="modal" data-target="#addWebsiteDetails" style="display:none;"></button>

  <?php
  $queryConfig = mysqli_query($con, "SELECT dashboardImage,imageStatus FROM meddolic_config_misc_setting");
  $valConfig = mysqli_fetch_assoc($queryConfig);
  ?>

  <div class="modal fade" id="addWebsiteDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content custom-modal">

        <div class="modal-header custom-modal-header">
          <h5 class="modal-title" id="myModalLabel">
            <i class="fa fa-bullhorn"></i> Important Notification
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body text-center">
          <img src="../<?= htmlspecialchars($valConfig['dashboardImage']) ?>"
            class="img-fluid modal-image"
            alt="Dashboard Notice">
        </div>
      </div>
    </div>
  </div>
    <?php
  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }
  $showModal = false;
  if (!empty($valConfig['imageStatus']) && $valConfig['imageStatus'] == 1 && empty($_SESSION['dashboard_popup_shown'])) {
    $showModal = true;
    $_SESSION['dashboard_popup_shown'] = 1;
  }
  ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
  <script>
    function copyLink(referralId) {
      var link = $("#" + referralId).val();
      var tempInput = document.createElement("input");
      tempInput.style = "position: absolute; left: -1000px; top: -1000px";
      tempInput.value = link;
      document.body.appendChild(tempInput);
      tempInput.select();
      document.execCommand("copy");
      alert('Referral Link Copied Successfully');
    }

       function popMsg() {
      <?php if ($showModal) { ?>
        $('#modalShow').click();
      <?php } ?>
    }

    window.addEventListener('load', popMsg);
    var d = document.getElementById("Dashboard");
    if (d) {
      d.className += " active";
    }
  </script>
  <script>
    function copyLink(referralId) {
      var link = $("#" + referralId).val();
      var tempInput = document.createElement("input");
      tempInput.style = "position: absolute; left: -1000px; top: -1000px";
      tempInput.value = link;
      document.body.appendChild(tempInput);
      tempInput.select();
      document.execCommand("copy");
      alert('Referral Link Copied Successfully');
    }
  </script>
  <?php require_once('Include/FooterMenu.php'); ?>
  <?php require_once('Include/Footer.php'); ?>
</body>

</html>