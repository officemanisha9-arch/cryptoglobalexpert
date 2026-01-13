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
                        onclick="window.location.href=`salaryIncome.php`" class="icon iconfont icon-fanhui" style="
            font-size: 14px;">
                    </span><a href="roiIncome" style="color: #fff!important"></a></div>
                <p style="color: #fff!important">Salary Income Details</p>
            </div>

            <div class="container-fluid" style="margin-top:10px;">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm">
                        <div class="card-body hud" style="padding:0px;">
                            <div class="card-info">
                                <div class="table-responsive" style="background: #b1b3b5;">
                                    <table id="basicTable" class="table table-bordered table-custom table-hover ">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>User Id</th>
                                                <th>Name</th>
                                                <th>Amount</th>
                                                <th>Release Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $count = 0;
                                            $queryDeal = mysqli_query($con, "SELECT a.incomeAmount,a.date_time,b.user_id,b.name FROM meddolic_user_salary_income_details a, meddolic_user_details b WHERE a.summary_id='$_GET[summaryId]' AND a.member_id=b.member_id ORDER BY a.date_time DESC;");
                                            while ($valDeal = mysqli_fetch_assoc($queryDeal)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($count) ?></td>
                                                    <td><?= htmlspecialchars($valDeal['user_id'])?></td>
                                                    <td><?= htmlspecialchars($valDeal['name']) ?></td>
                                                    <td><span class="badge badge-success">
                                                           $ <?= htmlspecialchars($valDeal['incomeAmount']) ?></span></td>
                                                    <td><i class="fa fa-clock-o"></i>
                                                        <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valDeal['date_time']))); ?></td>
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