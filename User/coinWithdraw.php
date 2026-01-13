<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">
<link href="assets\css\new.css" rel="stylesheet">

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
        <p style="color: #fff!important"> Coin Withdraw</p>
      </div>

      <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
        <div class="swiper-slide fdas">
          <div class="card job-post fgm col-12 col-sm-12">
            <div class="card-body hud" style="padding: 0.2rem 0.2rem;    background: #333;">
              <div class="card-info">
                <div class="row">

                  <form action="coinWithdrawProcess" method="POST" role="FORM">
                    <div class="box">
                      <div role="form" class="form-element">
                        <div class="box-body">
                          <div class="form-group">
                            <label for="inputEmail4">User Id *</label>
                            <input type="text" name="user_id" class="form-control" placeholder="e.g. john12345" readonly
                              value="<?= $userId ?>">
                            <input type="hidden" name="memberId" value="<?= $memberId ?>">
                          </div>
                          <div class="form-group">
                            <label for="inputPassword4">Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" readonly
                              value="<?= $userName ?>">
                          </div>
                          <div class="form-group">
                            <label for="inputAddress"> Coin Wallet *</label>
                            <input type="text" class="form-control" value="<?= $holdTokenWallet ?>" readonly>
                          </div>
                          <div class="form-group">
                            <label>Select Wallet * </label>
                            <select class="form-control" name="paymentId" required id="paymentId"
                              style="border: 1px solid #ffb30f;">
                              <option value="">Select Withdrawl In</option>
                              <?php $queryWallet = mysqli_query($con, "SELECT a.payment_id,a.walletAddress,b.currencyName FROM meddolic_user_wallet_address_details a, meddolic_config_currency_list b WHERE a.member_id='$memberId' AND a.currency_id=b.currency_id AND a.status=1 ORDER BY a.addDate DESC");
                              while ($valWallet = mysqli_fetch_assoc($queryWallet)) { ?>
                                <option value="<?= $valWallet['payment_id'] ?>"> <?= $valWallet['currencyName'] ?> [
                                  <?= $valWallet['walletAddress'] ?> ]
                                </option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="form-group">
                            <label>Withdrawal Amount </label>
                            <input type="number" name="withdrawAmount" id="withdrawAmount" class="form-control"
                              placeholder=" Withdraw Amount" required="">
                          </div>
                          <div class="form-group">
                            <label>Transaction Password *</label>
                            <input type="password" name="trnPassword" class="form-control"
                              placeholder="e.g. Transaction Password" required="">
                          </div>
                          <div class="box-footer" style="text-align: center;">
                            <div class="col-3 " style="display: contents;">
                              <button type="submit" name="walletWithdraw" class="btn btn-block"
                                style="color: #fff;background-color: #212529;border-color: #ffb30f;">Withdraw</button>
                              <!-- <button  class="btn btn-block " style="margin-top: 15px;"><a href="principalWithdrawal.php" style="text-decoration:none;color: #fff;"> Principal Withdraw</a></button> -->
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="container-fluid">
        <div class="swiper-slide fdas">
          <div class="card job-post fgm col-12">
            <div class="card-body hud" style="padding:5px;">
              <div class="card-info">
                <div class="table-responsive">
                  <table id="basicTable" class="table table-bordered table-custom table-hover ">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>UserId</th>
                        <th>Name </th>
                        <th>Withdraw Amount</th>
                        <th>Charge</th>
                        <th>Net Amount</th>
                        <th>OrderId</th>
                        <th>Currency</th>
                        <th>Wallet Address</th>
                        <th>Date</th>
                        <th>Withdraw Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $count = 0;
                      $queryWithdraw = mysqli_query($con, "SELECT a.*,b.user_id,b.name,c.walletAddress,d.currencyName FROM meddolic_user_wallet_withdrawal_crypto a, meddolic_user_details b, meddolic_user_wallet_address_details c, meddolic_config_currency_list d WHERE a.member_id='$memberId' AND a.member_id=b.member_id AND a.paymentId=c.payment_id AND c.currency_id=d.currency_id AND a.status=2  ORDER BY a.date_time DESC");
                      while ($valWithdraw = mysqli_fetch_assoc($queryWithdraw)) {
                        $count++; ?>
                        <tr>
                          <td><?= htmlspecialchars($count) ?></td>
                          <td><?= htmlspecialchars($valWithdraw['user_id']) ?></td>
                          <td><?= htmlspecialchars($valWithdraw['name']) ?></td>
                          <td><span class='badge badge-danger'>
                              <?= htmlspecialchars($valWithdraw['amount']) ?> $</span></td>
                          <td><span class='badge badge-danger'>
                              <?= htmlspecialchars($valWithdraw['withdrawCharge']) ?></span></td>
                          <td><span class='badge badge-success'>
                              <?= htmlspecialchars($valWithdraw['netAmount']) ?> $</span></td>
                          <td><?= htmlspecialchars($valWithdraw['orderid']) ?></td>
                          <td><?= htmlspecialchars($valWithdraw['currencyName']) ?></td>
                          <td><?= htmlspecialchars($valWithdraw['walletAddress']) ?></td>

                          <td><i class="fa fa-clock-o"></i>
                            <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valWithdraw['date_time']))) ?></td>
                          <td>
                            <?php if (htmlspecialchars($valWithdraw['released']) == 0)
                              echo "<span class='badge badge-primary'>PENDING</span>";
                            else if (htmlspecialchars($valWithdraw['released']) == 1)
                              echo "<span class='badge badge-success'>RELEASED</span>";
                            else if (htmlspecialchars($valWithdraw['released']) == 2)
                              echo "<span class='badge badge-danger'>PROCESSING</span>";
                            else if (htmlspecialchars($valWithdraw['released']) == 3)
                              echo "<span class='badge badge-danger'>REJECTED</span>"; ?>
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
    <?php
    require('Include/Footer.php');
    require_once('Include/FooterMenu.php'); ?>

  </div>



</body>

</html>