<br><br><br>
<center>
	<h2>Processing your request!!!</h2>
	<h3>Please do not press back or refresh!!!</h3>
</center>
<?php
include("loginCheck.php");
require('../PHPMailer/EncrptyModel.php');
if (isset($_POST['fundTransfer'])) {
	$queryAccess = mysqli_query($con, "SELECT member_id FROM meddolic_user_details 
    WHERE user_id='{$_SESSION['member_user_id']}'");
	$valAccess = mysqli_fetch_array($queryAccess);
	if (!$valAccess) {
		echo "<script>alert('Invalid session. Please log in again.'); window.top.location.href='LoginAuth';</script>";
		exit;
	}
	$loginMemberId = $valAccess['member_id'];
	$user_id1 = $_POST['sponser_id'];
	$amount = $_POST['amount'];
	$trnPassword = $_POST['trnPassword'];
	$incomeWallet = $_POST['incomeWallet'];
	$fundWallet = $_POST['fundWallet'];
	$minimumPayout = $_POST['minimumPayout'];
	$d = date("Y-m-d H:i:s");
	$todayDate = date("Y-m-d");

	if ($amount <= 0) { ?>
		<script>
			alert("Invalid Amount Enter!!!");
			window.top.location.href = "interTransfer";
		</script>
		<?php
		exit;
	}
	// if ($amount < $minimumPayout) { ?>
	//
	<script>
		// 		alert("The Minimum Transfer amount is $ <?= $minimumPayout; ?>");
		// 		history.go(-1);
		// 	</script>
	// <?php
	// 	exit;
	// }

	$queryCheck = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_details WHERE member_id='$loginMemberId' AND trnPassword='$trnPassword'");
	$valCheck = mysqli_fetch_array($queryCheck);
	if ($valCheck[0] == 0) { ?>
		<script>
			alert("Incorrect Transaction Password!!!");
			window.top.location.href = 'interTransfer';
		</script>
		<?php
		exit;
	}
	$resultFund = mysqli_query($con, "SELECT wallet FROM meddolic_user_details WHERE member_id='$loginMemberId' AND wallet>='$amount'");
	if (!mysqli_num_rows($resultFund)) { ?>
		<script>
			alert("Insufficient Balance in Income Wallet to Transfer!!!");
			window.top.location.href = "interTransfer";
		</script>
		<?php
		exit;
	}



	mysqli_query($con, "UPDATE meddolic_user_details SET wallet=wallet-'$amount',fundWallet=fundWallet+'$amount' WHERE member_id='$loginMemberId'");

	$queryIn = mysqli_query($con, "INSERT INTO meddolic_user_income_wallet_transfer(`memberId`,`transferAmount`,`transferCharge`,`depositAmount`,`transferDate`,`incomeWallet`,`fundWallet`) VALUES ('$loginMemberId','$amount','$withdrawCharge','$amount','$d','$incomeWallet','$fundWallet')");
	$trfId = $con->insert_id;

	mysqli_query($con, "INSERT INTO meddolic_user_wallet_statement (`member_id`,`wallet_statement_id`,`deb_cr`,`amount`,`date_time`,`trn_id`) VALUES ('$loginMemberId',9,1,'$amount','$d','$trfId')"); ?>
	<script>
		alert("Fund Transfer Successfully!!!");
		window.top.location.href = "interTransfer";
	</script>
<?php } ?>
<?php include("../close-connection.php"); ?>