<!DOCTYPE html>
<html lang="en">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets/css/customtrade.css" rel="stylesheet" id="style">
<link href="assets/css/nft-style.css" rel="stylesheet" id="style">

</head>
<?php
$d = date("Y-m-d H:i:s");
$todayDate = date('Y-m-d');
// $query = mysqli_query($con, "SELECT summary_id, member_id, dailyIncome, status, packageId, packagePrice 
//                              FROM meddolic_user_cashback_income_summary 
//                              WHERE member_id='$memberId' AND status=1");

// while ($valIn = mysqli_fetch_assoc($query)) {
//   $summaryId = $valIn['summary_id'];
//   $memberId = $valIn['member_id'];
//   $dailyIncome = $valIn['dailyIncome'];
//   $status = $valIn['status'];
//   $packageId = $valIn['packageId'];
//   $packagePrice = $valIn['packagePrice'];
// }


$queryLast = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_cashback_income_details WHERE member_id='$memberId' AND DATE(date_time	)='$todayDate'");
$valLast = mysqli_fetch_array($queryLast);
// $hasTradedToday = $valLast[0] > 0;
$hasTradedToday =  0;
?>

<body class="body-scroll trade-page" data-page="index">


  <!-- Header -->
<header class="app-header">
  <div class="header-inner">
    <div class="goback" onclick="window.location.href='javascript:history.back()'">
      <span class="icon iconfont icon-fanhui"></span>
    </div>
    <p class="header-title">Trade</p>
  </div>
