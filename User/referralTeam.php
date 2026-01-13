<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customTeam.css" rel="stylesheet">
<link href="assets\css\new.css" rel="stylesheet">
<link rel="stylesheet" href="assets\css\public.css">


<body style="font-size: 12px;">
    <div id="app">
        <div data-v-b7e8b406="" class="main" style="padding-top:0 !important;background: #333;">
            <div class="header" style="background:#212529;">
                <div class="goback" style="color: #fff!important"><span class="icon iconfont icon-fanhui" style="
            font-size: 14px;
        " onclick="window.history.back(-1)"></span><a href="javascript:history.go(-1)" style="color: #fff!important"></a></div>
                <p style="color: #fff!important">Referral Team</p>
            </div>
            <div class="container-fluid">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm col-12">
                        <div class="card-body hud" style="padding: 10px !important;">
                            <div class="card-info">
                                <div class="table-responsive">
                                    <table id="basicTable" class="table table-bordered table-custom table-hover ">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>UserId</th>
                                                <th>Name</th>
                                                <th>EmailId</th>
                                                <th>Phone</th>
                                                <th>Register Date</th>
                                                <th>Active Status</th>
                                                <th>Active Date</th>
                                                <th>Total Business</th>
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
                                            $queryDirect = mysqli_query($con, "SELECT member_id,user_id,name,email_id,phone,date_time,topup_flag,activation_date FROM meddolic_user_details WHERE sponser_id='$memberId' ORDER BY date_time DESC");
                                            while ($valDirect = mysqli_fetch_assoc($queryDirect)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($count) ?></td>
                                                    <td><?= htmlspecialchars($valDirect['user_id']) ?></td>
                                                    <td><?= htmlspecialchars($valDirect['name']) ?></td>
                                                    <td><?= htmlspecialchars($valDirect['email_id']) ?></td>
                                                    <td><?= htmlspecialchars($valDirect['phone']) ?></td>
                                                    <td><i class="fa fa-clock-o"></i> <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valDirect['date_time']))); ?></td>
                                                    <td><?php if (htmlspecialchars($valDirect['topup_flag']) == 1) echo "<span class='badge badge-success'>Active</span>";
                                                        else echo "<span class='badge badge-danger'>In-Active</span>"; ?></td>
                                                    <td><?= htmlspecialchars($valDirect['activation_date']) ?></td>
                                                    <td><span class="badge badge-success"> <?= htmlspecialchars(totalInvest($con, $valDirect['member_id'])) ?> $</span></td>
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
            <?php require('Include/Footer.php'); ?>

</body>

</html>