<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">

<body style="font-size: 12px;padding-top: 0">
    <div id="app" style="background: #0d6efd;">
        <div data-v-5a05e7201="" class="main">
            <div class="header" style="background: #0d6efd;">
                <div class="goback" style="color: #fff!important"><span onclick="window.location.href=`FinancialReport.php`" class="icon iconfont icon-fanhui" style="
            font-size: 14px;">
                    </span><a href="FinancialReport" style="color: #fff!important"></a></div>
                <p style="color: #fff!important">Withdrawal Details</p>
            </div>

            <div class="container-fluid" style="margin-top:10px;">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm">
                        <div class="card-body hud">
                            <div class="card-info">
                                <div class="table-responsive">
                                    <table id="basicTable" class="table table-bordered table-custom table-hover ">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>UserId</th>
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
                                            $queryWithdraw = mysqli_query($con, "SELECT a.*,b.user_id,c.walletAddress,d.currencyName FROM meddolic_user_wallet_withdrawal_crypto a, meddolic_user_details b, meddolic_user_wallet_address_details c, meddolic_config_currency_list d WHERE a.member_id='$memberId' AND a.member_id=b.member_id AND a.paymentId=c.payment_id AND c.currency_id=d.currency_id  ORDER BY a.date_time DESC");
                                            while ($valWithdraw = mysqli_fetch_assoc($queryWithdraw)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($count) ?></td>
                                                    <td><?= htmlspecialchars($valWithdraw['user_id'] )?></td>
                                                    <td><span class='badge badge-danger'><?= htmlspecialchars($valWithdraw['amount']) ?> $</span></td>
                                                    <td><span class='badge badge-danger'><?= htmlspecialchars($valWithdraw['withdrawCharge']) ?> $</span></td>
                                                    <td><span class='badge badge-success'><?= htmlspecialchars($valWithdraw['netAmount']) ?> $</span></td>
                                                    <td><?= htmlspecialchars($valWithdraw['orderid']) ?></td>
                                                    <td><?= htmlspecialchars($valWithdraw['currencyName']) ?></td>
                                                    <td><?= htmlspecialchars($valWithdraw['walletAddress']) ?></td>
                                                    <td><i class="fa fa-clock-o"></i> <?= date("d-m-Y H:i:s", strtotime($valWithdraw['date_time'])) ?></td>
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
    <?php require('Include/Footer.php'); ?>
</body>

</html>