</header>


  <main class="h-100">
    <div class="content-wrapper">
      <div class="container-full">
        <section class="content">
          <div class="row mt-2">
            <div class="card crd0 w-100">
              <div class="card-body">
                <!-- Tabs -->
                <div class="tabs text-center">
                  <button class="tab-btn" onclick="showContent('today')">Today's</button>
                  <button class="tab-btn active" onclick="showContent('reserve')">Buy</button>
                  <button class="tab-btn" onclick="showContent('collected')">Sell</button>
                </div>

                <!-- today code start -->
                <div id="today" class="tab-content">
                  <!-- Add this inside your Today's tab content -->
                  <?php
                  $today = date('Y-m-d');
                  $todayTrades = mysqli_query($con, "
                      SELECT summary_id, incomeAmount, randomImageUrl, date_time 
                      FROM meddolic_user_cashback_income_details 
                      WHERE member_id = '$memberId' 
                        AND status = 1 
                        AND DATE(date_time) = '$today'
                      ORDER BY id DESC
                    ");
                  $queryGe = mysqli_query($con, "SELECT fundWallet FROM meddolic_user_details WHERE member_id='$memberId' AND account_status = 1");
                  $valGe = mysqli_fetch_assoc($queryGe);
                  $fundWallet = $valGe['fundWallet'];

                  if (mysqli_num_rows($todayTrades) > 0):
                    while ($trade = mysqli_fetch_assoc($todayTrades)):
                      $img = !empty($trade['randomImageUrl']) ? $trade['randomImageUrl'] : 'assets/logo.png';
                      $amount = number_format($trade['incomeAmount'], 2);
                      $dateTime = $trade['date_time'];
                      $orderNo = "CGE" . rand(1111111, 9999999);
                  ?>
                      <div class="draw-card">
                        <div class="draw-header">
                          <span class="draw-date">Date: <span><?= $dateTime ?></span></span>
                          <span class="status-won">Won</span>
                        </div>
                        <div class="draw-body">
                          <div class="draw-info">
                            <strong>Order No. : <?= $orderNo ?></strong>
                            <div class="draw-user">
                              <img src="<?= $img ?>" alt="Avatar" class="avatar" />
                              <div>
                                <div class="draw-id"><?= $userId ?></div>
                                <div class="draw-price">Trade Profit:<span>$ <?= $amount ?></span></div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    <?php
                    endwhile;
                  else:
                    ?>
                    <div class="text-center">
                      <img src="assets/img/nodata.png" alt="No Data" style="max-width: 200px; opacity: 0.5;">
                      <p class="mt-3" style="color: #888;">No trades sold today.</p>
                    </div>
                  <?php endif; ?>

                </div>
                <!-- today code end -->


                <!-- buy code start -->
                <div id="reserve" class="tab-content active">
                  <!--  -->
                  <?php
                  $imageDirectory = 'assets/nftimages/';
                  $images = array_diff(scandir($imageDirectory), array('..', '.'));
                  $randomImage = $images[array_rand($images)];
                  $randomImageUrl = $imageDirectory . $randomImage;

                  $query = mysqli_query($con, "SELECT a.netPackagePrice , b.returnRoi , a.packageId, a.summary_id, a.member_id,a.dueDate FROM meddolic_user_cashback_income_summary a , meddolic_config_package_list b WHERE a.member_id='$memberId' AND a.packageId = b.packageId AND a.status=1 ORDER BY a.summary_id ASC");

                  $tradeData = [];
                  $dueDate = [];
                  $totalIncome = 0;
                  $fundWallet = 0;

                  while ($valIn = mysqli_fetch_assoc($query)) {
                    $tradeData[] = [
                      'summary_id'    => $valIn['summary_id'],
                      'member_id'     => $valIn['member_id'],
                      'returnRoi'   => $valIn['returnRoi'],
                      'packageId'     => $valIn['packageId'],
                      'netPackagePrice'  => $valIn['netPackagePrice']
                    ];
                    $netPackagePrice = $valIn['netPackagePrice'];
                    $returnRoi = $valIn['returnRoi'];
                    $dueDate [] = $valIn['dueDate'];
                    $fundWallet += $valIn['netPackagePrice'];
                    $totalIncome += $netPackagePrice * $returnRoi / 100;
                  }
                    $newDueDate=$dueDate[0];
                  if (!empty($tradeData)):
                    $jsonData = htmlspecialchars(json_encode($tradeData), ENT_QUOTES, 'UTF-8');
                  ?>
                    <!-- Single NFT Card for All Trades -->
                    <div class="nft-card">
                      <div class="nft-image" style="padding:6px; background:#0b0b0b; border-radius:12px;">
                        <div class="tradingview-widget-container">
                          <div class="tradingview-widget-container__widget"></div>
                          <script type="text/javascript"
                            src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js"
                            async>
                            {
                              "autosize": true,
                              "symbol": "BINANCE:BTCUSDT",
                              "interval": "15",
                              "timezone": "Asia/Kolkata",
                              "theme": "dark",
                              "style": "1",
                              "locale": "en",
                              "backgroundColor": "#0b0b0b",
                              "gridColor": "rgba(255,255,255,0.05)",
                              "hide_top_toolbar": true,
                              "hide_legend": true,
                              "allow_symbol_change": false,
                              "save_image": false,
                              "calendar": false,
                              "studies": ["MACD@tv-basicstudies"],
                              "support_host": "https://www.tradingview.com"
                            }
                          </script>
                        </div>
                      </div>
                      <div class="nft-info px-2 py-1">
                        <div class="d-flex justify-content-between small">
                          <div>Total Trade Amount</div>
                          <div>$ <?= number_format($fundWallet, 2) ?></div>
                        </div>
                      </div>
                      <div class="nft-footer text-center">
                        <?php if ($hasTradedToday || $totalIncome == 0 || $newDueDate > $d ): ?>
                          <button class="nft-bid-btn disabled" disabled>
                            Trade Locked <span id="trade-timer" class="countdown-text"></span>
                          </button>
                        <?php else: ?>
                          <button class="nft-bid-btn" onclick="submitBulkTrade(this)"
                            data-trades='<?= $jsonData ?>'
                            data-image="<?= $randomImageUrl ?>"
                            data-memberId=" <?= number_format($memberId) ?>"
                            data-fundWallet=" <?= number_format($fundWallet, 2) ?>"
                            data-total="<?= $totalIncome ?>">Trade All</button>
                        <?php endif; ?>
                      </div>
                    </div>
                  <?php else: ?>
                    <div class="text-center ">
                      <img src="assets/img/nodata.png" alt="No Data" style="max-width: 200px; opacity: 0.5;">
                      <p class="mt-3" style="color: #888;">No trades available to buy.</p>
                    </div>
                  <?php endif; ?>
                </div>
                 <!-- sell code start -->
              <div id="collected" class="tab-content">
                <?php
                // Get all eligible trades for selling
                            $sellCheckQuery = mysqli_query($con, "
                SELECT d.randomImageUrl, s.summary_id, s.packageId, s.packagePrice, s.dailyIncome 
                FROM meddolic_user_cashback_income_details d
                INNER JOIN meddolic_user_cashback_income_summary s 
                  ON d.summary_id = s.summary_id
                WHERE d.member_id = '$memberId' AND d.status = 0 AND CAST(d.date_time AS date)='$todayDate'
              ");

                $totalIncome = 0;
                $imageList = [];
                $summaryIdList = [];
                $packageId = '';
                $packagePrice = '';

                if (mysqli_num_rows($sellCheckQuery) > 0):
                  while ($row = mysqli_fetch_assoc($sellCheckQuery)) {
                    $totalIncome += $row['dailyIncome'];
                    $summaryIdList[] = $row['summary_id'];
                    $imageList[] = $row['randomImageUrl'];
                    $packageId = $row['packageId'];
                    $packagePrice = $row['packagePrice'];
                  }

                  // Use first available image or fallback
                  $img = !empty($imageList[0]) ? $imageList[0] : 'assets/logo.png';

                  // Convert array of summary_ids to comma-separated string (for backend if needed)
                  $summaryIds = implode(',', $summaryIdList);

                  // $queryIncome = mysqli_query($con, "SELECT a.startPackage,a.endPackage,a.returnRoi,a.packageId ,b.fundWallet FROM meddolic_config_package_type  a, meddolic_user_details b WHERE a.startPackage <= b.fundWallet AND a.endPackage >= b.fundWallet AND b.member_id = $memberId");
                  // $valIncome = mysqli_fetch_assoc($queryIncome);
                  // $startPackage = $valIncome['startPackage'];
                  // $endPackage = $valIncome['endPackage'];
                  // $returnRoi = $valIncome['returnRoi'];
                  // $packageId = $valIncome['packageId'];
                  // $fundWallet = $valIncome['fundWallet'];
                  // $totalIncome = $fundWallet * $returnRoi / 100;

                  $query = mysqli_query($con, "SELECT a.netPackagePrice , b.returnRoi , a.packageId, a.summary_id, a.member_id FROM meddolic_user_cashback_income_summary a , meddolic_config_package_list b WHERE a.member_id='$memberId' AND a.packageId = b.packageId AND a.dueDate<='$d' AND a.status=1 ORDER BY a.summary_id ASC");

                  $tradeData = [];
                  $totalIncome = 0;
                  $fundWallet = 0;

                  while ($valIn = mysqli_fetch_assoc($query)) {
                    $tradeData[] = [
                      'summary_id'    => $valIn['summary_id'],
                      'member_id'     => $valIn['member_id'],
                      'returnRoi'   => $valIn['returnRoi'],
                      'packageId'     => $valIn['packageId'],
                      'netPackagePrice'  => $valIn['netPackagePrice']
                    ];
                    $netPackagePrice = $valIn['netPackagePrice'];
                    $returnRoi = $valIn['returnRoi'];
                    $fundWallet += $valIn['netPackagePrice'];
                    $totalIncome += $netPackagePrice * $returnRoi / 100;
                  }
                ?>
                  <div class="nft-card">
                    <div class="nft-image" style="padding:6px; background:#0b0b0b; border-radius:12px;">
                        <div class="tradingview-widget-container">
                          <div class="tradingview-widget-container__widget"></div>
                          <script type="text/javascript"
                            src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js"
                            async>
                            {
                              "autosize": true,
                              "symbol": "BINANCE:BTCUSDT",
                              "interval": "15",
                              "timezone": "Asia/Kolkata",
                              "theme": "dark",
                              "style": "1",
                              "locale": "en",
                              "backgroundColor": "#0b0b0b",
                              "gridColor": "rgba(255,255,255,0.05)",
                              "hide_top_toolbar": true,
                              "hide_legend": true,
                              "allow_symbol_change": false,
                              "save_image": false,
                              "calendar": false,
                              "studies": ["MACD@tv-basicstudies"],
                              "support_host": "https://www.tradingview.com"
                            }
                          </script>
                        </div>
                      </div>
                    <div class="nft-info px-2 py-1">
                      <div class="d-flex justify-content-between small">
                        <div>Sell Now</div>
                      </div>
                    </div>
                    <div class="nft-footer text-center">
                      <button class="nft-sell-btn"
                        onclick="submitSellAll(<?= $memberId ?>, 1, <?= $totalIncome ?>, 1, <?= $fundWallet ?>)">
                        Sell All
                      </button>
                    </div>
                  </div>
                <?php else: ?>
                  <div class="text-center">
                    <img src="assets/img/nodata.png" alt="No Data" style="max-width: 200px; opacity: 0.5;">
                    <p class="mt-3" style="color: #888;">No Data found.</p>
                  </div>
                <?php endif; ?>
              </div>
              <!-- sell code end -->
              </div>
              
              

              <!-- buy code end -->




             



            </div>
          </div>
      </div>
      </section>
    </div>
    </div>
  </main>

  <!-- Add this in <head> or before your custom JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    /* Reduce SweetAlert2 success icon size and title scaling */
    .swal2-icon.swal2-success {
      width: 64px !important;
      height: 64px !important;
      font-size: 28px !important;
      line-height: 64px !important;
      transform: scale(0.85);
      transform-origin: center center;
    }

    .swal2-success .swal2-icon-content {
      font-size: 28px !important;
    }

    .swal2-icon.swal2-success .swal2-success-circular-line-left,
    .swal2-icon.swal2-success .swal2-success-line-tip,
    .swal2-icon.swal2-success .swal2-success-line-long,
    .swal2-icon.swal2-success .swal2-success-ring {
      transform: scale(0.85) !important;
      transform-origin: center center !important;
    }

    /* Slightly reduce title size so emojis/titles don't appear too large */
    .swal2-title {
      font-size: 18px !important;
    }
  </style>

  <script>
    function showContent(id) {
      document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
      document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
      document.getElementById(id).classList.add('active');
      document.querySelector(`.tab-btn[onclick="showContent('${id}')"]`).classList.add('active');
    }

    // buy function start
    // ⏳ Countdown until midnight if trade already done
    <?php if ($hasTradedToday): ?>

      function updateCountdown() {
        const now = new Date();
        const midnight = new Date();
        midnight.setHours(24, 0, 0, 0); // Set to next midnight
        const diff = midnight - now;

        if (diff <= 0) {
          document.getElementById('trade-timer').innerText = " (00:00:00)";
          return;
        }

        const hours = String(Math.floor(diff / (1000 * 60 * 60))).padStart(2, '0');
        const minutes = String(Math.floor((diff / (1000 * 60)) % 60)).padStart(2, '0');
        const seconds = String(Math.floor((diff / 1000) % 60)).padStart(2, '0');

        document.getElementById('trade-timer').innerText = ` (${hours}:${minutes}:${seconds})`;
      }

      updateCountdown(); // Initial call
      setInterval(updateCountdown, 1000); // Update every second
    <?php endif; ?>

    // function submitBulkTrade(btn) {
    //   const trades = JSON.parse(btn.getAttribute('data-trades'));
    //   const randomImageUrl = btn.getAttribute('data-image');
    //   const totalIncome = btn.getAttribute('data-total');

    //   Swal.fire({
    //     title: 'Confirm Trade All?',
    //     text: `Total Trade Income: $${parseFloat(totalIncome).toFixed(2)}`,
    //     icon: 'question',
    //     showCancelButton: true,
    //     confirmButtonColor: '#0aa8a7',
    //     cancelButtonColor: '#333333',
    //     background: '#000',
    //     color: '#fff',
    //     confirmButtonText: 'Yes, Trade Now!'
    //   }).then((result) => {
    //     if (result.isConfirmed) {
    //       fetch('buyTrade.php', {
    //           method: 'POST',
    //           headers: {
    //             'Content-Type': 'application/x-www-form-urlencoded',
    //           },
    //           body: `trades=${encodeURIComponent(JSON.stringify(trades))}&randomImageUrl=${randomImageUrl}`
    //         })
    //         .then(response => response.text())
    //         .then(result => {
    //           Swal.fire({
    //             title: 'Success!',
    //             text: result,
    //             icon: 'success',
    //             background: '#000',
    //             color: '#fff',
    //             confirmButtonColor: '#0aa8a7'
    //           }).then(() => {
    //             location.reload();
    //           });
    //         })
    //         .catch(error => {
    //           Swal.fire({
    //             title: 'Error!',
    //             text: 'Something went wrong.',
    //             icon: 'error',
    //             background: '#000',
    //             color: '#fff',
    //             confirmButtonColor: '#0aa8a7'
    //           });
    //         });
    //     }
    //   });
    // }

    function submitBulkTrade(btn) {
      const trades = JSON.parse(btn.getAttribute('data-trades'));
      const randomImageUrl = btn.getAttribute('data-image');
      const fundWallet = btn.getAttribute('data-fundWallet');
      const memberId = btn.getAttribute('data-memberId');
      const totalIncome = btn.getAttribute('data-total');

      // 🔹 Step 1: Stylish Purple Neon Preloader
      Swal.fire({
        title: 'Processing Trade...',
        html: `
  <style>
    /* 🌌 Neon rotating ring animation */
    .neon-loader {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      border: 4px solid rgba(187, 0, 255, 0.1);
      border-top: 4px solid #bb00ff;
      animation: spin 1s linear infinite, glow 1.5s ease-in-out infinite alternate;
      box-shadow: 0 0 20px rgba(187, 0, 255, 0.5);
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    @keyframes glow {
      from { box-shadow: 0 0 15px #bb00ff, 0 0 30px #bb00ff; }
      to { box-shadow: 0 0 35px #ff00ff, 0 0 60px #ff00ff; }
    }

    /* ✨ Text animation */
    .fade-in {
      animation: fadeIn 1.5s ease-in-out infinite alternate;
    }

    @keyframes fadeIn {
      0% { opacity: 0.6; transform: translateY(2px); }
      100% { opacity: 1; transform: translateY(-2px); }
    }

    /* 🌈 Animated background gradient */
    .swal2-popup {
      background: radial-gradient(circle at center, #0a0014, #1a0024, #0a0014);
      background-size: 300% 300%;
      animation: gradientShift 8s ease infinite;
      border: 1px solid rgba(187, 0, 255, 0.3);
      box-shadow: 0 0 40px rgba(187, 0, 255, 0.3);
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .swal2-title {
      color: #fff !important;
      font-family: 'Poppins', sans-serif;
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 0 0 10px #bb00ff;
    }

    .swal2-html-container {
      font-family: 'Poppins', sans-serif;
      color: #e0b3ff;
    }
  </style>

  <div class="d-flex flex-column justify-content-center align-items-center" style="height:160px;">
    <div class="neon-loader"></div>
    <p class=" fade-in" style="color:#e0b3ff; font-weight:600;">
      Total Trade Amount: $${fundWallet}
    </p>
  </div>
  `,
        showConfirmButton: false,
        allowOutsideClick: false,
        color: '#fff',
      });

      // 🔹 Step 2: Wait 8 seconds then show confirmation
      setTimeout(() => {
        Swal.fire({
          title: 'Confirm Trade All?',
          html: `<p style="font-size:16px;">Total Trade Amount: <strong style="color:#bb00ff;">$${fundWallet}</strong></p>`,
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#bb00ff',
          cancelButtonColor: '#444',
          background: 'linear-gradient(135deg, #1a0022, #2b0040, #0d0015)',
          color: '#fff',
          confirmButtonText: '💹 Yes, Trade Now!',
          cancelButtonText: 'Cancel',
          customClass: {
            popup: 'shadow-lg rounded-4'
          }
        }).then((result) => {
          if (result.isConfirmed) {
            // ✅ Step 3: Show Success Message
            Swal.fire({
              title: '🎉 Congratulations!',
              text: 'Your trade has been successfully submitted!',
              icon: 'success',
              background: 'linear-gradient(135deg, #1b0030, #33004d, #0d0018)',
              color: '#fff',
              showConfirmButton: false,
              timer: 2000,
              timerProgressBar: true
            });

            // 🔹 Step 4: Process trade in background
            fetch('buyTrade.php', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `trades=${encodeURIComponent(JSON.stringify(trades))}&randomImageUrl=${randomImageUrl}&memberId=${memberId}`
              })
              .then(response => response.text())
              .then(result => {
                setTimeout(() => location.reload(), 2200);
              })
              .catch(error => {
                Swal.fire({
                  title: '❌ Error!',
                  text: 'Something went wrong while processing your trade.',
                  icon: 'error',
                  background: 'linear-gradient(135deg, #330000, #440000, #220000)',
                  color: '#fff',
                  confirmButtonColor: '#ff4d4d'
                });
              });
          }
        });
      }, 8000); // ⏳ 8-second delay before confirmation
    }

    // buy function end

    // bulk sell function start
    function submitSellAll(memberId, summaryIds, totalIncome, packageId, packagePrice) {
      // 🔹 Step 1: Show pre-loader before confirm dialog
      Swal.fire({
        title: 'Please Wait...',
        html: `
      <style>
        .neon-loader {
          width: 70px;
          height: 70px;
          border-radius: 50%;
          border: 4px solid rgba(255, 0, 255, 0.1);
          border-top: 4px solid #bb00ff;
          animation: spin 1s linear infinite, glow 1.5s ease-in-out infinite alternate;
          box-shadow: 0 0 20px rgba(187, 0, 255, 0.5);
        }

        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }

        @keyframes glow {
          from { box-shadow: 0 0 10px #bb00ff, 0 0 20px #bb00ff; }
          to { box-shadow: 0 0 25px #ff00ff, 0 0 50px #ff00ff; }
        }

        .swal2-popup {
          background: #000;
          color: #fff;
          border: 1px solid #bb00ff;
          box-shadow: 0 0 25px rgba(187,0,255,0.3);
        }

        .loader-container {
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          height: 120px;
        }

        .loader-text {
          margin-top: 15px;
          color: #bb00ff;
          font-weight: 600;
          font-size: 15px;
          animation: blink 1.2s infinite;
        }

        @keyframes blink {
          0%, 100% { opacity: 0.6; }
          50% { opacity: 1; }
        }
      </style>

      <div class="loader-container">
        <div class="neon-loader"></div>
        <div class="loader-text">Matching Orders...</div>
      </div>
    `,
        showConfirmButton: false,
        allowOutsideClick: false,
      });

      // 🔹 Step 2: After short delay, show confirm dialog
      setTimeout(() => {
        Swal.fire({
          title: 'Match Found',
          text: "Confirm Sell All?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#bb00ff',
          cancelButtonColor: '#333333',
          background: '#000',
          color: '#fff',
          confirmButtonText: 'Yes, Sell All!',
          customClass: {
            popup: 'swal-popup-responsive'
          }
        }).then((result) => {
          if (result.isConfirmed) {
            // 🔹 Step 3: Show loader while selling
            Swal.fire({
              title: 'Processing...',
              html: `
            <div class="loader-container">
              <div class="neon-loader"></div>
              <div class="loader-text">Selling all trades...</div>
            </div>
          `,
              showConfirmButton: false,
              allowOutsideClick: false,
              background: '#000',
              color: '#fff'
            });

            // 🔹 Step 4: Fetch request to backend
            fetch('sellTrade.php', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `member_id=${memberId}&summary_id=${summaryIds}&dailyIncome=${totalIncome}&packageId=${packageId}&packagePrice=${packagePrice}&bulk=1`
              })
              .then(response => response.text())
              .then(result => {
                Swal.fire({
                  title: 'Success!',
                  text: result,
                  icon: 'success',
                  background: '#000',
                  color: '#fff',
                  confirmButtonColor: '#bb00ff',
                  showConfirmButton: false,
                  timer: 1800,
                  timerProgressBar: true
                });

                setTimeout(() => location.reload(), 3000);
              })
              .catch(error => {
                Swal.fire({
                  title: 'Error!',
                  text: 'Something went wrong.',
                  icon: 'error',
                  background: '#000',
                  color: '#fff',
                  confirmButtonColor: '#bb00ff'
                });
              });
          }
        });
      }, 3000);
    }



    // bulk sell function end
    // function submitSellAll(memberId, summaryIds, totalIncome, packageId, packagePrice) {
    //   Swal.fire({
    //     title: 'Confirm Sell All',
    //     text: "Are you sure you want to sell all eligible trades?",
    //     icon: 'warning',
    //     showCancelButton: true,
    //     confirmButtonColor: '#0aa8a7',
    //     cancelButtonColor: '#333333',
    //     background: '#000',
    //     color: '#fff',
    //     confirmButtonText: 'Yes, Sell All!',
    //     customClass: {
    //       popup: 'swal-popup-responsive'
    //     }
    //   }).then((result) => {
    //     if (result.isConfirmed) {
    //       fetch('sellTrade.php', {
    //           method: 'POST',
    //           headers: {
    //             'Content-Type': 'application/x-www-form-urlencoded'
    //           },
    //           body: `member_id=${memberId}&summary_id=${summaryIds}&dailyIncome=${totalIncome}&packageId=${packageId}&packagePrice=${packagePrice}&bulk=1`
    //         })
    //         .then(response => response.text())
    //         .then(result => {
    //           Swal.fire({
    //             title: 'Success!',
    //             text: result,
    //             icon: 'success',
    //             background: '#000',
    //             color: '#fff',
    //             confirmButtonColor: '#0aa8a7',
    //             customClass: {
    //               popup: 'swal-popup-responsive'
    //             }
    //           }).then(() => {
    //             location.reload(); // 🔁 RELOAD after successful bulk sell
    //           });
    //         })
    //         .catch(error => {
    //           Swal.fire({
    //             title: 'Error!',
    //             text: 'Something went wrong.',
    //             icon: 'error',
    //             background: '#000',
    //             color: '#fff',
    //             confirmButtonColor: '#0aa8a7',
    //             customClass: {
    //               popup: 'swal-popup-responsive'
    //             }
    //           });
    //         });
    //     }
    //   });
    // }
    // // bulk sell function end
  </script>

  <?php require('Include/Footer.php'); ?>
</body>

</html>