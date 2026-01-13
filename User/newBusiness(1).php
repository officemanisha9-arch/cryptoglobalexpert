<!DOCTYPE html>
<html data-dpr="1" style="font-size:37.5px;">

<?php
require_once("loginCheck.php");
require_once("Include/Head.php");
require_once("Include/Header.php");

/* ===============================
   DATE RANGE
================================ */
$dueDate = null;

$stmt = $con->prepare("
    SELECT dueDate 
    FROM meddolic_user_reward_summary 
    WHERE memberId = ? AND rewardStatus = 1
    LIMIT 1
");
$stmt->bind_param("i", $memberId);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    $dueDate = $row['dueDate'];
}

$endDate = $dueDate;
$startDate = date('Y-m-d H:i:s', strtotime($startDate . '-10 minutes'));
// $startDate = date('Y-m-d H:i:s', strtotime($startDate . '-10 days'));

/* ===============================
   TOTAL BUSINESS CALCULATION
================================ */
$totalBusiness = 0;

$totalSql = "
    SELECT SUM(netPackagePrice) AS total_amount FROM (
        SELECT a.netPackagePrice
        FROM meddolic_user_cashback_income_summary a
        WHERE a.member_id = ?
          AND a.date_time BETWEEN ? AND ?

        UNION ALL

        SELECT a.netPackagePrice
        FROM meddolic_user_cashback_income_summary a
        INNER JOIN meddolic_user_child_ids c
            ON a.member_id = c.child_id
        WHERE c.member_id = ?
          AND a.date_time BETWEEN ? AND ?
    ) x
";

$totalStmt = $con->prepare($totalSql);
$totalStmt->bind_param(
    "ississ",
    $memberId,
    $startDate,
    $endDate,
    $memberId,
    $startDate,
    $endDate
);
$totalStmt->execute();
$totalRes = $totalStmt->get_result();

if ($row = $totalRes->fetch_assoc()) {
    $totalBusiness = $row['total_amount'] ?? 0;
}
?>

<link rel="stylesheet" href="assets/css/customAcctRecord.css">

<body style="font-size:12px;padding-top:0;">
    <div id="app" style="background:#333;">
        <div class="main">

            <!-- HEADER -->
            <div class="header" style="background:#212529;">
                <div class="goback" style="color:#fff!important">
                    <span onclick="window.location.href='myAssets.php'" class="icon iconfont icon-fanhui"
                        style="font-size:14px;"></span>
                </div>
                <p style="color:#fff!important">New Business</p>
            </div>

            <!-- TOTAL BUSINESS CARD -->
            <div class="container-fluid mt-3">
                <div class="item trade-bg-card">
                    <div class="l_right">
                        <a href="#" style="text-decoration:none; display: flex;
    justify-content: center;">
                            <div class="l_meta">
                                <div class="metal">
                                    <span class="l_desc">
                                        <h3 style="color:#fff;font-size: 15px;font-weight: 600;">Total Business:
                                            <span style="color:#ffb30f;font-size: 15px;font-weight: 600;"> $
                                                <?= isset($totalBusiness) ? $totalBusiness : '0.00'; ?>
                                            </span>
                                        </h3>
                                    </span>

                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="container-fluid">
                <div class="card col-12">
                    <div class="card-body p-0">
                        <div class="table-responsive">

                            <table id="basicTable1" class="table table-bordered table-hover table-custom">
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

                                    $sql = "
                                SELECT 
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