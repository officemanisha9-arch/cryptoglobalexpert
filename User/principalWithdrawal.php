<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php');
$query = mysqli_query($con, "SELECT SUM(investAmount) FROM meddolic_user_cashback_income_summary WHERE memberId='$memberId' AND investStatus");
$valInvest = mysqli_fetch_array($query);
if ($valInvest[0] != "") {
  $totalInvest = $valInvest[0];
} else {
  $totalInvest = 0;
} ?>
<link href="assets\css\new.css" rel="stylesheet">
<link href="assets\css\customAcctRecord.css" rel="stylesheet">

<body style="font-size: 12px;padding-top: 0">
  <div id="app" style="background: #333;">
    <div data-v-5a05e7201="" class="main">
      <div class="header" style="background:#212529;">
        <div class="goback" style="color: #fff!important">
          <span onclick="window.location.href=`myAssets.php`" class="icon iconfont icon-fanhui" style=" font-size: 14px;">
          </span>
          <a href="Fund" style="color: #fff!important"></a>
        </div>
        <p style="color: #fff!important">Principal Withdraw</p>
      </div>

      <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
        <div class="swiper-slide fdas">
          <div class="card job-post fgm">
            <div class="card-body hud" style="padding: 0.2rem 0.2rem;     background: #333;color: #fff;">
              <div class="card-info">
                <div class="row">

                  <form action="principalWithdrawProcess" method="POST" role="FORM">
                    <div class="box">
                      <div role="form" class="form-element">
                        <div class="box-body">
                          <div class="form-group">
                            <label>UserId </label>
                            <label for="inputEmail4">User Id *</label>
                            <input type="text" name="user_id" class="form-control" placeholder="e.g. john12345" readonly value="<?= $userId ?>">
                            <input type="hidden" name="memberId" value="<?= $memberId ?>">
                          </div>
                          <div class="form-group">
                            <label for="inputPassword4">Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" readonly value="<?= $userName ?>">
                          </div>
                          <div class="form-group">
                            <label for="inputAddress">Principal Amount *</label>
                            <input type="text" name="amount" class="form-control" value="<?= $totalInvest ?>" readonly>
                          </div>

                          <div class="form-group">
                            <label for="inputAddress">Withdrawl In *</label>
                            <select class="form-control" name="paymentId" required id="paymentId">
                              <option value="">Select Withdrawl In</option>
                              <?php $queryWallet = mysqli_query($con, "SELECT a.payment_id,a.walletAddress,b.currencyName FROM meddolic_user_wallet_address_details a, meddolic_config_currency_list b WHERE a.member_id='$memberId' AND a.currency_id=b.currency_id AND a.status=1 ORDER BY a.addDate DESC");
                              while ($valWallet = mysqli_fetch_assoc($queryWallet)) { ?>
                                <option value="<?= $valWallet['payment_id'] ?>"> <?= $valWallet['currencyName'] ?> [ <?= $valWallet['walletAddress'] ?> ] </option>
                              <?php } ?>
                            </select>
                          </div>
                          <!-- <div class="form-group">
                  <label>Transaction Password *</label>
                  <input type="password" name="trnPassword" class="form-control" placeholder="e.g. Transaction Password" required >
                </div>
               -->
                          <div class="box-footer" style="text-align: center;">
                            <div class="col-3 " style="display: contents;">
                              <button type="submit" name="principalWithdraw" class="btn btn-block btn-primary" style="color: #fff;background-color: #212529;border-color: #FFB30F;">Withdraw</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="container-fluid" style="padding:0px !important;">
              <div class="swiper-slide fdas">
                <div class="card job-post fgm">
                  <div class="card-body hud" style="padding:10px">
                    <div class="card-info">
                      <div class="table-responsive">
                        <table id="basicTable1" class="table table-bordered table-custom table-hover ">
                          <thead>
                            <tr>
                              <th>#</th>
                              <th>UserId</th>
                              <th>Amount</th>
                              <th>OrderId</th>
                              <th>Action Date</th>
                              <th>Withdraw Status</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $count = 0;
                            $queryWithdraw = mysqli_query($con, "SELECT a.*,b.user_id FROM meddolic_user_principal_invest_withdraw a, meddolic_user_details b WHERE a.memberId='$memberId' AND a.memberId=b.member_id  ORDER BY a.dateTime DESC");
                            while ($valWithdraw = mysqli_fetch_assoc($queryWithdraw)) {
                              $count++; ?>
                              <tr>
                                <td><?= htmlspecialchars($count )?></td>
                                <td><?= htmlspecialchars($valWithdraw['user_id']) ?></td>
                                <td><span class='badge badge-danger'><?= htmlspecialchars($valWithdraw['amount']) ?> </span></td>

                                <td><?= htmlspecialchars($valWithdraw['orderId']) ?></td>

                                <td><i class="fa fa-clock-o"></i> <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valWithdraw['dateTime']))) ?></td>
                                <td><?php if (htmlspecialchars($valWithdraw['released']) == 0) echo "<span class='badge badge-primary'>PROCESSING</span>";
                                    else if (htmlspecialchars($valWithdraw['released']) == 1) echo "<span class='badge badge-success'>RELEASED</span>";
                                    else if (htmlspecialchars($valWithdraw['released']) == 2) echo "<span class='badge badge-danger'>REJECTED</span>";
                                    else if (htmlspecialchars($valWithdraw['released']) == 3) echo "<span class='badge badge-danger'>PENDING</span>";
                                    else if (htmlspecialchars($valWithdraw['released']) == 4) echo "<span class='badge badge-warning'>PROCESSING</span>"; ?></td>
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
      </div>
    </div>
  </div>


  </div>
  </div>
  <?php require('Include/Footer.php'); ?>
</body>

</html>