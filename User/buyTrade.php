<?php
require_once("loginCheck.php");
require_once('authIncomeFunction.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trades = json_decode($_POST['trades'], true);
    $imageUrl = $_POST['randomImageUrl'] ?? '';
    $memberId = $_POST['memberId'] ?? 0;
    $d = date("Y-m-d H:i:s");
    $todayDate = date("Y-m-d");

    $result = mysqli_query($con, "SELECT summary_id,packageId,dueDate,netPackagePrice FROM meddolic_user_cashback_income_summary WHERE dueDate<='$d' AND status=1 AND member_id='$memberId' ORDER BY summary_id ASC");
    while ($valIn = mysqli_fetch_assoc($result)) {
        $summaryId = $valIn['summary_id'];
        $packageId = $valIn['packageId'];
        $dueDate = $valIn['dueDate'];
        $netPackagePrice = $valIn['netPackagePrice'];

        $queryIncome = mysqli_query($con, "SELECT * FROM meddolic_config_package_list WHERE packageId='$packageId'");
        $valIncome = mysqli_fetch_assoc($queryIncome);
        $returnPercent = $valIncome['returnRoi'];


        $finalRoiIn = $netPackagePrice * $returnPercent / 100;
        $pkgQuery1 = mysqli_query($con, " SELECT COUNT(1) AS entrycount FROM `meddolic_user_cashback_income_summary` WHERE `member_id`='$memberId' AND status=1");
        $pkgData1 = mysqli_fetch_assoc($pkgQuery1);
        $entryCount = $pkgData1['entrycount'];

        $pkgQuery2 = mysqli_query($con, " SELECT COUNT(1) AS insertCount FROM `meddolic_user_cashback_income_details` WHERE member_id='$memberId' AND CAST(date_time AS date)='$todayDate'");
        $pkgData2 = mysqli_fetch_assoc($pkgQuery2);
        $insertCount = $pkgData2['insertCount'];

        $nextDueDate = date('Y-m-d H:i:s', strtotime($d . ' +10 minutes'));
        // $nextDueDate = date('Y-m-d H:i:s', strtotime($d . ' +24 hour'));
        if ($entryCount >= $insertCount) {
            if ($finalRoiIn > 0) {
                $stmt = $con->prepare("
                INSERT INTO meddolic_user_cashback_income_details 
                (member_id, summary_id, incomeAmount, randomImageUrl, status, date_time)
                VALUES (?, ?, ?, ?, 0, ?)
            ");
                $stmt->bind_param("ssdss", $memberId, $summaryId, $finalRoiIn, $imageUrl, $d);
                $stmt->execute();
                $stmt->close();
            }

            mysqli_query($con, "UPDATE meddolic_user_cashback_income_summary SET dueDate='$nextDueDate' WHERE member_id='$memberId' AND summary_id='$summaryId'");
        }
    }
    if ($stmt) {
        echo "All trades purchased successfully!";
        exit;
    } else {
        echo " Trade failed . ";
        exit;
    }
}
