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
    $investmentAmount = $_POST['requiredToken'];
    $d = date("Y-m-d H:i:s");
    $todayDate = date("Y-m-d");


    $resultUser = mysqli_query($con, "SELECT * FROM meddolic_user_details WHERE user_id='$user_id1' AND user_type=2");
    if (!mysqli_num_rows($resultUser)) { ?>
        <script>
            alert("Invalid User Id!!!");
            window.top.location.href = "tokenHold";
        </script>
        <?php
        exit;
    }


    $queryWallet = mysqli_query($con, "SELECT fundWallet FROM meddolic_user_details WHERE member_id='$loginMemberId'");
    $valWallet = mysqli_fetch_array($queryWallet);
    $currentWallet = $valWallet[0];

    if ($currentWallet < $investmentAmount) { ?>
        <script>
            alert("Insufficient Balance in Wallet to Purchase");
            window.top.location.href = "tokenHold";
        </script>
        <?php
        exit;
    }


    if ($currentWallet <= 0) { ?>
        <script>
            alert("Insufficient Balance in Wallet to Purchase");
            window.top.location.href = "tokenHold";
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
    $currentRank = $valDetails['rewardRank'] + 1;

    mysqli_query($con, "UPDATE meddolic_user_details SET fundWallet=fundWallet-'$investmentAmount' WHERE member_id='$loginMemberId'");
    mysqli_query($con, "INSERT INTO meddolic_user_wallet_statement (`member_id`,`wallet_statement_id`,`deb_cr`, `amount`, `date_time`,`trn_id`) VALUES ('$loginMemberId',8,1,'$investmentAmount','$d','$memberId')");


    mysqli_query($con, "INSERT INTO meddolic_user_token_hold (`member_id`,`sponser_id`,`packageId`,`investToken`,`date_time`,`activate_by`) VALUES ('$memberId','$sponser_id','$packageId','$investmentAmount','$d','$loginMemberId')");

    $dueDate = date('Y-m-d H:i:s', strtotime($d . ' +365 days'));

    $maturityAmount = $investmentAmount * 2;

    $queryPartner = mysqli_query($con, "INSERT INTO meddolic_user_hold_token_release (`memberId`, `sponserId`, `loginMemberId`, `maturityAmount`,`investToken`, `dateTime`, `dueDate`, `investStatus`) VALUES ('$memberId','$sponser_id','$loginMemberId','$maturityAmount','$investmentAmount','$d','$dueDate',1)");
    $summaryId = $con->insert_id;


    // echo "<script>alert('Id Activate Successfully!!!');window.top.location.href='tokenHold';</script>";
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
        window.onload = function() {
            // Construct the dynamic message in JavaScript
            var message = 'DEAR ' + '" . addslashes($name) . "' +  " . $investmentAmount . " + 
                          ' TOKEN WILL BE HOLD FOR 1 YEAR. ENJOY YOUR DAY.';

            // Show the SweetAlert
            Swal.fire({
                icon: 'success',
                title: 'CONGRATULATIONS!',
                text: message,
                confirmButtonText: 'OK'
            }).then(function() {
                window.location.href = 'tokenHold';
            });
        };
    </script>";
}
?>

<?php include("../close-connection.php"); ?>