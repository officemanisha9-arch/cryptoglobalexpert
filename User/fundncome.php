<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">
<?php $queryReferral = mysqli_query($con, "SELECT SUM(referralIncome) FROM meddolic_user_sponsor_income WHERE memberId='$memberId' AND releaseStatus=1 ");
$valReferral = mysqli_fetch_array($queryReferral);
$referralIncome = $valReferral[0]; ?>

<body style="font-size: 12px;padding-top: 0">
    <div id="app" style="background: #333;">
        <div data-v-5a05e7201="" class="main">
            <div class="header" style="background: #212529;">
                <div class="goback" style="color: #fff!important"><span onclick="window.location.href=`javascript:history.back()`"
                        class="icon iconfont icon-fanhui" style="
            font-size: 14px;">
                    </span><a href="FinancialReport" style="color: #fff!important"></a></div>
                <p style="color: #fff!important">Fund Wallet History</p>
                <!-- <p style="color: #fff!important">Total Income -:
                    </p> -->
            </div>

            <!-- COMBINED COMPOUNDING INCOME & DEPOSIT HISTORY FOR LAST 10 DAYS -->
            <div class="container-fluid" style="margin-top:10px;">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm col-12">
                        <div class="card-header" style="background: #212529; color: #fff; padding: 10px;">
                            <h5 style="margin: 0;">Daily Compounding Income (Last 10 Days)</h5>
                        </div>
                        <div class="card-body hud" style="padding:5px; background: #b1b3b5;">
                            <div class="card-info">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-custom table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th>Amount</th>
                                                <th>Details</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $count = 0;
                                            $tenDaysAgo = date('Y-m-d', strtotime('-10 days'));
                                            
                                            // Fetch Compounding Income
                                            $queryCompounding = mysqli_query($con, "SELECT DATE(date_time) as income_date, SUM(incomeAmount) as total_income, status, 'Compounding' as type FROM meddolic_user_cashback_income_details WHERE member_id='$memberId' AND DATE(date_time) >= '$tenDaysAgo' GROUP BY DATE(date_time), status ORDER BY date_time DESC");
                                            
                                            // Fetch Deposits
                                            $queryDeposit = mysqli_query($con, "SELECT a.date_time as income_date, a.investPrice as total_income, a.status, 'Deposit' as type, a.packageId, b.user_id as sponsor_id, b.name as sponsor_name FROM meddolic_user_activation_details a LEFT JOIN meddolic_user_details b ON a.sponser_id = b.member_id WHERE a.member_id='$memberId' AND DATE(a.date_time) >= '$tenDaysAgo' ORDER BY a.date_time DESC");
                                            
                                            // Combine results
                                            $allRecords = array();
                                            
                                            while ($row = mysqli_fetch_assoc($queryCompounding)) {
                                                $allRecords[] = $row;
                                            }
                                            
                                            while ($row = mysqli_fetch_assoc($queryDeposit)) {
                                                $allRecords[] = $row;
                                            }
                                            
                                            // Sort by date descending
                                            usort($allRecords, function($a, $b) {
                                                return strtotime($b['income_date']) - strtotime($a['income_date']);
                                            });
                                            
                                            // Display records
                                            foreach ($allRecords as $record) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= $count ?></td>
                                                    <td><i class="fa fa-calendar"></i> <?= date("d-m-Y", strtotime($record['income_date'])); ?></td>
                                                    <td>
                                                        <?php if ($record['type'] === 'Compounding') { ?>
                                                            <span class="badge badge-info">Compounding</span>
                                                        <?php } else { ?>
                                                            <span class="badge badge-warning">Deposit</span>
                                                        <?php } ?>
                                                    </td>
                                                    <td><span class="badge badge-success">$ <?= number_format($record['total_income'], 2) ?></span></td>
                                                    <td>
                                                        <?php if ($record['type'] === 'Compounding') { ?>
                                                            <small>Daily Income</small>
                                                        <?php } else { ?>
                                                            <small>Pkg: <?= htmlspecialchars($record['packageId']) ?> | Sponsor: <?= isset($record['sponsor_name']) ? htmlspecialchars($record['sponsor_name']) : 'N/A' ?></small>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($record['type'] === 'Compounding') { ?>
                                                            <?php if ($record['status'] == 1) { ?>
                                                                <span class="badge badge-success">Released</span>
                                                            <?php } else { ?>
                                                                <span class="badge badge-secondary">Pending</span>
                                                            <?php } ?>
                                                        <?php } else { ?>
                                                            <?php if ($record['status'] == 1) { ?>
                                                                <span class="badge badge-success">Active</span>
                                                            <?php } else { ?>
                                                                <span class="badge badge-danger">Inactive</span>
                                                            <?php } ?>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php }
                                            if ($count == 0) { ?>
                                                <tr><td colspan="6" style="text-align: center; color: #666;">No transactions in last 10 days</td></tr>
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