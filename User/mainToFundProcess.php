<br><br><br>
<center>
<h2>Processing your request!!!</h2>
<h3>Please do not press back or refresh!!!</h3>
</center>
<?php 
require('authIncomeFunction.php');
include("loginCheck.php");
require('../PHPMailer/EncrptyModel.php');
if(isset($_POST['fundTransfer'])){
	    $queryAccess = mysqli_query($con, "SELECT member_id FROM meddolic_user_details 
    WHERE user_id='{$_SESSION['member_user_id']}'");
	$valAccess = mysqli_fetch_array($queryAccess);
	  if(!$valAccess){
        echo "<script>alert('Invalid session. Please log in again.'); window.top.location.href='login';</script>";
        exit;
    }
	$loginMemberId = $valAccess['member_id'];
	$user_id1=$_POST['sponser_id']; 
	$amount=$_POST['amount'];
	$trnPassword=$_POST['trnPassword'];
	$incomeWallet=$_POST['incomeWallet'];
	$fundWallet=$_POST['fundWallet'];
	$minTransfer=$_POST['minTransfer'];
	$d=date("Y-m-d H:i:s");
	$todayDate=date("Y-m-d");

	if($amount<=0){ ?>
		<script>
			alert("Invalid Amount Enter!!!");
	    	window.top.location.href="mainToFund";
		</script>
		<?php
		exit;
	}
	if($amount<$minTransfer){ ?>
		<script>
			alert("The Minimum Transfer amount is Rs <?=$minTransfer?>");
			window.top.location.href='mainToFund';
		</script>
		<?php
		exit;
	}

	$queryCheck=mysqli_query($con,"SELECT COUNT(1) FROM meddolic_user_details WHERE member_id='$loginMemberId' AND trnPassword='$trnPassword'");
	$valCheck=mysqli_fetch_array($queryCheck);
	if($valCheck[0]==0) { ?>
	    <script>
	      alert("Incorrect Transaction Password!!!");
	      window.top.location.href='mainToFund';
	    </script>
	    <?php
	    exit;
	}
	$resultFund=mysqli_query($con,"SELECT wallet FROM meddolic_user_details WHERE member_id='$loginMemberId' AND wallet>='$amount'");
	if(!mysqli_num_rows($resultFund)){ ?>
		<script>
		alert("Insufficient Balance in Income Wallet to Transfer!!!");
	    window.top.location.href="mainToFund";
		</script>
		<?php
		exit;
	}

	mysqli_query($con,"UPDATE meddolic_user_details SET wallet=wallet-'$amount',fundWallet=fundWallet+'$amount' WHERE member_id='$loginMemberId'");
	$queryIn=mysqli_query($con,"INSERT INTO meddolic_user_income_wallet_transfer(`memberId`,`transferAmount`,`depositAmount`,`transferDate`,`incomeWallet`,`fundWallet`) VALUES ('$loginMemberId','$amount','$amount','$d','$incomeWallet','$fundWallet')");
	$trfId=$con->insert_id;

	mysqli_query($con,"INSERT INTO meddolic_user_wallet_statement (`member_id`,`wallet_statement_id`,`deb_cr`,`amount`,`date_time`,`trn_id`) VALUES ('$loginMemberId',9,1,'$amount','$d','$trfId')");
	

// 	income code
$investmentAmount=$amount;
$queryIncome = mysqli_query($con, "
    SELECT * 
    FROM meddolic_config_package_list 
    WHERE '$amount' BETWEEN startPackage AND endPackage
    LIMIT 1
");

if (mysqli_num_rows($queryIncome) > 0) {
    $valIncome = mysqli_fetch_assoc($queryIncome);
    $packageId      = $valIncome['packageId'];
    $returnPercent  = $valIncome['returnRoi'];
     $welcome_bonus = $valIncome['welcome_bonus'];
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
//   mysqli_query($con, "UPDATE meddolic_user_details SET fundWallet=fundWallet+'$investmentAmount' WHERE member_id='$memberId'");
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
    incomeEntry($con, $sponserId, $welncomeId, $referralIncome, 21, $d);
  }
  //Cash Back Income Code Ends

  releaseReferralIncome($con, $sponser_id, $sponserTopup, $topupFlag, $memberId, $investmentAmount, $packageId, $d);
//   releaseLevelIncome($con, $topup_flag, $memberId, $investmentAmount, $packageId, $d);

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

// 	income code
	?>
	<script>
	  alert("Fund Transfer Successfully!!!");
	  window.top.location.href="mainToFund";
	</script>
<?php } ?>
<?php include("../close-connection.php"); ?>