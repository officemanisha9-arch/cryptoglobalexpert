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
                <p style="color: #fff!important">Total Income History</p>
                <!-- <p style="color: #fff!important">Total Income -:
                    </p> -->
            </div>

            <!-- INCOME HISTORY FOR LAST 10 DAYS -->
            <div class="container-fluid" style="margin-top:10px;">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm col-12">
                        <div class="card-header" style="background: #212529; color: #fff; padding: 10px;">
                            <h5 style="margin: 0;">Income History (Last 10 Days)</h5>
                        </div>
                        <div class="card-body hud" style="padding:5px; background: #b1b3b5;">
                            <div class="card-info">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-custom table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Income Type</th>
                                                <th>Amount</th>
                                                <!-- <th>Details</th> -->
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $count = 0;
                                            $tenDaysAgo = date('Y-m-d', strtotime('-10 days'));

                                            $allRecords = array();

                                            // 1. Fetch Compounding Income
                                            $queryCompounding = mysqli_query($con, "SELECT date_time as income_date, incomeAmount as total_income, status, 'Compounding Income' as type FROM meddolic_user_cashback_income_details WHERE member_id='$memberId' AND DATE(date_time) >= '$tenDaysAgo'");
                                            if ($queryCompounding) {
                                                while ($row = mysqli_fetch_assoc($queryCompounding)) {
                                                    $allRecords[] = $row;
                                                }
                                            }

                                            // 2. Fetch Level Income
                                            $queryLevel = mysqli_query($con, "SELECT a.dateTime as income_date, a.levelIncome as total_income, a.releaseStatus as status, 'Level Income' as type, c.name as childName FROM meddolic_user_level_income a LEFT JOIN meddolic_user_details c ON a.childId = c.member_id WHERE a.memberId='$memberId' AND DATE(a.dateTime) >= '$tenDaysAgo'");
                                            if ($queryLevel) {
                                                while ($row = mysqli_fetch_assoc($queryLevel)) {
                                                    $allRecords[] = $row;
                                                }
                                            }

                                            // 3. Fetch Referral Income
                                            $queryReferral = mysqli_query($con, "SELECT a.dateTime as income_date, a.referralIncome as total_income, a.releaseStatus as status, 'Referral Income' as type, c.name as childName FROM meddolic_user_sponsor_income a LEFT JOIN meddolic_user_details c ON a.childId = c.member_id WHERE a.memberId='$memberId' AND DATE(a.dateTime) >= '$tenDaysAgo'");
                                            if ($queryReferral) {
                                                while ($row = mysqli_fetch_assoc($queryReferral)) {
                                                    $allRecords[] = $row;
                                                }
                                            }

                                            // 4. Fetch Cycle Income
                                            $queryCycle = mysqli_query($con, "SELECT a.dateTime as income_date, a.rewardIncome as total_income, a.releaseStatus as status, 'Cycle Income' as type FROM meddolic_user_reward_income a WHERE a.memberId='$memberId' AND DATE(a.dateTime) >= '$tenDaysAgo'");
                                            if ($queryCycle) {
                                                while ($row = mysqli_fetch_assoc($queryCycle)) {
                                                    $allRecords[] = $row;
                                                }
                                            }
                                            
                                            // 4. Fetch Welcome Bonus
                                            $queryCycle = mysqli_query($con, "SELECT a.dateTime as income_date, a.signupBonus as total_income, a.releaseStatus as status, 'Welcome Bonus' as type FROM meddolic_user_signup_bonus a WHERE a.memberId='$memberId' AND DATE(a.dateTime) >= '$tenDaysAgo'");
                                            if ($queryCycle) {
                                                while ($row = mysqli_fetch_assoc($queryCycle)) {
                                                    $allRecords[] = $row;
                                                }
                                            }

                                            // Sort by date descending
                                            usort($allRecords, function ($a, $b) {
                                                return strtotime($b['income_date']) - strtotime($a['income_date']);
                                            });

                                            // Display records
                                            foreach ($allRecords as $record) {
                                                $count++; 
                                                $badgeColor = '';
                                                switch($record['type']) {
                                                    case 'Compounding Income':
                                                        $badgeColor = 'badge-info';
                                                        break;
                                                    case 'Level Income':
                                                        $badgeColor = 'badge-primary';
                                                        break;
                                                    case 'Referral Income':
                                                        $badgeColor = 'badge-warning';
                                                        break;
                                                    case 'Cycle Income':
                                                        $badgeColor = 'badge-success';
                                                        break;
                                                        
                                                    case 'Welcome Bonus':
                                                        $badgeColor = 'badge-success';
                                                        break;
                                                }
                                                ?>
                                                <tr>
                                                    <td><?= $count ?></td>
                                                    <td><i class="fa fa-calendar"></i> <?= date("d-m-Y", strtotime($record['income_date'])); ?></td>
                                                    <td><span class="badge <?= $badgeColor ?>"><?= htmlspecialchars($record['type']) ?></span></td>
                                                    <td><span class="badge badge-success">$ <?= number_format($record['total_income'], 2) ?></span></td>
                                                   
                                                    <td>
                                                        <?php if ($record['status'] == 1) { ?>
                                                            <span class="badge badge-success">Released</span>
                                                        <?php } else { ?>
                                                            <span class="badge badge-secondary">Pending</span>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php }
                                            if ($count == 0) { ?>
                                                <tr>
                                                    <td colspan="6" style="text-align: center; color: #666;">No income in last 10 days</td>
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