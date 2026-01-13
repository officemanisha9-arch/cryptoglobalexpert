<!DOCTYPE html>
<html lang="en">
<?php include("login-check.php"); ?>
<?php include('include/head.php');
include('include/menu.php');
include('include/header.php'); ?>
<?php
$user_id1 = "";
if ($_GET) {
  if ($_GET['user_id']) {
    $user_id1 = $_GET['user_id'];
    $query = "SELECT count(*) from meddolic_user_details WHERE user_id='$user_id1'";
    $result = mysqli_query($con, $query);
    $val = mysqli_fetch_array($result);
    if ($val[0] == 0) { ?>
      <script>
        alert("Invalid User Id");
      </script>
      <?php
      $user_id1 = $_SESSION['admin_user_id'];
    }
  }
  if ($_GET['withdrawStatus']) {
    $withdrawStatus = $_GET['withdrawStatus'];
  }
  if ($_GET['from_date']) {
    $show_date = $_GET['from_date'];
    $cal_date = date("Y-m-d", strtotime($show_date));
  }
  if ($_GET['to_date']) {
    $show_date1 = $_GET['to_date'];
    $cal_date1 = date("Y-m-d", strtotime($show_date1));
  }
} else {
  $show_date = date("d-m-Y");
  $show_date1 = date("d-m-Y");
  $cal_date = date("Y-m-d");
  $cal_date1 = date("Y-m-d");
} ?>
<div class="container-fluid">
  <div class="row">
    <div class="col-sm-12 ">
      <div class="iq-card">
        <div class="iq-card-header d-flex justify-content-between">
        </div>
        <div class="iq-card-body">
          <form>
            <div class="form-row">
              <div class="col-2">
                <input class="form-control" type="text" placeholder="Enter User ID" name="user_id"
                  value="<?= $user_id1 ?>">
              </div>
              <div class="col-2">
                <select class="form-control" name="withdrawStatus">
                  <option value=""> Select One </option>
                  <option value="0" <?php if ($withdrawStatus == 0)
                    echo 'selected'; ?>> Pending </option>
                  <option value="1" <?php if ($withdrawStatus == 1)
                    echo 'selected'; ?>> Released </option>
                  <option value="2" <?php if ($withdrawStatus == 2)
                    echo 'selected'; ?>> Processing </option>
                  <option value="3" <?php if ($withdrawStatus == 3)
                    echo 'selected'; ?>> Rejected </option>
                </select>
              </div>
              <div class="col-2">
                <input type="text" name="from_date" id="from_date" class="form-control" placeholder="e.g. From Date"
                  required value="<?= $show_date ?>" readonly>
              </div>
              <div class="col-2">
                <input type="text" name="to_date" id="to_date" class="form-control" placeholder="e.g. To Date" required
                  value="<?= $show_date1 ?>" readonly>
              </div>
              <div class="col-2">
                <input class="btn btn-primary" type="submit" value="Search">
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="col-sm-12">
      <div class="iq-card">
        <div class="iq-card-header d-flex justify-content-between">
          <div class="iq-header-title">
            <h4 class="card-title">Wallet Withdraw Status</h4>
          </div>
        </div>
        <div class="iq-card-body">
          <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered" style="font-size: 13px;">
              <thead>
                <tr>
                  <th>#</th>
                  <th>UserId</th>
                  <th>Name</th>
                  <th>Date</th>
                  <th>Gross Amount</th>
                   <th>Charge</th>
                      <th>Net Amount</th> -->
                  <th>OrderId</th>
                  <th>Currency Type</th>
                  <th>Wallet Address</th>
                  <th>Withdraw Status</th>
                  <th>Action Date</th>
                  <th>Remark</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $queryIn = mysqli_query($con, "SELECT member_id FROM meddolic_user_details WHERE user_id='$user_id1'");
                $valIn = mysqli_fetch_assoc($queryIn);
                $member_id1 = $valIn[0];

                $query = "";
                if ($user_id1 != "") {
                  $query = $query . " AND a.member_id='$member_id1'";
                }
                if ($withdrawStatus != "") {
                  $query = $query . " AND a.released='$withdrawStatus'";
                }
                $count = 0;
                $queryWithdraw = mysqli_query($con, "SELECT a.*,b.name,b.user_id,c.walletAddress,d.currencyName FROM meddolic_user_wallet_withdrawal_crypto a, meddolic_user_details b, meddolic_user_wallet_address_details c, meddolic_config_currency_list d WHERE CAST(a.date_time AS date) BETWEEN '$cal_date' AND '$cal_date1' AND a.paymentId=c.payment_id AND c.currency_id=d.currency_id AND a.member_id=b.member_id " . $query . " AND a.status=1 ORDER BY a.date_time DESC");
                while ($valWithdraw = mysqli_fetch_assoc($queryWithdraw)) {
                  $count++; ?>
                  <tr>
                    <td><?= htmlspecialchars_decode($count, ENT_QUOTES); ?></td>

                    <td><?= htmlspecialchars_decode($valWithdraw['user_id'], ENT_QUOTES); ?></td>

                    <td><?= htmlspecialchars_decode($valWithdraw['name'], ENT_QUOTES); ?></td>

                    <td class="text-left">
                      <?= htmlspecialchars_decode($valWithdraw['date_time'], ENT_QUOTES); ?>
                    </td>

                    <td><?= htmlspecialchars_decode($valWithdraw['amount'], ENT_QUOTES); ?></td>
                    <td><?= htmlspecialchars_decode($valWithdraw['withdrawCharge'], ENT_QUOTES); ?></td>
                    <td><?= htmlspecialchars_decode($valWithdraw['netAmount'], ENT_QUOTES); ?></td>

                    <td><?= htmlspecialchars_decode($valWithdraw['orderid'], ENT_QUOTES); ?></td>

                    <td><?= htmlspecialchars_decode($valWithdraw['currencyName'], ENT_QUOTES); ?></td>

                    <td><?= htmlspecialchars_decode($valWithdraw['walletAddress'], ENT_QUOTES); ?></td>

                    <td>
                      <?php
                      if ($valWithdraw['released'] == 0)
                        echo "<span class='badge badge-primary'>PENDING</span>";
                      else if ($valWithdraw['released'] == 1)
                        echo "<span class='badge badge-success'>RELEASED</span>";
                      else if ($valWithdraw['released'] == 2)
                        echo "<span class='badge badge-warning'>PROCESSING</span>";
                      else if ($valWithdraw['released'] == 3)
                        echo "<span class='badge badge-danger'>REJECTED</span>";
                      ?>
                    </td>

                    <td><?= htmlspecialchars_decode($valWithdraw['payment_date'], ENT_QUOTES); ?></td>

                    <td><?= htmlspecialchars_decode($valWithdraw['remarks'], ENT_QUOTES); ?></td>

                    <td>
                      <?php if ($valWithdraw['released'] == 0) { ?>
                        <a data-id="<?= htmlspecialchars_decode($valWithdraw['id'], ENT_QUOTES); ?>" data-toggle="modal"
                          data-target="#cryptoRemark"
                          data-whatever="<?= htmlspecialchars_decode($valWithdraw['id'], ENT_QUOTES); ?>"
                          href="javascript:void(0)" class="btn btn-primary btn-xs">
                          Add
                        </a>
                      <?php } else if ($valWithdraw['released'] == 2) { ?>
                          <a data-id="<?= htmlspecialchars_decode($valWithdraw['id'], ENT_QUOTES); ?>" data-toggle="modal"
                            data-target="#cryptoRemark"
                            data-whatever="<?= htmlspecialchars_decode($valWithdraw['id'], ENT_QUOTES); ?>"
                            href="javascript:void(0)" class="btn btn-primary btn-xs">
                            Edit
                          </a>
                      <?php } ?>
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
<div class="modal fade" id="cryptoRemark" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
  aria-hidden="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="cryptoRemarkDash">
        <!-- Content goes in here -->
      </div>
    </div>
  </div>
</div>
<?php include('include/footer.php'); ?>
<script>
  $('#cryptoRemark').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var recipient = button.data('whatever') // Extract info from data-* attributes
    var modal = $(this);
    var id = recipient;
    var userId = '<?= $userId ?>';
    var withdrawStatus = '<?= $withdrawStatus ?>';
    var fromDate = '<?= $show_date ?>';
    var toDate = '<?= $show_date1 ?>';
    $.ajax({
      type: "POST",
      url: "ajax_calls/cryptoRemarkAjax",
      data: { id: id, withdrawStatus: withdrawStatus, fromDate: fromDate, toDate: toDate, userId: userId },
      cache: false,
      success: function (data) {
        console.log(data);
        modal.find('.cryptoRemarkDash').html(data);
      },
      error: function (err) {
        console.log(err);
      }
    });
  })
  var d = document.getElementById("payout");
  d.className += " active";
  var d = document.getElementById("walletWithdrawStatus");
  d.className += " active";
</script>
</body>

</html>