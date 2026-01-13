<!DOCTYPE html>
<html data-dpr="1" style="font-size: 37.5px;">
<?php
require_once("loginCheck.php");
require_once('Include/Head.php');
require_once('Include/Header.php'); ?>
<link href="assets\css\customAcctRecord.css" rel="stylesheet">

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
                <p style="color: #fff!important">P2P Transfer</p>
            </div>

            <div class="container-fluid" style="margin-bottom: 10px;margin-top:10px;">
                <div class="swiper-slide fdas">
                    <div class="card job-post fgm col-12 col-sm-12">
                        <div class="card-body hud" style="padding: 0.2rem 0.2rem;background: #333;">
                            <div class="card-info">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-12">
                                        <form action="fundTransferProcess" method="POST" role="form">
                                            <div class="box">
                                                <div role="form" class="form-element">
                                                    <div class="box-body">
                                                        <div class="form-group">
                                                            <label>UserId </label>
                                                            <input type="text" name="sponser_id" id="sponser_id"
                                                                class="form-control" placeholder="Enter User Id"
                                                                onblur="sponser_valid(this.value)" required>
                                                            <input type="hidden" name="loginMemberId"
                                                                value="<?= $memberId ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Name </label>
                                                            <input type="text" id="sponser_name" class="form-control"
                                                                placeholder="e.g. John Doe" disabled="">
                                                        </div>
                                                        <div class="form-group ">
                                                            <label>Fund Wallet </label>
                                                            <input type="text" id="current_wallet" name="current_wallet"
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

                                                        <!--                       
                <div class="row">
                  <div class="col-sm-7">
                      <div class="form-group">
                        <label for="bankname">Email Verification OTP *</label>
                        <input placeholder="Verification OTP Code" name="emailOtp" id="emailOtp" required="required" type="text" class="form-control">
                      </div>
                  </div>

                  <div class="col-sm-5">
                      <div class="form-group">
                          <button style="margin-top:33px;padding:6px 20px 10px 20px; white-space: nowrap ; color: #fff;background-color: #212529;border-color: #f6de05f2;" type="button" class="btn btn-info" id="emailBtn">
                              <div class="v-btn__content" onclick="walletTransferEmailOTP('<?= $userId ?>')">Send OTP <span id="count" style="visibility:hidden;">00 S</span></div>
                          </button>
                      </div>
                  </div>
              </div> -->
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
                    <div class="card job-post fgm col-12">
                        <div class="card-body hud" style="padding:5px;">
                            <div class="card-info">
                                <div class="table-responsive">
                                    <table id="basicTable" class="table table-bordered table-custom table-hover ">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>SenderId</th>
                                                <th>Sender Name</th>
                                                <th>ReceiverId</th>
                                                <th>Receiver Name</th>
                                                <th>Transfer Amount</th>
                                                <th>Transfer Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $count = 0;
                                            $queryTransfer = mysqli_query($con, "SELECT a.amount,a.date_time,b.user_id AS senderId,b.name AS senderName,c.user_id AS receiverId,c.name AS receiverName FROM meddolic_user_fund_transfer_history a, meddolic_user_details b, meddolic_user_details c WHERE a.sender_member_id='$memberId' AND a.sender_member_id=b.member_id AND a.receiver_member_id=c.member_id ORDER BY a.date_time DESC");
                                            while ($valTransfer = mysqli_fetch_assoc($queryTransfer)) {
                                                $count++; ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($count) ?></td>
                                                    <td><?= htmlspecialchars($valTransfer['senderId']) ?></td>
                                                    <td><?= htmlspecialchars($valTransfer['senderName']) ?></td>
                                                    <td><?= htmlspecialchars($valTransfer['receiverId']) ?></td>
                                                    <td><?= htmlspecialchars($valTransfer['receiverName']) ?></td>
                                                    <td><span class="badge badge-danger">
                                                            <?= htmlspecialchars($valTransfer['amount']) ?> $</span></td>
                                                    <td><i class="fa fa-clock-o"></i>
                                                        <?= date("d-m-Y H:i:s", strtotime(htmlspecialchars($valTransfer['date_time']))) ?>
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