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
            font-size: 14px;" onclick="window.history.back(-1)"></span><a href="javascript:history.go(-1)"
                        style="color: #fff!important"></a></div>
                <p style="color: #fff!important">Level Team</p>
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
                                                <th>Level Number.</th>
                                                <th>Total Member</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            for ($level = 1; $level <= 10; $level++) {
                                                $queryMember = mysqli_query($con, "SELECT COUNT(1) AS totalMember FROM meddolic_user_child_ids WHERE member_id='$memberId' AND level='$level'");
                                                $valMember = mysqli_fetch_array($queryMember);
                                                $count++; ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($level) ?></td>
                                                    <td>Level <?= htmlspecialchars($level); ?></td>
                                                    <td><i class="fa fa-user"></i>
                                                        <?= isset($valMember[0]) ? $valMember[0] : '0'; ?></td>
                                                    <td><a href="levelTeamDetails?MemberID=<?= $memberId ?>&LevelId=<?= $level ?>"
                                                            class="btn btn-primary">More</a></td>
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