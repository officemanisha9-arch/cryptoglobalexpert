<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">

<body style="font-size: 12px;padding-top: 0">
    <div id="app" style="background: #333;">
        <div data-v-5a05e7201="" class="main">
            <div class="header" style="background: #212529;">
                <div class="goback" style="color: #fff!important"><span onclick="window.location.href=`javascript:history.back()`"
                        class="icon iconfont icon-fanhui" style="
            font-size: 14px;">
                    </span><a href="FinancialReport" style="color: #fff!important"></a></div>
                <p style="color: #fff!important">Welcome Bonus</p>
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
                                                <th>Welcome Bonus</th>
                                                <th>Date</th>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $count = 0;
                                            $queryReferral = mysqli_query($con, "SELECT a.signupBonus,a.dateTime,b.name,b.user_id FROM `meddolic_user_signup_bonus` a, `meddolic_user_details` b WHERE a.memberId=b.member_id AND a.memberId='$memberId'  ORDER BY a.dateTime DESC");
                                            while ($valReferral = mysqli_fetch_assoc($queryReferral)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= $count ?></td>
                                                    <td><?= $valReferral['user_id'] ?></td>
                                                    <td><?= $valReferral['name'] ?></td>
                                                    <td>$ <?= $valReferral['signupBonus'] ?> </span></td>
                                                    <td><i class="fa fa-clock-o"></i> <?= date("d-m-Y H:i:s", strtotime($valReferral['dateTime'])) ?></td>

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