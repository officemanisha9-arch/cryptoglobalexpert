<!DOCTYPE html>
<html>

<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php');
?>
<style>
  #qrcode {
    margin: 0rem auto;
  }
</style>
</head>

<body style="background-color: #1d1d1d;"><!-- navbar -->
  <div class="navbar-box" style=" background: #212529;">
    <div class="navbar-back" onclick="javascript:history.go(-1)"><img src="assets\images\back.png" alt=""
        class="navbar-ico" /></div>
    <h1 class="navbar-title">Invite friends</h1>
  </div><!-- content -->
  <div class="poster-content">
    <div class="top-poster"><!--<img src="/assets/img/topimg1.png" alt="" style="width:100%" class="mimg">--></div>
    <div class="poster-ques">
      <div class="poster-link"><img src="assets\images\100209.gif" style="width:100%">
        <p style="max-width: 100%;font-size: 14px;padding-top: 11px;font-weight: 600;color: #3f3c3c;">Crypto Global Expert USER ID
          : </p>
        <p style="max-width: 100%;font-size: 14px;padding-top: 6px;font-weight: 600;color: #3f3c3c;"><?= $userId ?></p>

      </div>
      <!--<h3><span>Invitation Commission Ratio</span></h3>--><!--<div class="vinrank">--><!--  <h5>--><!--<img src="/assets/img/v1.png" alt="" class="vrankico">--><!--    Level 1 Invitation--><!--  </h5>--><!--  <p class="ping">Get a 27% commission</p>--><!--</div>--><!--<div class="vinrank">--><!--  <h5>--><!--<img src="/assets/img/v2.png" alt="" class="vrankico">--><!--    Level 2 Invitation--><!--  </h5>--><!--  <p class="ping">Get a 2% commission</p>--><!--</div>--><!--<div class="vinrank">--><!--  <h5>--><!--<img src="/assets/img/v3.png" alt="" class="vrankico">--><!--    Level 3 Invitation--><!--  </h5>--><!--  <p class="ping">Get a 1% commission</p>--><!--</div>-->
    </div>
    <div class="poster-chat">
      <!-- <div class="chatbox1"></div> -->
      <div style="">
        <div class="poster-link">
          <h4>WELCOME TO Crypto Global Expert</h4>
          <br>

        </div>
        <p style="font-size: 10px;">Crypto Global Expert is the World’s Most Unique unilevel Team
          Business System that allows you to earn more that happens in
          your organization forever! It is based on the worlDC-famous
          Mobius Loop and Solidity Development Technology, which is
          the most successful unilevel Team Business Program in the
          history! This is not all, the Mobius Loop ensures you always
          follow your inviter and your team always follows you! <br>
          Crypto Global Expert is a team unilevel system that helps you earn from
          the upline and the downline both so you can start earning with
          various platform after registering. The platform is designed in
          a way making it transparent, fully automated, and can't be
          manipulated. There is no middleman and you immediately
          receive all your money to put towards any purpose you choose.Crypto Global Expert is a safe and secure platform of
          trading using our
          streamlined process.
        </p>

      </div>
      <div style="height:3px;background:#1fb25a;margin-bottom: 8px;margin: 0 -0.45rem 8px -0.45rem;"></div>
      <div class="row">
        <div class="col-lg-12 col-xs-12">
          <div class="form-group" align="center"
            style="font-size: 18px;font-weight: 600;background-color: #fff;color: #fff;">
            <label style="color:#000000;">Referral URL</label>
            <input id="referralCone" type="hidden" readonly
              value="http://tradeorbit.world/authUserRegister?affiliateCode=<?= $userId ?>">
            <a style="display: inline-block;margin-top: 1px;font-weight: bold;padding: 3px 8px;border-radius: 5px;"
              href="javascript:void(0)" onclick="copyLink()" class="btn btn-sm btn-success waves-effect">
              <i class="fa fa-copy"></i>
              <span>Copy </span>
            </a>

          </div>
        </div>
      </div>
      <div style="height:3px;background:#1fb25a;margin-bottom: 8px;margin: 0 -0.45rem 8px -0.45rem;"></div>
      <div id="qrcode"></div>
    </div>
  </div>

  <?php require('Include/Footer.php'); ?>

  <script>
    function copyLink() {
      var link = $("#referralCone").val();
      var tempInput = document.createElement("input");
      tempInput.style = "position: absolute; left: -1000px; top: -1000px";
      tempInput.value = link;
      document.body.appendChild(tempInput);
      tempInput.select();
      document.execCommand("copy");
      alert('Referral Link Copied Successfully');
    }
  </script>
</body>

</html>