<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<?php include("login-check.php"); ?>
<?php include('include/head.php');
include('include/menu.php');
include('include/header.php'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12 ">
            <div class="iq-card">
                <div class="iq-card-header d-flex justify-content-between">
                </div>
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="card">
                            <div class="header">
                                <h2>Principal Withdraw Request</h2>
                            </div>
                            <div class="body">
                                <div class="table-responsive">
                                    <table class="table table-hover js-basic-example dataTable table-custom mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>UserId</th>
                                                <th>Name </th>
                                                <th>Date</th>
                                                <th>Withdraw Amount</th>
                                                <th>OrderId</th>
                                                <th>Currency Type</th>
                                                <th>Wallet Address</th>
                                                <th>Withdraw Status</th>
                                                <th>Remark</th>
                                                <th>Action Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $count = 0;
                                            $queryWithdraw = mysqli_query($con, "SELECT a.*,b.name,b.user_id,c.walletAddress,d.currencyName FROM meddolic_user_principal_invest_withdraw a, meddolic_user_details b, meddolic_user_wallet_address_details c, meddolic_config_currency_list d WHERE a.released=0 AND a.memberId=b.member_id AND a.walletId=c.payment_id AND c.currency_id=d.currency_id ORDER BY a.withdrawalDate DESC");

                                            while ($valWithdraw = mysqli_fetch_assoc($queryWithdraw)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= $count ?></td>
                                                    <td><?= $valWithdraw['user_id'] ?></td>
                                                    <td><?= $valWithdraw['name'] ?></td>
                                                    <td class="text-left"><?= $valWithdraw['date_time'] ?></td>
                                                    <td class="text-danger font-weight-bold"> <?= $valWithdraw['amount'] ?>
                                                    </td>
                                                    <td><?= $valWithdraw['orderId'] ?></td>
                                                    <td><?= $valWithdraw['currencyName'] ?></td>
                                                    <td><?= $valWithdraw['walletAddress'] ?></td>
                                                    <td><?php if ($valWithdraw['released'] == 0)
                                                        echo "Processing";
                                                    else if ($valWithdraw['released'] == 1)
                                                        echo "Released";
                                                    else if ($valWithdraw['released'] == 2)
                                                        echo "Rejected"; ?>
                                                    </td>
                                                    <td><?= $valWithdraw['remarks'] ?></td>
                                                    <td><?= $valWithdraw['paymentDate'] ?></td>
                                                    <td><?php if ($valWithdraw['released'] == 0) { ?>
                                                            <a href="principalWithdrawRequestAccept?WalletId=<?= $valWithdraw['id'] ?>"
                                                                class="btn btn-primary btn-xs"
                                                                onclick="return confirm('Are You Sure to Accept?');"><span>Accept</span></a>&nbsp;<a
                                                                data-id="<?= $valWithdraw['id'] ?>" data-toggle="modal"
                                                                data-target="#withdrawRquestCancel"
                                                                data-whatever="<?= $valWithdraw['id'] ?>" href="#"
                                                                class="btn btn-danger btn-xs"> Reject </a> <?php } ?>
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
</div>
<div class="modal fade" id="withdrawRquestCancel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="cancelDash">
                <!-- Content goes in here -->
            </div>
        </div>
    </div>
</div>
<?php include('include/footer.php'); ?>
<script>
    $('#withdrawRquestCancel').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget) // Button that triggered the modal
        var recipient = button.data('whatever') // Extract info from data-* attributes
        var modal = $(this);
        var id = recipient;
        $.ajax({
            type: "POST",
            url: "ajax_calls/pricipalWithdrawCancelAjax",
            data: { id: id },
            cache: false,
            success: function (data) {
                console.log(data);
                modal.find('.cancelDash').html(data);
            },
            error: function (err) {
                console.log(err);
            }
        });
    })
    var d = document.getElementById("Withdraw");
    d.className += " active";
    var d = document.getElementById("principalWithdrawRequest");
    d.className += " active";
</script>
</body>

</html>