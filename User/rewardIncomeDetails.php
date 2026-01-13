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
                <div class="goback" style="color: #fff!important"><span
                        onclick="window.location.href=`rewardIncome`" class="icon iconfont icon-fanhui" style="
            font-size: 14px;">
                    </span><a href="rewardIncome" style="color: #fff!important"></a></div>
                <p style="color: #fff!important">Cycle Bonus</p>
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
                                                <th>User Id</th>
                                                <th>Name</th>
                                                <th>Amount</th>
                                                <!-- <th>Income Day</th> -->
                                                <th>Release Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $count = 0;
                                            $queryDeal = mysqli_query($con, "SELECT a.rewardIncome,a.dateTime,b.user_id,b.name FROM meddolic_user_reward_income a, meddolic_user_details b WHERE a.summaryId='$_GET[summaryId]' AND a.memberId=b.member_id AND releaseStatus=1 ORDER BY a.dateTime ASC");
                                            while ($valDeal = mysqli_fetch_assoc($queryDeal)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= $count ?></td>
                                                    <td><?= $valDeal['user_id'] ?></td>
                                                    <td><?= $valDeal['name'] ?></td>
                                                    <td><span class="badge badge-success">$ <?= $valDeal['rewardIncome'] ?></span></td>
                                                    <!-- <td><?= $count ?> Month</td> -->
                                                    <td><i class="fa fa-clock-o"></i> <?= $valDeal['dateTime'] ?></td>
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