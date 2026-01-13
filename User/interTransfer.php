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
                <div class="goback" style="color: #fff!important">
                    <span onclick="window.location.href=`Fund`" class="icon iconfont icon-fanhui"
                        style=" font-size: 14px;">
                    </span>
                    <a href="Fund" style="color: #fff!important"></a>
                </div>
                <p style="color: #fff!important">Inter Transfer</p>
            </div>

            <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm">
                        <div class="card-body hud" style="padding: 0.2rem 0.2rem;background: #333;">
                            <div class="card-info">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-12">
                                        <form action="interTransferProcess" method="POST" role="form">
                                            <div class="box">
                                                <div role="form" class="form-element">
                                                    <div class="box-body">
                                                        <div class="form-group">
                                                            <label>UserId </label>
                                                            <input type="text" name="sponser_id" id="sponser_id"
                                                                class="form-control" placeholder="Enter User Id"
                                                                value="<?= $userId ?>" readonly>
                                                            <input type="hidden" name="memberId"
                                                                value="<?= $memberId ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Name </label>
                                                            <input type="text" id="sponser_name" class="form-control"
                                                                placeholder="e.g. John Doe" value="<?= $userName ?>"
                                                                disabled="">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Income Wallet </label>
                                                            <input type="text" id="incomeWallet" name="incomeWallet"
                                                                class="form-control" readonly
                                                                value="<?= $incomeWallet ?>">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Fund Wallet -:</label>
                                                            <input type="text" id="current_wallet" name="fundWallet"
                                                                class="form-control" readonly
                                                                value="<?= $fundWallet ?>">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Amount To Transfer -: $</label>
                                                            <input type="number" id="transferAmount" name="amount"
                                                                class="form-control" placeholder="e.g. Transfer Amount"
                                                                onkeypress="return onlynum(event)" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Transaction Password *</label>
                                                            <input type="password" name="trnPassword"
                                                                class="form-control"
                                                                placeholder="e.g. Transaction Password" required="">
                                                        </div>

                                                        <div class="box-footer" style="display: inline-b;">
                                                            <div class="col-3 offset-4" style="text-align:center">
                                                                <button type="submit" name="fundTransfer"
                                                                    class="btn btn-block btn-success"
                                                                    style="color: #fff;background-color: #212529;border-color: #f6de05f2;">Transfer</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm">
                        <div class="card-body hud" style="padding:5px;">
                            <div class="card-info">
                                <div class="table-responsive">
                                    <table id="basicTable" class="table table-bordered table-custom table-hover ">
                                        <thead>
                                            <tr>
                                                <th>Sr No.</th>
                                                <th>User Id</th>
                                                <th>Name</th>
                                                <th>Transfer Amount</th>
                                                <th> Date of Transfer</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $count = 0;
                                            $queryTransfer = mysqli_query($con, "SELECT a.transferAmount,a.transferDate,a.incomeWallet,a.fundWallet,b.user_id,b.name FROM meddolic_user_income_wallet_transfer a, meddolic_user_details b WHERE a.memberId='$memberId' AND a.memberId=b.member_id ORDER BY a.transferDate DESC");
                                            while ($valTransfer = mysqli_fetch_assoc($queryTransfer)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($count) ?></td>
                                                    <td><?= htmlspecialchars($valTransfer['user_id']) ?></td>
                                                    <td><?= htmlspecialchars($valTransfer['name']) ?></td>
                                                    <td>
                                                        <h5> <?= htmlspecialchars($valTransfer['transferAmount']) ?> </span></h5>
                                                    </td>
                                                    <td><i class="fa fa-clock-o"></i>
                                                        <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valTransfer['transferDate']))) ?>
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