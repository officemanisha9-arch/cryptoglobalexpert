<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php');

$querytokenRate = mysqli_query($con, "SELECT tokenRate FROM meddolic_config_misc_setting ");
$valquerytokenRate = mysqli_fetch_assoc($querytokenRate);
$tokenRate = $valquerytokenRate['tokenRate'];
?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">

<body style="font-size: 12px;padding-top: 0">
  <div id="app" style="background: #333;">
    <div data-v-5a05e7201="" class="main">
      <div class="header" style="background: #212529;">
        <div class="goback" style="color: #fff!important">
          <span onclick="window.location.href=`javascript:history.back()`" class="icon iconfont icon-fanhui" style=" font-size: 14px;">
          </span>
          <a href="Fund" style="color: #fff!important"></a>
        </div>
        <p style="color: #fff!important">Income Wallet to Fund Wallet</p>
      </div>

      <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
        <div class="swiper-slide fdas">
          <div class="card job-post fgm col-12 col-sm-12">
            <div class="card-body hud" style="padding: 0.2rem 0.2rem; background: #333;">
              <div class="card-info">
                <div class="row">
                  <div class="col-xl-6 col-lg-12">
                    <form class="theme-form" action="mainToFundProcess" method="post">
                      <div class="form-group">
                        <label>User ID:</label>
                        <input type="text" name="sponser_id" id="sponser_id" class="form-control" placeholder="e.g. xxxxxxxxxx"
                          required value="<?= $userId ?>" readonly>
                      </div>
                      <div class="form-group">
                        <label>Name:</label>
                        <input type="text" id="sponser_name" class="form-control" placeholder="e.g. John Doe" disabled=""
                          value="<?= $userName ?>">
                      </div>
                      <div class="form-group">
                        <label>Income Wallet:</label>
                        <input type="text" class="form-control" name="incomeWallet" value="<?= $incomeWallet ?>" readonly>
                      </div>
                      <div class="form-group">
                        <label>Purchase Wallet:</label>
                        <input type="text" id="current_wallet" name="fundWallet" class="form-control" readonly
                          value="<?= $fundWallet ?>">
                      </div>
                      <div class="form-group">
                        <label>Amount To Transfer:</label>
                        <input type="number" id="amount" name="amount" class="form-control" placeholder="e.g. Transfer Amount"
                          onkeypress="return onlynum(event)" required>
                      </div>
                      <div class="form-group">
                        <label>Transaction Password:</label>
                        <input type="password" name="trnPassword" class="form-control" placeholder="e.g. Transaction Password"
                          required>
                      </div>
                      <button class="btn btn-primary w-100" name="fundTransfer">Transfer</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="">
        <div class="swiper-slide fdas">
          <div class="card job-post fgm col-12">
            <div class="card-body hud" style="padding:5px;">
              <div class="card-info">
                <div class="table-responsive">
                  <table id="basicTable" class="table table-bordered table-custom table-hover ">
                    <thead class="table-light text-center">
                      <tr>
                        <th>#</th>
                        <th>UserId</th>
                        <th>Name</th>
                        <th>Transfer Amount</th>
                        <th>Transfer Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $count = 0;
                      $queryTransfer = mysqli_query($con, "SELECT a.transferAmount,a.transferDate,a.incomeWallet,a.fundWallet,b.user_id,b.name FROM meddolic_user_income_wallet_transfer a, meddolic_user_details b WHERE a.memberId='$memberId' AND a.memberId=b.member_id ORDER BY a.transferDate DESC");
                      while ($valTransfer = mysqli_fetch_assoc($queryTransfer)) {
                        $count++; ?>
                        <tr>
                          <td><?= $count ?></td>
                          <td><?= $valTransfer['user_id'] ?></td>
                          <td><?= $valTransfer['name'] ?></td>
                          <td>
                            <span class="badge bg-success" style="font-size:1rem;">
                              <i class="fa fa-usd"></i> <?= $valTransfer['transferAmount'] ?>
                            </span>
                          </td>
                          <td><i class="fa fa-clock-o"></i> <?= date("d-m-Y H:i:s", strtotime($valTransfer['transferDate'])) ?>
                          </td>
                        </tr>
                      <?php } ?>

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php require('Include/Footer.php'); ?>
  <script>
    function cancelFundRequest(orderId, tempId) {
      if (tempId != "") {
        if (confirm('Are you sure to Cancel this Add Fund Request?')) {
          $.ajax({
            type: "POST",
            url: 'ajaxCalls/cancelFundRequestAjax',
            data: {
              tempId: tempId,
              orderId: orderId
            },
            cache: false,
            success: function(data) {
              // alert(data);
              if (data) {
                alert('Add Fund Request Cancel Successfully');
                location.reload();
              }
            }
          });
        }
      }
    }

    function showAddressQR(paymentId) {
      var showDiv = document.getElementById("paymentDetails");
      if (paymentId != "") {
        $.ajax({
          type: "POST",
          url: 'ajaxCalls/fetchPaymentDetails',
          data: {
            paymentId: paymentId
          },
          cache: false,
          success: function(data) {
            showDiv.style.display = "block";
            if (data) {
              $('#paymentDetails').html(data);
            }
          }
        });
      } else {
        showDiv.style.display = "none";
      }
    }
  </script>
  <script>
    document.getElementById('requestFund').addEventListener('input', function() {
      let requestFund = document.getElementById('requestFund').value;
      let tokenRate = document.getElementById('tokenRate').value;

      if (requestFund && tokenRate) {
        document.getElementById('requiredusdt').value = requestFund * tokenRate;
      } else {
        document.getElementById('requiredusdt').value = "";
      }
    });
  </script>

</body>

</html>