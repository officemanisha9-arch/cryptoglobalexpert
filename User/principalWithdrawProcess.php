<?php 
include("loginCheck.php");
if(isset($_POST['principalWithdraw'])){
	$memberId=$_POST['memberId'];
	$amount=$_POST['amount'];
	$paymentId=$_POST['paymentId'];

	$d=date("Y-m-d H:i:s");
	$todayDate=date('Y-m-d');


	$queryOld=mysqli_query($con,"SELECT COUNT(1) FROM meddolic_user_principal_invest_withdraw WHERE memberId='$memberId' AND (released=4 OR released=0)");
	$valOld=mysqli_fetch_array($queryOld);
	if($valOld[0]>=1){ ?>
		<script>
			alert("Your Previous Withdraw is in Process!!!");
			history.go(-1);
		</script>
		<?php
		exit;
	}



	$queryInvest=mysqli_query($con,"SELECT SUM(investAmount) FROM meddolic_user_cashback_income_summary WHERE memberId='$memberId' AND investStatus=1");
    $valInvest=mysqli_fetch_array($queryInvest);
    $totalInvest=$valInvest[0];
    if($totalInvest=="" || $totalInvest==0){ ?>
		<script>
			alert("Invalid Request!!!");
			history.go(-1);
		</script>
		<?php
		exit;
    }

	$orderId=rand(11101,99999).$memberId.date('s').date('h');

	$queryIn=mysqli_query($con,"INSERT INTO meddolic_user_principal_invest_withdraw (`memberId`,`withdrawalDate`,`dateTime`,`amount`,`orderId`,`walletId`) VALUES ('$memberId','$todayDate','$d','$totalInvest','$orderId','$paymentId')");
	
	$lastWithdraw=$con->insert_id; ?> 
	<script>
		alert("Pricipal Amount Withdraw Successfully");
		window.top.location.href="principalWithdrawStatus";
	</script>
<?php } ?>
<?php include("../close-connection.php"); ?>
