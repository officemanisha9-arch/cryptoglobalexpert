<?php
include("loginCheck.php");
if (isset($_POST['walletWithdraw'])) {
	$queryAccess = mysqli_query($con, "SELECT member_id FROM meddolic_user_details 
    WHERE user_id='{$_SESSION['member_user_id']}'");
	$valAccess = mysqli_fetch_array($queryAccess);
	if (!$valAccess) {
		echo "<script>alert('Invalid session. Please log in again.'); window.top.location.href='login';</script>";
		exit;
	}
	$memberId = $valAccess['member_id'];
	$minimumPayout = $_POST['minimumPayout'];
	$trnPassword = $_POST['trnPassword'];
	$paymentId = $_POST['paymentId'];
	$d = date("Y-m-d H:i:s");
	$todayDate = date('Y-m-d');
	$investmentId = $_POST['investmentId'];
	$withdraw_amount = $_POST['withdrawAmount'];


	// Check if all fields are filled
	if ($investmentId === '' || $paymentId === '' || $trnPassword === '') {
		echo "<script>alert('Please fill in all required fields.'); window.top.location.href='walletWithdraw';</script>";
		exit;
	}

	$queryCheck = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_details where member_id='$memberId' AND trnPassword='$trnPassword'");
	$valCheck = mysqli_fetch_array($queryCheck);
	if ($valCheck[0] == 0) { ?>
		<script>
			alert("Incorrect Transaction Password!!!");
			window.top.location.href = 'walletWithdraw';
		</script>
		<?php
		exit;
	}
	$queryLast = mysqli_query($con, "SELECT COUNT(1) from meddolic_user_wallet_withdrawal_crypto WHERE member_id='$memberId' AND status=1 AND released=0");
	$valLast = mysqli_fetch_array($queryLast);
	if ($valLast[0] >= 1) { ?>
		<script>
			alert("Your Previous Request is On Pending!!!");
			window.top.location.href = "walletWithdraw";
		</script>
		<?php
		exit;
	}

	$queryWid = mysqli_query($con, "SELECT SUM(amount) as totalWid FROM meddolic_user_wallet_withdrawal_crypto WHERE member_id='$memberId' AND (released=0 OR released=1)");
	$valWid = mysqli_fetch_assoc($queryWid);
	$totalWid = $valWid['totalWid'] ?? 0;

	$queryAmount = mysqli_query($con, "SELECT SUM(investPrice) as totalInvest FROM meddolic_user_activation_details WHERE member_id='$memberId' AND status=1");
	$valAmount = mysqli_fetch_assoc($queryAmount);
	$totalInvest = $valAmount['totalInvest'] ?? 0;

	$netInvest = $totalInvest * 3;

	$netWid = $netInvest - $totalWid;

	if ($withdraw_amount > $netWid) { ?>
		<script>
			alert("❌ Withdrawal not allowed! You can withdraw up to <?= $netWid; ?> (Remaining) based on your total activation of <?= $totalInvest; ?> (Max Limit: <?= $netInvest; ?>).");
			window.top.location.href = "walletWithdraw";
		</script>
		<?php
		exit;
	}



	// Check if the user has made a withdrawal in the last 24 hours
// 	$queryLast24h = mysqli_query($con, "
//     SELECT COUNT(1) 
//     FROM meddolic_user_wallet_withdrawal_crypto 
//     WHERE member_id='$memberId' 
//       AND released=1 
//       AND date_time >= NOW() - INTERVAL 24 HOUR
// ");
// 	$valLast24h = mysqli_fetch_array($queryLast24h);

	// 	if ($valLast24h[0] >= 1) { ?>
	//
	<script>
		// 			alert("You can only make one withdrawal every 24 hours!");
		// 			window.top.location.href = "walletWithdraw";
		// 		</script>
	// <?php
	// 		exit;
// 	}


	// $result = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_wallet_withdrawal_crypto WHERE member_id='$memberId' AND CAST(withdrawal_date AS date)='$todayDate' AND (released=1 OR released=0)  ");
	// $val = mysqli_fetch_array($result);
	// if ($val[0] >= 1) {
	// 
	?>
	//
	<script>
		// 		alert("The Maximun Withdraw Limit Reached today");
		// 		history.go(-1);
		// 	
	</script>
	// <?php
	// 	exit;
	// }

	$queryWallet = mysqli_query($con, "SELECT wallet FROM meddolic_user_details WHERE member_id='$memberId'");
	$valWallet = mysqli_fetch_array($queryWallet);
	$currentWallet = $valWallet[0];
	if ($currentWallet < $withdraw_amount) { ?>
		<script>
			alert("Insufficient Balance in Your Wallet To Withdraw");
			window.top.location.href = 'walletWithdraw';
		</script>
		<?php
		exit;
	}


	// 	if ($withdraw_amount < $minimumPayout) { ?>
	//
	<script>
		// 		alert("The Minimum withdraw amount is $ <?= $minimumPayout; ?>");
		// 		history.go(-1);
		// 	</script>
	// <?php
	// 	exit;
	// }
    
    // Check if member has any active (status = 1) cashback summary left
    $check = $con->prepare("
    SELECT COUNT(*) AS cnt 
    FROM meddolic_user_cashback_income_summary 
    WHERE member_id = ? AND status = 1
");
    $check->bind_param("i", $memberId);
    $check->execute();
    $resultCheck = $check->get_result();
    $data = $resultCheck->fetch_assoc();

    if ($data['cnt'] == 0) {
        // No active cashback summary → set topup_flag = 0
        $updateTopup = $con->prepare("
        UPDATE meddolic_user_details 
        SET topup_flag = 0 
        WHERE member_id = ?
    ");
        $updateTopup->bind_param("i", $memberId);
        $updateTopup->execute();
    }


	$orderId = rand(11101, 99999) . $memberId . date('s') . date('h');

	$queryCharge = mysqli_query($con, "SELECT withdrawCharge FROM meddolic_config_misc_setting");
	$valCharge = mysqli_fetch_assoc($queryCharge);
	$withdrawCharg = $valCharge['withdrawCharge'];

	$Charge = $withdraw_amount * $withdrawCharg / 100;
	$netAmount = $withdraw_amount - $Charge;

	$queryIn = mysqli_query($con, "INSERT INTO meddolic_user_wallet_withdrawal_crypto (member_id,withdrawal_date,date_time,amount,withdrawCharge,netAmount,orderid,paymentId, wallet_type,status) VALUES ('$memberId','$todayDate','$d','$withdraw_amount','$Charge','$netAmount','$orderId','$paymentId', 1, 1)");
	$lastWithdraw = $con->insert_id;
	mysqli_query($con, "UPDATE meddolic_user_details SET wallet=wallet-'$withdraw_amount' WHERE member_id='$memberId'");

	mysqli_query($con, "INSERT INTO meddolic_user_wallet_statement (member_id,wallet_statement_id,deb_cr,amount,date_time,trn_id) VALUES ('$memberId',11,1,'$withdraw_amount','$d','$lastWithdraw')");
	?>
	<script>
		alert("Wallet Withdraw Successfully");
		window.top.location.href = "walletWithdraw";
	</script>
<?php } ?>
<?php include("../close-connection.php"); ?>