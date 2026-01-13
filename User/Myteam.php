<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">
<link href="assets\css\new.css" rel="stylesheet">
<link rel="stylesheet" href="assets\css\public.css">
<?php $queryTeam = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_child_ids WHERE member_id='$memberId'");
$valTeam = mysqli_fetch_array($queryTeam);
$totalTeam = $valTeam[0];

$queryTeamInvest = mysqli_query($con, "SELECT SUM(investPrice) FROM meddolic_user_activation_details WHERE member_id IN (SELECT child_id FROM meddolic_user_child_ids WHERE member_id='$memberId')");
$valTeamInvest = mysqli_fetch_array($queryTeamInvest);
$teamInvest = $valTeamInvest[0];
?>

<body style="font-size: 12px;">
    <div id="app">
        <div data-v-b7e8b406="" class="main" style="padding-top:0 !important;background: #333;">
            <div class="header" style="background:#212529;">
                <div class="goback" style="color: #fff!important"><span class="icon iconfont icon-fanhui" style="
            font-size: 14px;
        " onclick="window.history.back(-1)"></span><a href="javascript:history.go(-1)"
                        style="color: #fff!important"></a></div>
                <p style="color: #fff!important">My Team</p>
            </div>

            <!-- <div data-v-b7e8b406="" class="report" style="width: 100%;">

                <div data-v-b7e8b406="" class="lf" style="background: #333;text-align:center;">
                    <p data-v-b7e8b406="">Team Invest</p>$ <?= isset($teamInvest) ? $teamInvest : '0.00'; ?>
                </div>
                <div data-v-b7e8b406="" class="lf" style="background: #333;text-align:center;">
                    <p data-v-b7e8b406="">Team Member</p> <?= isset($totalTeam) ? $totalTeam : '0'; ?>
                </div>
            </div> -->
            <div data-v-b7e8b406="" class="mint-loadmore" style="background: #333;">
                <div class="mint-loadmore-content">
                    <div class="mint-loadmore-top">
                        <span class="mint-loadmore-text">Pull down to refresh</span>
                    </div>
                    <div data-v-b7e8b406="" class="nav"
                        style="font-size: 20px !important;justify-content: center !important;margin-top: 40px !important;">
                        <h3 style="font-size: 20px !important;">My Team</h3>
                    </div>
                    <div class="container-fluid">
                        <div class="swiper-slide fdas">
                            <div class="card job-post fgm col-12">
                                <div class="card-body hud" style="padding: 10px !important;">
                                    <div class="card-info">
                                        <div class="table-responsive">
                                            <table id="basicTable"
                                                class="table table-bordered table-custom table-hover ">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>UserId</th>
                                                        <th>Join Date</th>
                                                        <th>Account Status</th>
                                                        <th>Active Date</th>
                                                        <th>Total Invest</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    function totalInvest($con, $memberId)
                                                    {
                                                        $queryInvest = mysqli_query($con, "SELECT SUM(investPrice) FROM meddolic_user_activation_details WHERE member_id='$memberId'");
                                                        $valInvest = mysqli_fetch_array($queryInvest);
                                                        if ($valInvest[0] != "") {
                                                            return $valInvest[0];
                                                        } else {
                                                            echo "0.00";
                                                        }
                                                    }
                                                    $count = 0;
                                                    $queryTeam = mysqli_query($con, "SELECT a.member_id,a.user_id,a.date_time,a.activation_date,a.topup_flag FROM meddolic_user_details a, meddolic_user_child_ids b WHERE a.member_id=b.child_id AND b.member_id='$memberId' ORDER BY b.date_time DESC");
                                                    while ($valTeam = mysqli_fetch_assoc($queryTeam)) {
                                                        $count++; ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($count) ?></td>
                                                            <td><?= htmlspecialchars($valTeam['user_id']) ?></td>
                                                            <td><i class="fa fa-clock-o"></i>
                                                                <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valTeam['date_time']))); ?>
                                                            </td>
                                                            <td><?php if (htmlspecialchars($valTeam['topup_flag']) == 1)
                                                                echo "ACTIVE";
                                                            else
                                                                echo "IN-ACTIVE"; ?>
                                                            </td>
                                                            <td><?= htmlspecialchars($valTeam['activation_date']) ?></td>
                                                            <td>
                                                                <?= htmlspecialchars(totalInvest($con, $valTeam['member_id'])) ?>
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
            <?php require('Include/Footer.php'); ?>

</body>

</html>