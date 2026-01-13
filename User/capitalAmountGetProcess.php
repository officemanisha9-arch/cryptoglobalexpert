<?php
require_once("loginCheck.php");
$summaryId = $_GET['summaryId'] ?? '';
$memberId  = $_GET['memberId'] ?? '';
$d = date("Y-m-d H:i:s");
if (!$summaryId || !$memberId) {
    die("Invalid request");
}

// Start transaction
$con->begin_transaction();

try {

    // Lock summary row
    $q = $con->prepare("
        SELECT netPackagePrice, status ,date_time
        FROM meddolic_user_cashback_income_summary 
        WHERE summary_id = ? AND member_id = ?
        FOR UPDATE
    ");
    $q->bind_param("ii", $summaryId, $memberId);
    $q->execute();
    $res = $q->get_result();
    $row = $res->fetch_assoc();
    $dueDate = date('Y-m-d H:i:s', strtotime($row['date_time'] . ' +45 days'));

    if (!$row) {
        throw new Exception("Invalid Summary");
    }

    if ($row['status'] == 0  || $row['status'] == 2) {
        throw new Exception("Capital already transferred");
    }

    $amount = (float)$row['netPackagePrice'];
    if ($amount <= 0) {
        throw new Exception("No capital available");
    }

    if ($dueDate <= $d) {
        $charge = 10;
    } else {
        $charge = 20;
    }

    $netCharge = $amount * $charge / 100;
    $netAmount = $amount - $netCharge;
    // Add to wallet
    $stmt = $con->prepare("
        UPDATE meddolic_user_details 
        SET wallet = wallet + ? 
        WHERE member_id = ?
    ");
    $stmt->bind_param("di", $netAmount, $memberId);
    $stmt->execute();
    mysqli_query($con, "UPDATE meddolic_user_details SET fundWallet=fundWallet-'$amount' WHERE member_id='$memberId'");
    // Mark transferred
    $stmt2 = $con->prepare("
        UPDATE meddolic_user_cashback_income_summary 
        SET status = 2,
            netPackagePrice = 0
        WHERE summary_id = ?
    ");
    $stmt2->bind_param("i", $summaryId);
    $stmt2->execute();
    
    

    $con->commit();

    echo "<script>
        alert('Capital transferred successfully!');
        window.location.href='capitalAmountGet';
    </script>";
} catch (Exception $e) {

    $con->rollback();
    echo "<script>
        alert('" . $e->getMessage() . "');
        window.location.href='capitalAmountGet';
    </script>";
}
