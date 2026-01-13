<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">

<body style="font-size: 12px;padding-top: 0">
  <div id="app" style="background: #333;">
    <div data-v-5a05e7201="" class="main">
      <div class="header" style="background: #212529;">
        <div class="goback" style="color: #fff!important">
          <span onclick="window.location.href=`Profile`" class="icon iconfont icon-fanhui" style=" font-size: 14px;">
          </span>
          <a href="Fund" style="color: #fff!important"></a>
        </div>
        <p style="color: #fff!important">Wallet Address Add</p>
      </div>

      <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
        <div class="swiper-slide fdas">

          <div class="tab-pane" id="cryptoAddress">
            <div class="box">
              <div class="container-fluid" style="padding:0px;">
                <div class="swiper-slide fdas">
                  <div class="card job-post fgm col-12">
                    <div class="col-md-12 text-right mb-2">
                      <button type="button" class="btn btn-primary mb-10 mr-2 text-right" data-toggle="modal"
                        data-target="#addressModal"><i class="fa fa-plus"></i> Add Address</button>
                    </div>
                    <div class="box-header with-border">
                      <h4 class="box-title" style="font-weight: 600; font-size: 16px;">Wallet Address History
                      </h4>
                    </div>
                    <div class="card job-post fgm col-12">
                      <div class="card-body hud" style="padding: 10px !important;">
                        <div class="card-info">
                          <div class="table-responsive">
                            <table id="basicTable" class="table table-bordered table-custom table-hover ">
                              <thead>
                                <tr>
                                  <th>#</th>
                                  <th>Currency Name</th>
                                  <th>Wallet Address</th>
                                  <!--<th>Action</th>-->
                                </tr>
                              </thead>
                              <tbody>
                                <?php
                                $count = 0;
                                $queryWallet = mysqli_query($con, "SELECT a.payment_id,a.walletAddress,a.addDate,b.currencyName FROM meddolic_user_wallet_address_details a, meddolic_config_currency_list b WHERE a.member_id='$memberId' AND a.currency_id=b.currency_id AND a.status=1 ORDER BY a.addDate DESC");
                                while ($valWallet = mysqli_fetch_assoc($queryWallet)) {
                                  $count++; ?>
                                  <tr>
                                    <td><?= htmlspecialchars($count) ?></td>
                                    <td><?= htmlspecialchars($valWallet['currencyName']) ?></td>
                                    <td><?= htmlspecialchars($valWallet['walletAddress']) ?></td>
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
          <div id="addressModal" class="modal animated fadeInLeft custo-fadeInLeft" role="dialog">
            <div class="modal-dialog">
              <!-- Modal content-->
              <div class="modal-content" style="background-color: #333; color: #fff;">
                <div class="modal-header">
                  <h5 class="modal-title" style="color: #fff;">Add Wallet Address</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                      class="fa fa-time"></i></button>
                </div>
                <form action="userProfileAuthProcess" method="POST">
                  <div class="modal-body">
                    <div class="form-group">
                      <label class="control-label" for="inputSuccess" style="color: #fff;">Select Currency *
                      </label>
                      <select class="form-control" name="currencyId" required id="currencyId">
                        <option value=""> Select One </option>
                        <?php $queryCoin = mysqli_query($con, "SELECT * FROM meddolic_config_currency_list WHERE status=1 ORDER BY currencyName ASC");
                        while ($valCoin = mysqli_fetch_assoc($queryCoin)) { ?>
                          <option value="<?= $valCoin['currency_id'] ?>"> <?= $valCoin['currencyName'] ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label class="control-label" for="inputSuccess" style="color: #fff;">Wallet Address
                        *</label>
                      <input class="form-control" name="walletAddress" id="walletAddress" type="text" required
                        placeholder="Enter Wallet Address">
                      <input type="hidden" name="memberId" value="<?= $memberId ?>">
                    </div>
                    <!-- <div class="row">
              <div class="col-sm-7">
                  <div class="form-group">
                      <label for="bankname">Email Verification</label>
                      <input placeholder="Verification Code" name="emailOtp" required type="text" class="form-control">
                  </div>
              </div>
              <div class="col-sm-5">
                  <div class="form-group">
                      <button style="margin-top:33px;padding:6px 20px 10px 20px; white-space: nowrap ;" type="button" class="btn btn-info" id="emailBtn">
                          <div class="v-btn__content" onclick="addressVerifyOTP('<?= $userId ?>','<?= $emailId ?>')">Send OTP <span id="count" style="visibility:hidden;">00 S</span></div>
                      </button>  
                  </div>
              </div>
            </div>
        </div> -->
                    <div class="modal-footer md-button">
                      <button type="submit" class="btn btn-success" name="addWalletAddress">Save</button>
                      <button class="btn btn-danger" data-dismiss="modal"> Discard</button>
                    </div>
                </form>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
  <?php require('Include/Footer.php'); ?>
  <script>
    function deleteWalletAddress(paymentId) {
      if (paymentId != "") {
        if (confirm('Are you sure to Delete this Wallet Address?')) {
          $.ajax({
            type: "POST",
            url: 'ajaxCalls/deleteWalletAddressAjax',
            data: { paymentId: paymentId },
            cache: false,
            success: function (data) {
              // alert(data);
              if (data) {
                alert('Wallet Address Deleted Successfully');
                location.reload();
              }
            }
          });
        }
      }
    }
    var d = document.getElementById("userProfileAuth");
    d.className += " active";
  </script>
</body>

</html>