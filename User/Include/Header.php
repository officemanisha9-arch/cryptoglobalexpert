<div id="preloader">
    <img src="assets/images/logo.png" alt="Logo">
</div>
<?php
$queryAccess = mysqli_query($con, "SELECT eWallet, holdTokenWallet,name,user_id,member_id,topup_flag,wallet,fundWallet,email_id,phone,rewardRank FROM meddolic_user_details WHERE user_id='$_SESSION[member_user_id]'");
if ($valAccess = mysqli_fetch_array($queryAccess)) {
    $userName = $valAccess['name'];
    $userId = $valAccess['user_id'];
    $memberId = $valAccess['member_id'];
    $topupFlag = $valAccess['topup_flag'];
    $incomeWallet = $valAccess['wallet'];
    $fundWallet = $valAccess['fundWallet'];
    $emailId = $valAccess['email_id'];
    $phone = $valAccess['phone'];
    $rewardRank = $valAccess['rewardRank'];
    $eWallet = $valAccess['eWallet'];
    $holdTokenWallet = $valAccess['holdTokenWallet'];

} ?>