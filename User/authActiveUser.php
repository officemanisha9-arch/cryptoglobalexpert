<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php');

?>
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
        <p style="color: #fff!important">Activation</p>
      </div>

      <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
        <div class="swiper-slide fdas">
          <div class="card job-post fgm col-12 col-sm-12">
            <div class="card-body hud" style="padding: 0.2rem 0.2rem;    background: #333;">
              <div class="card-info">
                <div class="row">

                  <form action="authActiveUserProcess" method="POST" role="FORM">
                    <div class="box">
                      <div role="form" class="form-element">
                        <div class="box-body">
                          <div class="form-group">
                            <label for="inputEmail4">User Id *</label>
                            <input type="text" name="sponser_id" id="sponser_id" class="form-control"
                              placeholder="e.g.john12345" onblur="sponser_valid(this.value)" value="<?= $userId ?>" readonly>
                            <input type="hidden" name="loginMemberId" value="<?= $memberId ?>">
                          </div>
                          <div class="form-group">
                            <label for="inputPassword4">Name *</label>
                            <input type="text" id="sponser_name" class="form-control" placeholder="e.g. John Doe" value="<?= $userName ?>"
                              readonly>
                          </div>
                          <div class="form-group">
                            <label for="inputAddress">Fund Wallet *</label>
                            <input type="text" class="form-control" name="fundWallet" value="<?= $fundWallet ?>"
                              readonly>
                          </div>
                          <div class="form-group">
                            <label for="inputName">Select Package *</label>
                            <select class="form-control" required name="packageId">
                              <option value=""> Select Package </option>
                              <?php $queryPackage = mysqli_query($con, "SELECT * FROM meddolic_config_package_list WHERE packageStatus=1  ORDER BY packageId ASC");
                              while ($valPackage = mysqli_fetch_assoc($queryPackage)) { ?>
                                <option value="<?= $valPackage['packageId'] ?>" data-price="<?= $valPackage['packagePrice'] ?>">
                                  [ $<?= $valPackage['startPackage'] ?> - $<?= $valPackage['endPackage'] ?> ]
                                </option>

                              <?php } ?>
                            </select>
                          </div>

                          <div class="form-group">
                            <label for="invetsAmount">Invets Amount * </label>
                            <input type="number" name="invetsAmount" id="invetsAmount" class="form-control" placeholder="Enter Invets Amount">



                          </div>


                          <div class="box-footer" style="text-align: center;">
                            <div class="col-3 " style="display: contents;">
                              <button type="submit" name="startInvest" class="btn btn-block"
                                style="color: #fff;background-color: #212529;border-color: #ffb30f;">Submit</button>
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
                        <th>User Id</th>
                        <th>Name</th>
                        <th>Package Amount</th>
                        <th>Purchase Date</th>
                        <th>Purchase By</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $count = 0;
                      $queryActive = mysqli_query($con, "SELECT a.investPrice ,a.date_time,b.user_id,b.name,c.user_id AS activerId,c.name AS activerName from meddolic_user_activation_details a, meddolic_user_details b, meddolic_user_details c WHERE (a.activate_by='$memberId' OR a.member_id='$memberId') AND a.member_id=b.member_id AND a.activate_by=c.member_id ORDER BY a.date_time DESC");
                      while ($valActive = mysqli_fetch_assoc($queryActive)) {
                        $count++; ?>
                        <tr>
                          <td><?= $count ?></td>
                          <td><?= htmlspecialchars($valActive['user_id']) ?></td>
                          <td><?= htmlspecialchars($valActive['name']) ?></td>
                          <td><span class='badge badge-success'>$ <?= htmlspecialchars($valActive['investPrice']) ?> </span></td>
                          <td><i class="fa fa-clock-o"></i>
                            <?= date("d-m-Y H:i:d", strtotime(htmlspecialchars($valActive['date_time']))); ?> </td>
                          <td><?= htmlspecialchars($valActive['activerName']) . " (User ID:" . htmlspecialchars($valActive['activerId']) . ")"; ?></td>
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
  <?php require_once('Include/FooterMenu.php'); ?>
  <?php require_once('Include/Footer.php'); ?>


</body>

</html>