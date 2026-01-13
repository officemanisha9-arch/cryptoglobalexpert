<?php include("../conection.php");
require_once('../User/authIncomeFunction.php');

$d = date("Y-m-d H:i:s");
$todayDate = date("Y-m-d", strtotime($d));
ini_set('memory_limit', '-1');
$hour = date("H");


$result = mysqli_query($con, "SELECT incomeDay,summaryId,memberId,dueDate,investToken,packageId FROM meddolic_user_cashback_income_summary WHERE  dueDate<='$d' AND investStatus=1 ORDER BY summaryId ASC");
while ($valIn = mysqli_fetch_assoc($result)) {
    $summaryId = $valIn['summaryId'];
    $memberId = $valIn['memberId'];
    $dueDate = $valIn['dueDate'];
    $packagePrice = $valIn['investToken'];
    $packageId = $valIn['packageId'];
    $incomeDay = $valIn['incomeDay'];

    $querySlab = mysqli_query($con, "SELECT returnPercent FROM meddolic_config_package_list where packageStatus=1 AND packageId='$packageId'");
    $valSlab = mysqli_fetch_assoc($querySlab);
    $returnRoi = $valSlab['returnPercent'];


    $incomeAmount = $packagePrice * $returnRoi / 100;

    $userIncomeGet = userROIIncomeGet($con, $memberId, $summaryId);
    $totalGet = $userIncomeGet->totalGet;
    $cappingLimit = $userIncomeGet->cappingLimit;
    $totalFinal = $totalGet + $incomeAmount;
    if ($totalFinal >= $cappingLimit) {
        $finalRoiIn = $cappingLimit - $totalGet;
        $newRestBal = $cappingLimit - ($totalGet + $finalRoiIn);
    } else {
        $finalRoiIn = $incomeAmount;
        $newRestBal = $cappingLimit - ($totalGet + $finalRoiIn);
    }

    if ($finalRoiIn != 0 && $finalRoiIn != "" && $finalRoiIn > 0) {

        $queryIn = mysqli_query($con, "INSERT INTO meddolic_user_cashback_income_details (summary_id,member_id,incomeAmount,date_time) VALUES ('$summaryId','$memberId','$finalRoiIn','$d')");
        $dailyInId = $con->insert_id;
        incomeEntry($con, $memberId, $dailyInId, $finalRoiIn, 17, $d);

        // $nextDueDate = date('Y-m-d H:i:s', strtotime($d . ' +24 hours'));
        $nextDueDate = date('Y-m-d H:i:s', strtotime($d . ' +5 minutes'));
        mysqli_query($con, "UPDATE meddolic_user_cashback_income_summary SET dueDate='$nextDueDate' WHERE memberId='$memberId' AND summaryId='$summaryId'");

        // Level on roi income code start
        releaseLevelIncome($con, $memberId, $finalRoiIn, $packagePrice, $d);
        // Level on roi income code end 

    }
    if ($newRestBal <= 0) {

        mysqli_query($con, "UPDATE meddolic_user_cashback_income_summary SET investStatus=2 WHERE memberId='$memberId' AND summaryId='$summaryId'");

        $query12 = mysqli_query($con, "SELECT COUNT(`summaryId`) AS total FROM meddolic_user_cashback_income_summary WHERE memberId='$memberId' AND investStatus=1");
        $result1 = mysqli_fetch_assoc($query12);

        if ($result1['total'] == 0) {
            mysqli_query($con, "UPDATE meddolic_user_details SET topup_flag=0 WHERE member_id='$memberId'");
        }
    }
}



$result = mysqli_query($con, "SELECT summaryId,memberId,investToken,maturityAmount FROM meddolic_user_hold_token_release WHERE  dueDate<='$d' AND investStatus=1 ORDER BY summaryId ASC");
while ($valIn = mysqli_fetch_assoc($result)) {
    $summaryId = $valIn['summaryId'];
    $memberId = $valIn['memberId'];
    $packagePrice = $valIn['investToken'];
    $maturityAmount = $valIn['maturityAmount'];

    $finalRoiIn = $maturityAmount;

    if ($finalRoiIn != 0 && $finalRoiIn != "" && $finalRoiIn > 0) {

        mysqli_query($con, "UPDATE meddolic_user_hold_token_release SET investStatus=2 WHERE memberId='$memberId' AND summaryId='$summaryId'");

        mysqli_query($con, "UPDATE meddolic_user_details SET holdTokenWallet=holdTokenWallet+'$finalRoiIn' WHERE member_id='$memberId'");
    }
}

echo "E.O.F";
include("../../close-connection.php");
