<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php');

?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">

<body style="font-size: 12px;padding-top: 0">
  <div id="app" style="background: #333;">
    <div data-v-5a05e7201="" class="main">
      <div class="header" style="background: #212529;">
        <div class="goback" style="color: #fff!important">
          <span onclick="window.location.href=`Dashboard`" class="icon iconfont icon-fanhui" style=" font-size: 14px;">
          </span>
          <a href="Fund" style="color: #fff!important"></a>
        </div>
        <p style="color: #fff!important">Fund Request</p>
      </div>

      <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
        <div class="swiper-slide fdas">
          <div class="card job-post fgm col-12 col-sm-12">
            <div class="card-body hud" style="padding: 0.2rem 0.2rem; background: #333;">
              <div class="card-info">
                <div class="row">
                  <div class="col-xl-6 col-lg-12">
                    <form action="fundRequestBack" method="post" enctype="multipart/form-data" role="form">
                      <div class="box">
                        <div role="form" class="form-element">
                          <div class="box-body">
                            <div class="form-group">
                              <label>UserId </label>
                              <input type="text" name="user_id" class="form-control" placeholder="e.g. john12345"
                                readonly value="<?= $userId ?>">
                              <input type="hidden" name="loginMemberId" value="<?= $memberId ?>">
                            </div>
                            <div class="form-group">
                              <label>Name </label>
                              <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" readonly
                                value="<?= $userName ?>">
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
                              <label>Deposit Amount * </label>
                              <input type="number" name="invetsAmount" id="invetsAmount" class="form-control"
                                placeholder="e.g. Fund Need" required onkeypress="return onlynum(event)">
                            </div>

                            <div class="form-group">
                              <label>Payment Mode * </label>
                              <select class="form-control" name="payment_id" required
                                onchange="showAddressQR(this.value)">
                                <option value=""> Select One </option>
                                <?php $queryMode = mysqli_query($con, "SELECT * FROM meddolic_config_payment_details WHERE status=1 ORDER BY payment_id ASC");
                                while ($valMode = mysqli_fetch_assoc($queryMode)) { ?>
                                  <option value="<?= $valMode['payment_id'] ?>"> <?= $valMode['paymentName'] ?> </option>
                                <?php } ?>
                              </select>
                              <div class="col-12" id="paymentDetails" style="display: none;"></div>
                            </div>




                            <div class="box-footer" style="display: inline-b;">
                              <div class="col-3 offset-4" style="text-align:center">
                                <button type="submit" name="addFundNow" class="btn btn-block btn-success"
                                  style="color: #fff;background-color:  #212529; padding: 6px 6px;border-color: #f6de05f2;">Submit</button>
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
      <div class="">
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


</body>

</html>