<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">
<?php
$queryProfile = mysqli_query($con, "SELECT date_time,sponser_id,countryId,name,user_id,email_id,phone FROM meddolic_user_details WHERE user_id='$userId'");

$valProfile = mysqli_fetch_assoc($queryProfile);
$dateTime = $valProfile['date_time'];
$sponserId = $valProfile['sponser_id'];
$countryId = $valProfile['countryId'];
$name = $valProfile['name'];
$emailId = $valProfile['email_id'];
$phone = $valProfile['phone'];


?>

<body style="font-size: 12px;padding-top: 0">
  <div id="app" style="background: #333;">
    <div data-v-5a05e7201="" class="main">
      <div class="header" style="background:#212529;">
        <div class="goback" style="color: #fff!important">
          <span onclick="window.location.href=`Profile`" class="icon iconfont icon-fanhui" style=" font-size: 14px;">
          </span>
          <a href="Fund" style="color: #fff!important"></a>
        </div>
        <p style="color: #fff!important">Profile Update</p>
      </div>

      <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
        <div class="swiper-slide fdas">
          <div class="card job-post fgm" style="width: 100%">
            <div class="card-body hud" style="padding: 0.2rem 0.2rem;background: #333;">
              <div class="card-info">
                <div class="row">

                  <form action="userProfileAuthProcess" method="POST" role="FORM">
                    <div class="box">
                      <div role="form" class="form-element">
                        <div class="box-body">

                          <div class="form-group">
                            <label for="inputPassword4">Name *</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. John Doe"
                              value="<?= $userName ?>">
                            <input type="hidden" name="memberId" value="<?= $memberId ?>">
                          </div>
                          <div class="form-group">
                            <label for="inputAddress">Email Id *</label>
                            <input class="form-control" id="EmailID" name="emailId" placeholder="Email ID" type="email"
                              value="<?= htmlspecialchars($emailId) ?>" <?php if ($emailId != "") ?> />
                          </div>

                          <div class="form-group">
                            <label for="inputAddress2">Phone No</label>
                            <input type="number" name="phone" id="phone" class="form-control" required
                              placeholder="Enter Withdraw Amount" value="<?= htmlspecialchars($phone) ?>" <?php if ($phone != "") ?>>
                          </div>

                          <!-- <div class="row">
                  <div class="col-sm-7">
                      <div class="form-group">
                        <label for="bankname">Email Verification OTP *</label>
                        <input placeholder="Verification OTP Code" name="emailOtp" required="required" type="text" class="form-control">
                      </div>
                  </div>
            
                  <div class="col-sm-5">
                      <div class="form-group">
                        
                          <button style="margin-top:33px;padding:6px 20px 10px 20px; white-space: nowrap; color: #fff;background-color: #212529;border-color: #f6de05f2;" type="button" class="btn btn-info" id="emailBtn">
                              <div class="v-btn__content" onclick="profileUpdateOtp('<?= $userId ?>')">Send OTP <span id="count" style="visibility:hidden;">00 S</span></div>
                          </button>

                      </div>
                  </div>
              </div>
              </div> -->
                          <div class="box-footer" style="text-align: center;">
                            <div class="col-3 " style="display: contents;">
                              <button type="submit" name="profileUpdate" class="btn btn-block btn-primary"
                                style="color: #fff;background-color: #212529;border-color: #f6de05f2;">Update
                                Profile</button>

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
    </div>
  </div>
  </div>
  <?php require('Include/Footer.php'); ?>
</body>

</html>