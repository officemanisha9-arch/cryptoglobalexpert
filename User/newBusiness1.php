<!DOCTYPE html>
<html data-dpr="1" style="font-size:37.5px;">

<?php
require_once("loginCheck.php");
require_once("Include/Head.php");
require_once("Include/Header.php");
require_once("authIncomeFunction.php");

/* ===============================
   DATE RANGE
================================ */
$dueDate = null;

$stmt = $con->prepare("
    SELECT dueDate 
    FROM meddolic_user_reward_summary 
    WHERE memberId = ? AND rewardStatus = 2
    LIMIT 1
");
$stmt->bind_param("i", $memberId);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    $dueDate = $row['dueDate'];
}

$startDate = $dueDate
    ? date('Y-m-d H:i:s', strtotime($dueDate))
    : date('Y-m-d 00:00:00');

$endDate = date('Y-m-d H:i:s', strtotime($startDate . '+10 days'));
?>

<link rel="stylesheet" href="assets/css/customAcctRecord.css">

<body style="font-size:12px;padding-top:0;">
    <div id="app" style="background:#333;">
        <div class="main">

            <!-- HEADER -->
            <div class="header" style="background:#212529;">
                <p style="color:#fff;">New Business</p>
            </div>

            <!-- TABLE -->
            <div class="container-fluid mt-2">
                <div class="card col-12">
                    <div class="card-body p-0">
                        <div class="table-responsive">

                            <table class="table table-bordered table-hover table-custom">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User ID</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Business Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $count = 0;

                                    $sql = "SELECT 
                                    a.netPackagePrice,
                                    a.date_time,
                                    a.status,
                                    b.user_id,
                                    b.name,
                                    'SELF' AS income_type
                                FROM meddolic_user_cashback_income_summary a
                                INNER JOIN meddolic_user_details b
                                    ON b.member_id = a.member_id
                                WHERE a.member_id = ?
                                  AND a.date_time BETWEEN ? AND ?

                                UNION ALL

                                SELECT 
                                    a.netPackagePrice,
                                    a.date_time,
                                    a.status,
                                    b.user_id,
                                    b.name,
                                    'TEAM' AS income_type
                                FROM meddolic_user_cashback_income_summary a
                                INNER JOIN meddolic_user_child_ids c
                                    ON a.member_id = c.child_id
                                INNER JOIN meddolic_user_details b
                                    ON b.member_id = a.member_id
                                WHERE c.member_id = ?
                                  AND a.date_time BETWEEN ? AND ?

                                ORDER BY date_time DESC
                            ";

                                    $stmt = $con->prepare($sql);
                                    $stmt->bind_param(
                                        "ississ",
                                        $memberId,
                                        $startDate,
                                        $endDate,
                                        $memberId,
                                        $startDate,
                                        $endDate
                                    );
                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    while ($row = $result->fetch_assoc()) {
                                        $count++;

                                        $status = ($row['status'] == 1)
                                            ? "<span class='badge badge-primary'>RUNNING</span>"
                                            : "<span class='badge badge-success'>COMPLETED</span>";

                                        $typeBadge = ($row['income_type'] === 'SELF')
                                            ? "<span class='badge badge-dark'>SELF</span>"
                                            : "<span class='badge badge-info'>TEAM</span>";
                                        ?>
                                        <tr>
                                            <td><?= $count ?></td>
                                            <td><?= htmlspecialchars($row['user_id']) ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= $typeBadge ?></td>
                                            <td>
                                                <span class="badge badge-success">
                                                    <?= number_format($row['netPackagePrice'], 2) ?> $
                                                </span>
                                            </td>
                                            <td><?= date("d-m-Y H:i:s", strtotime($row['date_time'])) ?></td>
                                            <td><?= $status ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php require_once("Include/Footer.php"); ?>
</body>

</html>