<?php
include("loginCheck.php");
require('authIncomeFunction.php');


if (isset($_POST['startInvest'])) {
    $queryAccess = mysqli_query($con, "SELECT member_id FROM meddolic_user_details 
    WHERE user_id='{$_SESSION['member_user_id']}'");
    $valAccess = mysqli_fetch_array($queryAccess);
    if (!$valAccess) {
        echo "<script>alert('Invalid session. Please log in again.'); window.top.location.href='LoginAuth';</script>";
        exit;
    }
    $loginMemberId = $valAccess['member_id'];
    $user_id1 = $_POST['sponser_id'];
    $packageId = $_POST['packageId'];
    $investmentAmount = $_POST['invetsAmount'];
    $d = date("Y-m-d H:i:s");
    $todayDate = date("Y-m-d");

    $resultUser = mysqli_query($con, "SELECT * FROM meddolic_user_details WHERE user_id='$user_id1' AND user_type=2");
    if (!mysqli_num_rows($resultUser)) { ?>
        <script>
            alert("Invalid User Id!!!");
            window.top.location.href = "authActiveUser";
        </script>
    <?php
        exit;
    }

    $queryIncome = mysqli_query($con, "SELECT * FROM meddolic_config_package_list WHERE packageId='$packageId'");
    $valIncome = mysqli_fetch_assoc($queryIncome);
    $startPackage = $valIncome['startPackage'];
    $endPackage = $valIncome['endPackage'];
    $returnPercent = $valIncome['returnRoi'];
    $welcome_bonus = $valIncome['welcome_bonus'];

    if ($investmentAmount < $startPackage || $investmentAmount > $endPackage) {

        echo "<script>
        alert('Investment Amount should be between $startPackage and $endPackage !!!');
        window.location.href = 'authActiveUser';
    </script>";
        exit;
    }


    $queryWallet = mysqli_query($con, "SELECT fundWallet FROM meddolic_user_details WHERE member_id='$loginMemberId'");
    $valWallet = mysqli_fetch_array($queryWallet);
    $currentWallet = $valWallet[0];

    if ($currentWallet < $investmentAmount) { ?>
        <script>
            alert("Insufficient Balance in Wallet to Purchase");
            window.top.location.href = "authActiveUser";
        </script>
    <?php
        exit;
    }


    if ($currentWallet <= 0) { ?>
        <script>
            alert("Insufficient Balance in Wallet to Purchase");
            window.top.location.href = "authActiveUser";
        </script>
<?php
        exit;
    }

    $queryDetails = mysqli_query($con, "SELECT a.name,a.member_id,a.sponser_id,a.topup_flag,b.topup_flag AS sponserTop,b.rewardRank FROM meddolic_user_details a, meddolic_user_details b WHERE a.user_id='$user_id1' AND a.sponser_id=b.member_id");
    $valDetails = mysqli_fetch_assoc($queryDetails);
    $memberId = $valDetails['member_id'];
    $name = $valDetails['name'];
    $sponser_id = $valDetails['sponser_id'];
    $topupFlag = $valDetails['topup_flag'];
    $sponserTopup = $valDetails['sponserTop'];
    $currentRank = $valDetails['rewardRank'];
    $nextRank = $currentRank + 1;
    //  Activation & Update Code Starts
    mysqli_query($con, "UPDATE meddolic_user_details SET fundWallet=fundWallet-'$investmentAmount' WHERE member_id='$loginMemberId'");
    mysqli_query($con, "INSERT INTO meddolic_user_wallet_statement (`member_id`,`wallet_statement_id`,`deb_cr`, `amount`, `date_time`,`trn_id`) VALUES ('$loginMemberId',8,1,'$investmentAmount','$d','$memberId')");
    if ($topupFlag == 0) {
        mysqli_query($con, "UPDATE meddolic_user_details SET topup_flag=1,activation_date='$d' WHERE member_id='$memberId'");
        mysqli_query($con, "UPDATE meddolic_user_child_ids SET topup_status=1,topup_date='$d' WHERE child_id='$memberId'");
    }

    mysqli_query($con, "INSERT INTO meddolic_user_activation_details (`member_id`,`sponser_id`,`packageId`,`investPrice`,`date_time`,`activate_by`) VALUES ('$memberId','$sponser_id','$packageId','$investmentAmount','$d','$loginMemberId')");
    // Activation & Update Code End

    //Cash Back Income Code Starts
    //$dueDate = date('Y-m-d 00:00:00', strtotime($d . ' +1 day'));
    $dueDate = date('Y-m-d H:i:s', strtotime($d . ' +10 minutes'));

    $dailyCashback = $investmentAmount * $returnPercent / 100;

    $queryPartner = mysqli_query($con, "INSERT INTO meddolic_user_cashback_income_summary (`member_id`,`sponserId`,`loginMemberId`,`packagePrice`,`netPackagePrice`,`dailyIncome`,`date_time`, `dailyPercent`,`status`,`dueDate`,`packageId`) VALUES ('$memberId','$sponser_id','$loginMemberId','$investmentAmount','$investmentAmount','$dailyCashback','$d','$returnPercent',1,'$dueDate','$packageId')");

    if ($topupFlag == 0) {
        $queryPartner = mysqli_query($con, "INSERT INTO meddolic_user_signup_bonus (`memberId`,`signupBonus`,`dateTime`) VALUES ('$memberId','$welcome_bonus','$d')");
        $welncomeId = $con->insert_id;
        echo $welcome_bonus;
        incomeEntry($con, $loginMemberId, $welncomeId, $welcome_bonus, 21, $d);
        
        releaseReferralIncome($con, $sponser_id, $sponserTopup, $topupFlag, $memberId, $investmentAmount, $packageId, $d);
        // releaseLevelIncome($con, $topup_flag, $memberId, $investmentAmount, $packageId, $d);
    }
    //Cash Back Income Code Ends

    

    if ($nextRank <= 9) {
        $queryCo = mysqli_query($con, "SELECT rewardId,teamBuss,teamNeed,directNeed FROM meddolic_config_reward_income WHERE rewardId='$nextRank'");
        $valCo = mysqli_fetch_assoc($queryCo);
        $newRewardId = $valCo['rewardId'];
        $totalBusiness = $valCo['teamBuss'];
        $teamNeed = $valCo['teamNeed'];
        $directNeed = $valCo['directNeed'];
        releaseRewardIncome($con, $sponser_id, $newRewardId, $totalBusiness, $teamNeed, $directNeed, $d);
    }
    relayRewardLoop($con, $sponser_id, $d);

    // echo "<script>alert('Id Activate Successfully!!!');window.top.location.href='authActiveUser';</script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    // echo "<script>
    //     window.onload = function() {
    //         // Construct the dynamic message in JavaScript
    //         var message = 'DEAR ' + '" . addslashes($name) . "' + ', YOUR ID ' + '" . addslashes($user_id1) . "' + ' HAS BEEN ACTIVATED BY ' + " . $investmentAmount . " + ' USDT ON ' + '" . addslashes($d) . "' + ' ENJOY YOUR DAY.';

    //         // Show the SweetAlert
    //         Swal.fire({
    //             icon: 'success',
    //             title: 'CONGRATULATIONS!',
    //             text: message,
    //             confirmButtonText: 'OK'
    //         }).then(function() {
    //             window.location.href = 'authActiveUser';
    //         });
    //     };
    // </script>";
}
?>

<?php include("../close-connection.php"); ?>