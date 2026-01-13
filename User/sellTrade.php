<?php
require_once("loginCheck.php");
require_once('authIncomeFunction.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memberId = $_POST['member_id'] ?? '';
    $d = date("Y-m-d H:i:s");
    $todayDate = date("Y-m-d");
    if (!$memberId) {
        echo "Missing required data!";
        exit;
    }
    $result = mysqli_query($con, "SELECT summary_id,incomeAmount FROM meddolic_user_cashback_income_details WHERE status=0 AND member_id='$memberId' AND CAST(date_time AS DATE) = '$todayDate' ORDER BY summary_id ASC");
    while ($valIn = mysqli_fetch_assoc($result)) {
        $summaryId = $valIn['summary_id'];
        $dailyIncome = $valIn['incomeAmount'];
        mysqli_query($con, "UPDATE meddolic_user_details SET fundWallet=fundWallet+'$dailyIncome' WHERE member_id='$memberId'");
        $stmt2 = $con->prepare("UPDATE meddolic_user_cashback_income_summary SET netPackagePrice = netPackagePrice + ? WHERE member_id = ? AND summary_id = ?");
        $stmt2->bind_param("sds", $dailyIncome, $memberId, $summaryId);
        $stmt2->execute();
        $stmt2->close();
        $stmt = $con->prepare("UPDATE meddolic_user_cashback_income_details SET status = 1 WHERE member_id = ? AND status = 0 AND summary_id = ?  AND CAST(date_time AS DATE) ='$todayDate' ");
        $stmt->bind_param("ds", $memberId, $summaryId);
        $stmt->execute();
        $stmt->close();
    }
    echo "Trade sold successfully!";

    exit;
}
