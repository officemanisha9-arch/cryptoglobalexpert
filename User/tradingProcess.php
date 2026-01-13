<?php
require_once("loginCheck.php");
require_once("authIncomeFunction.php");

if (isset($_POST['memberId'], $_POST['incomeAmount'], $_POST['summaryId'])) {
    $memberId     = mysqli_real_escape_string($con, $_POST['memberId']);
    $summaryId    = mysqli_real_escape_string($con, $_POST['summaryId']);
    $incomeAmount = mysqli_real_escape_string($con, $_POST['incomeAmount']);
    $d            = date('Y-m-d H:i:s');

    // ✅ Fetch active mining records
    $queryNo = mysqli_query($con, "
        SELECT a.summaryId, a.packagePrice, a.dueDate 
        FROM meddolic_user_cashback_income_summary a 
        JOIN meddolic_user_details b ON a.memberId = b.member_id 
        WHERE a.memberId = '$memberId' 
          AND a.investStatus = 1 
          AND b.topup_flag = 1
    ");

    if (mysqli_num_rows($queryNo) > 0) {
        while ($valNo = mysqli_fetch_assoc($queryNo)) {
            $packagePrice = $valNo['packagePrice'];
            $dueDate      = $valNo['dueDate'];
            $summary_id   = $valNo['summaryId'];

            // ✅ Check mining time
            if (strtotime($d) < strtotime($dueDate)) {
                echo "Mining time is not yet completed. Next available: $dueDate<br>";
                continue;
            }

            // ✅ Get user income + capping
            $userIncomeGet = userAllIncomeGet($con, $memberId);
            $totalGet      = $userIncomeGet->totalGet;
            $cappingLimit  = $userIncomeGet->cappingLimit;

            // ✅ Calculate eligible income
            $totalFinal = $totalGet + $incomeAmount;
            if ($totalFinal >= $cappingLimit) {
                $finalIncomeIn = max(0, $cappingLimit - $totalGet);
            } else {
                $finalIncomeIn = $incomeAmount;
            }

            $newRestBal = $cappingLimit - ($totalGet + $finalIncomeIn);

            // ✅ Credit income if valid
            if ($finalIncomeIn > 0) {
                $query = "INSERT INTO meddolic_user_cashback_income_details(summary_id, member_id, incomeAmount, date_time) VALUES ('$summary_id', '$memberId', '$finalIncomeIn', '$d')";
                if (mysqli_query($con, $query)) {
                    $roiIncomeTxid = $con->insert_id;

                    // ✅ Main income entry
                    incomeEntry($con, $memberId, $roiIncomeTxid, $finalIncomeIn, 2, $d);

                    // ✅ Level income release
                    releaseLevelIncome($con, $memberId, $finalIncomeIn, $packagePrice, $d);


                    $queryConfigChaege = mysqli_query($con, "SELECT withdrawCharge FROM meddolic_config_misc_setting");
                    $valConfigCharge = mysqli_fetch_assoc($queryConfigChaege);
                    $withdrawCharge = $valConfigCharge['withdrawCharge'];

                    $totalCharge = $finalIncomeIn * $withdrawCharge / 100;
                    $FinelRoiIncome = $finalIncomeIn - $totalCharge;
                    mysqli_query($con, "UPDATE meddolic_user_details SET eWallet=eWallet+'$FinelRoiIncome' WHERE member_id='$memberId'");


                    // ✅ Update next due date (+2 min)
                    $nextDueDate = date('Y-m-d H:i:s', strtotime($d . ' +2 minutes'));
                    mysqli_query($con, "UPDATE meddolic_user_cashback_income_summary SET dueDate = '$nextDueDate' WHERE memberId = '$memberId' AND summaryId = '$summary_id'");

                    echo "✅ Mining Completed! Income $$finalIncomeIn credited.<br>";
                } else {
                    echo "❌ Database Error (Summary ID $summary_id): " . mysqli_error($con) . "<br>";
                }
            }

            // ✅ If capping reached, deactivate summary
            if ($newRestBal <= 0) {
                mysqli_query($con, "UPDATE meddolic_user_cashback_income_summary  SET investStatus = 2 WHERE memberId = '$memberId' AND summaryId = '$summary_id'");
            }
        }
    } else {
        echo "❌ Invalid or inactive mining record!";
    }
} else {
    echo "❌ Invalid Request!";
}
