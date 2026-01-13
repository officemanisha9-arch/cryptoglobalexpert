<?php 
include("loginCheck.php");
require_once('../PHPMailer/EncrptyModel.php');
require('authIncomeFunction.php');
if(isset($_POST['packageSubmit'])){
    $packagePrice=$_POST['packagePrice'];
    $packageId=$_POST['packageId'];
    $loginMemberId=$_POST['memberId'];
    $d=date("Y-m-d H:i:s");
    $todayDate=date("Y-m-d");

    $resultUser=mysqli_query($con,"SELECT * FROM meddolic_user_details WHERE member_id='$loginMemberId'");
    if(!mysqli_num_rows($resultUser)) { ?>
        <script>
            alert("Invalid User Id!!!");
            window.top.location.href="Dashboard";
        </script>
        <?php
        exit;
    }  
    $queryIncome=mysqli_query($con,"SELECT packageId,packagePrice,roiPercent,investReturn,packageType FROM meddolic_config_package_list WHERE packageId='$packageId'");
    $valIncome=mysqli_fetch_assoc($queryIncome);
    $packageId=$valIncome['packageId'];
    $packagePrice=$valIncome['packagePrice'];
    $roiPercent=$valIncome['roiPercent'];
    $investReturn=$valIncome['investReturn'];
    $packageType=$valIncome['packageType'];

    $queryWallet=mysqli_query($con,"SELECT fundWallet,offSetWallet FROM meddolic_user_details WHERE member_id='$loginMemberId'");
    $valWallet=mysqli_fetch_array($queryWallet);
    $currentWallet=$valWallet[0];
    $offSetWallet=$valWallet[1];
    if($offSetWallet>0){
        $usedBalance=$packagePrice*20/100;
        if($offSetWallet>$usedBalance){
            $finalOffSetDebit=$usedBalance;
        }else{
            $finalOffSetDebit=$offSetWallet;
        }
    }else{
        $finalOffSetDebit=0;
    }
    if($packagePrice>$finalOffSetDebit){
        $fundDebit=$packagePrice-$finalOffSetDebit;
    }else{
        $fundDebit=0;
        $finalOffSetDebit=$packagePrice;
    }
    if($fundDebit>0){
        if($currentWallet<=0){ ?>
            <script>
                alert("Insufficient Balance in Wallet to Purchase");
                window.top.location.href="FundRequest.php";
            </script>
            <?php
            exit;
        }
        if($currentWallet<$fundDebit){ ?>
            <script>
                alert("Insufficient Balance in Wallet to Purchase");
                window.top.location.href="Dashboard";
            </script>
            <?php
            exit;
        }
    }
    $queryConfig=mysqli_query($con,"SELECT referralPercent FROM meddolic_config_misc_setting");
    $valConfig=mysqli_fetch_assoc($queryConfig);
    $referralPercent=$valConfig['referralPercent'];

    $queryDetails=mysqli_query($con,"SELECT a.member_id,a.sponser_id,a.currentBonus,a.currentRank,a.topup_flag,b.topup_flag AS sponserTop FROM meddolic_user_details a, meddolic_user_details b WHERE a.member_id='$loginMemberId' AND a.sponser_id=b.member_id");
    $valDetails=mysqli_fetch_assoc($queryDetails);
    $memberId=$valDetails['member_id'];
    $sponserId=$valDetails['sponser_id'];
    $currentBonus=$valDetails['currentBonus'];
    $nextBonus=$currentBonus+1;
    $currentRank=$valDetails['currentRank'];
    $nextRank=$currentRank+1;
    $topupFlag=$valDetails['topup_flag'];
    $sponserTopup=$valDetails['sponserTop'];

    //Activation & Update Code Starts//
    mysqli_query($con,"UPDATE meddolic_user_details SET fundWallet=fundWallet-'$fundDebit',offSetWallet=offSetWallet-'$finalOffSetDebit' WHERE member_id='$loginMemberId'");
    if($fundDebit>0){
        mysqli_query($con,"INSERT INTO meddolic_user_wallet_statement (`member_id`,`wallet_statement_id`,`deb_cr`, `amount`, `date_time`,`trn_id`) VALUES ('$loginMemberId',7,1,'$fundDebit','$d','$memberId')");
    }
    if($finalOffSetDebit>0){
        mysqli_query($con,"INSERT INTO meddolic_user_wallet_statement (`member_id`,`wallet_statement_id`,`deb_cr`, `amount`, `date_time`,`trn_id`) VALUES ('$loginMemberId',14,1,'$finalOffSetDebit','$d','$memberId')");
    }
 
    //Activation & Update Code Ends//

    //ROI Income Code Starts//
    $dueDate=date('Y-m-d H:i:s', strtotime($d. ' +5 minutes'));
    $dailyIncome=$packagePrice*$roiPercent/100;
    $maturityAmount=$packagePrice*$investReturn;

    $queryCash=mysqli_query($con,"INSERT INTO meddolic_user_cashback_income_summary (`memberId`,`loginMemberId`,`tradePercent`,`dailyIncome`,`investAmount`,`packageId`,`maturityAmount`,`dateTime`,`dueDate`,`packageType`) VALUES ('$memberId','$loginMemberId','$roiPercent','$dailyIncome','$packagePrice','$packageId','$maturityAmount','$d','$dueDate','$packageType')");
    $summaryId=$con->insert_id;
    //ROI Income Code Ends//

    //Direct Income Code Starts
    mysqli_query($con,"INSERT INTO meddolic_user_activation_details (`member_id`,`sponser_id`,`packageId`,`investPrice`,`date_time`,`activate_by`) VALUES ('$memberId','$sponserId','$packageId','$packagePrice','$d','$loginMemberId')");
   
    // if($sponserTopup==1){
    //     referralIncome($con,$sponserId,$memberId,$referralPercent,$packagePrice,$packageId,$d);
    // }
    //Direct Income Code Starts
    
    //Bonus Income Code Starts
    if($nextBonus<=7){
        $queryBo=mysqli_query($con,"SELECT bonusIncome,bonusBus FROM meddolic_config_bonus_income WHERE bonusId='$nextBonus'");
        $valBo=mysqli_fetch_assoc($queryBo);
        $bonusIncome=$valBo['bonusIncome'];
        $bonusBus=$valBo['bonusBus'];
        releaseBonusIncome($con,$memberId,$nextBonus,$bonusIncome,$bonusBus,$d);
    }
    //Bonus Income Code Ends

    //Reward Rank Income Code Starts
    if($nextRank<=5){
        $queryRe=mysqli_query($con,"SELECT rewardPercent,teamBusiness,directNeed,rankNeed FROM meddolic_config_reward_income WHERE rewardId='$nextRank'");
        $valRe=mysqli_fetch_assoc($queryRe);
        $rewardPercent=$valRe['rewardPercent'];
        $teamBusiness=$valRe['teamBusiness'];
        $directNeed=$valRe['directNeed'];
        $rankNeed=$valRe['rankNeed'];
        releaseRank($con,$memberId,$nextRank,$rewardPercent,$teamBusiness,$directNeed,$rankNeed,$d);
    }
    relayUserLoop($con,$memberId,$d);
    //Reward Rank Income Code Ends
    echo "<script>alert('Congratulation...Re-Purchase Package Purchased Successfully!!!');window.top.location.href='Order';</script>"; 
} ?>
<?php include("../close-connection.php"); ?>