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
                <p style="color: #fff!important">Direct Income</p>
                <!-- <p style="color: #fff!important">Total Income -:
                    </p> -->
            </div>

            <div class="container-fluid" style="margin-top:10px;">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm col-12">
                        <div class="card-body hud" style="padding:5px;    background: #b1b3b5;">
                            <div class="card-info">
                                <div class="table-responsive">
                                    <table id="basicTable" class="table table-bordered table-custom table-hover ">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>UserId</th>
                                                <th>Name</th>
                                                <th>Direct Income</th>
                                                <th>Package Price</th>
                                                <th>Date</th>
                                                <th>User Name</th>
                                                <th>User Id</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $count = 0;
                                            $queryLevel = mysqli_query($con, "SELECT a.dateTime,a.referralIncome,a.packagePrice,b.name,b.user_id,c.user_id AS childID,c.name AS childName FROM meddolic_user_sponsor_income a, meddolic_user_details b, meddolic_user_details c WHERE a.memberId=b.member_id AND a.childId=c.member_id AND a.memberId='$memberId'  ORDER BY a.dateTime DESC");
                                            while ($valLevel = mysqli_fetch_assoc($queryLevel)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= $count ?></td>
                                                    <td><?= $valLevel['user_id'] ?></td>
                                                    <td><?= $valLevel['name'] ?></td>
                                                    <td><span class="badge badge-success">
                                                           $ <?= $valLevel['referralIncome'] ?></span>
                                                    </td>
                                                    <td><span class="badge badge-success">
                                                            <?= $valLevel['packagePrice'] ?></span></td>
                                                    <td><i class="fa fa-clock-o"></i>
                                                        <?= date("d-m-Y H:i:s", strtotime($valLevel['dateTime'])); ?></td>
                                                    <td><?= $valLevel['childName'] ?></td>
                                                    <td><?= $valLevel['childID'] ?></td>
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