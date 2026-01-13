<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php');
require_once('authIncomeFunction.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">
<?php $queryRoiIncome = mysqli_query($con, "SELECT SUM(incomeAmount) FROM meddolic_user_salary_income_details WHERE member_id='$memberId' AND status=1");
$valRoiIncome = mysqli_fetch_array($queryRoiIncome);
$roiIncome = $valRoiIncome[0]; ?>

<body style="font-size: 12px;padding-top: 0">
    <div id="app" style="background: #333;">
        <div data-v-5a05e7201="" class="main">
            <div class="header" style="background: #212529;">
                <div class="goback" style="color: #fff!important"><span onclick="window.location.href=`FinancialReport`"
                        class="icon iconfont icon-fanhui" style="
            font-size: 14px;">
                    </span><a href="FinancialReport" style="color: #fff!important"></a></div>
                <p style="color: #fff!important">Salary Income</p>
                <p style="color: #fff!important">Total Income -:
                    <?= isset($roiIncome) ? $roiIncome : '0.00'; ?>
                </p>
            </div>

            <div class="container-fluid" style="margin-top:10px;">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm">
                        <div class="card-body hud" style="padding:5px;    background: #b1b3b5;">
                            <div class="card-info">
                                <div class="table-responsive">
                                    <table id="basicTable" class="table table-bordered table-custom table-hover ">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>UserId</th>
                                                <th>Name</th>
                                                <th>Invest Amount</th>
                                                <th>Salary Get</th>
                                                <th>Invest Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            function roiReceived($con, $memberId, $summaryId)
                                            {
                                                $query = mysqli_query($con, "SELECT SUM(incomeAmount) from meddolic_user_salary_income_details WHERE summary_id='$summaryId' AND member_id='$memberId' AND status=1");
                                                $val1 = mysqli_fetch_array($query);
                                                $total = $val1[0];
                                                if ($total != "") {
                                                    echo "<span class='badge badge-success'>$ " . $total . "</span>";
                                                } else {
                                                    echo "<span class='badge badge-danger'>$ 0.00</span>";
                                                }
                                            }
                                            $count = 0;
                                            $queryInvest = mysqli_query($con, "SELECT a.summaryId,a.memberid,a.salaryIncome,a.dateTime,a.investStatus,b.user_id,b.name FROM meddolic_user_salary_income_summary a, meddolic_user_details b WHERE a.memberid='$memberId' AND a.memberid=b.member_id ORDER BY a.dateTime DESC;");
                                            while ($valInvest = mysqli_fetch_assoc($queryInvest)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($count) ?></td>
                                                    <td><?= htmlspecialchars($valInvest['user_id']) ?></td>
                                                    <td><?= htmlspecialchars($valInvest['name']) ?></td>
                                                    <td><span class="badge badge-success">$
                                                            <?= htmlspecialchars($valInvest['salaryIncome']) ?></span></td>
                                                    <td><?= roiReceived($con, $memberId, htmlspecialchars($valInvest['summaryId'])) ?></td>
                                                    <td><i class="fa fa-clock-o"></i>
                                                        <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valInvest['dateTime']))); ?></td>
                                                    <td><?php if (htmlspecialchars($valInvest['investStatus']) == 1)
                                                        echo "<span class='badge badge-primary'>RUNNING</span>";
                                                    else if (htmlspecialchars($valInvest['investStatus']) == 0)
                                                        echo "<span class='badge badge-success'>COMPLETED</span>";
                                                    else if (htmlspecialchars($valInvest['investStatus']) == 2)
                                                        echo "<span class='badge badge-success'>COMPLETED</span>"; ?>
                                                    </td>
                                                    <td><a href="salaryIncomeDetails?summaryId=<?= htmlspecialchars($valInvest['summaryId']) ?>"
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
    <script>
        function claimMiningUI(summaryId, memberId, countId) {
            $("#claimNow" + countId).attr("disabled", true);
            if (summaryId != "") {
                if (confirm('Are You Sure to Mining the Income?')) {
                    var url = "cashBackMiningUI?summaryId=" + summaryId + "&memberId=" + memberId;
                    location.replace(url);
                } else {
                    location.reload();
                }
            } else {
                alert('Invalid Request!!!');
                location.reload();
            }
        }    
    </script>
</body>

</html>