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
                        onclick="window.location.href=`javascript:history.back()`" class="icon iconfont icon-fanhui" style="
            font-size: 14px;">
                    </span><a href="FinancialReport" style="color: #fff!important"></a></div>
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
                                                <th>UserId</th>
                                                <th>Name</th>
                                                <th>Cycle Bonus</th>
                                                <th> Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            function roiReceived($con, $memberId, $summaryId)
                                            {
                                                $query = mysqli_query($con, "SELECT sum(rewardIncome) from meddolic_user_reward_income WHERE summaryId='$summaryId' AND memberId='$memberId' AND releaseStatus=1");
                                                $val1 = mysqli_fetch_array($query);
                                                $total = $val1[0];
                                                if ($total != "") {
                                                    echo "<span class='badge badge-success'> " . $total . "</span>";
                                                } else {
                                                    echo "<span class='badge badge-danger'> 0.00</span>";
                                                }
                                            }
                                            $count = 0;
                                            $queryInvest = mysqli_query($con, "SELECT a.summaryId,a.memberId,a.rewardIncome,a.dateTime,a.rewardStatus,b.user_id,b.name FROM meddolic_user_reward_summary a, meddolic_user_details b WHERE a.memberId='$memberId' AND a.memberId=b.member_id ORDER BY a.dateTime DESC;");
                                            while ($valInvest = mysqli_fetch_assoc($queryInvest)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($count) ?></td>
                                                    <td><?= htmlspecialchars($valInvest['user_id']) ?></td>
                                                    <td><?= htmlspecialchars($valInvest['name']) ?></td>
                                                    <td>$ <?= $valInvest['rewardIncome'] ?></td>
                                                    </td>
                                                    <td><i class="fa fa-clock-o"></i>
                                                        <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valInvest['dateTime']))); ?></td>
                                                    <td><?php if (htmlspecialchars($valInvest['rewardStatus']) == 1)
                                                            echo "<span class='badge badge-primary'>RUNNING</span>";
                                                        else if (htmlspecialchars($valInvest['rewardStatus']) == 0)
                                                            echo "<span class='badge badge-success'>COMPLETED</span>";
                                                        else if (htmlspecialchars($valInvest['rewardStatus']) == 2)
                                                            echo "<span class='badge badge-success'>COMPLETED</span>"; ?>
                                                    </td>
                                                    <td><a href="rewardIncomeDetails?summaryId=<?= htmlspecialchars($valInvest['summaryId']) ?>"
                                                            class="btn btn-success btn-xs"><i class="fa fa-eye"></i> More
                                                        </a></td>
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