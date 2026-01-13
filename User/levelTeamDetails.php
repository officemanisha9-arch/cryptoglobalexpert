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
            font-size: 14px;" onclick="window.history.back(-1)"></span><a href="Team"
                        style="color: #fff!important"></a></div>
                <p style="color: #fff!important">Level Team Details</p>
            </div>
            <div class="container-fluid">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm col-12">
                        <div class="card-body hud" style="padding: 10px !important;">
                            <div class="card-info">
                                <div class="table-responsive">
                                    <div class="mb-1">
                                        <button id="exportBtn" class="btn btn-success">
                                            <i class="fas fa-file-excel"></i> Export to Excel
                                        </button>
                                    </div>

                                    <table id="basicTable" class="table table-bordered table-custom table-hover ">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>UserId</th>
                                                <th>Name</th>
                                                <th>Join Date</th>
                                                <th>Account Status</th>
                                                <th>Active Date</th>
                                                <th>Total Business</th>
                                                <th>Total Withdrawal</th>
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
                                            function totalWithdraw($con, $memberId)
                                            {
                                                $queryWithdraw = mysqli_query($con, "SELECT SUM(amount) FROM meddolic_user_wallet_withdrawal_crypto WHERE member_id='$memberId' AND released=1");
                                                $valWithdraw = mysqli_fetch_array($queryWithdraw);
                                                if ($valWithdraw[0] != "") {
                                                    return $valWithdraw[0];
                                                } else {
                                                    echo "0.00";
                                                }
                                            }
                                            $count = 0;
                                            $queryTeam = mysqli_query($con, "SELECT a.member_id,a.user_id,a.name,a.date_time,a.activation_date,a.topup_flag, a.rewardRank FROM meddolic_user_details a, meddolic_user_child_ids b WHERE a.member_id=b.child_id AND b.member_id='$memberId' AND b.level='$_GET[LevelId]' ORDER BY b.date_time DESC");
                                            while ($valTeam = mysqli_fetch_assoc($queryTeam)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($count) ?></td>
                                                    <td><?= htmlspecialchars($valTeam['user_id']) ?></td>
                                                    <td><?= htmlspecialchars($valTeam['name']) ?> <br/>
                                                        <div class="metal">

                                                            <?php
                                                            $levelNum = isset($valTeam['rewardRank']) && $valTeam['rewardRank'] ? intval($valTeam['rewardRank']) : 0;

                                                            if ($levelNum <= 0) {
                                                                echo '<span class="level-output">Beginner</span>';
                                                            } else {
                                                                echo '<span class="level-output">';
                                                                for ($s = 0; $s < $levelNum; $s++) {
                                                                    echo '<span class="level-star">&#9733;</span>';
                                                                }
                                                                // echo '<span class="level-text">( Level ' . htmlspecialchars($levelNum) . ' )</span>';
                                                                echo '</span>';
                                                            }
                                                            ?>
                                                        </div>
                                                    </td>
                                                    <td><i class="fa fa-clock-o"></i>
                                                        <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valTeam['date_time']))); ?></td>
                                                    <td><?php if (htmlspecialchars($valTeam['topup_flag']) == 1)
                                                            echo "<span class='badge badge-success'>Active</span>";
                                                        else
                                                            echo "<span class='badge badge-danger'>In-Active</span>"; ?>
                                                    </td>
                                                    <td><?= $valTeam['activation_date'] ?></td>
                                                    <td><span class="badge badge-success">
                                                            <?= totalInvest($con, $valTeam['member_id']) ?> $</span></td>
                                                    <td><span class="badge badge-success">
                                                            <?= totalWithdraw($con, $valTeam['member_id']) ?> $</span>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script>
        document.getElementById('exportBtn').addEventListener('click', function () {
            var wb = XLSX.utils.table_to_book(document.getElementById('basicTable'), { sheet: "Team Details" });
            XLSX.writeFile(wb, 'TeamDetails.xlsx');
        });
    </script>

</body>

</html>