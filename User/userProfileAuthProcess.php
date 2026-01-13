<?php
include("loginCheck.php");
if (isset($_POST['profileUpdate'])) {
    $queryAccess = mysqli_query($con, "SELECT member_id FROM meddolic_user_details 
    WHERE user_id='{$_SESSION['member_user_id']}'");
    $valAccess = mysqli_fetch_array($queryAccess);
    if (!$valAccess) {
        echo "<script>alert('Invalid session. Please log in again.'); window.top.location.href='LoginAuth';</script>";
        exit;
    }
    $memberId = $valAccess['member_id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $emailId = $_POST['emailId'];
    $countryId = $_POST['countryId'];

    $d = date("Y-m-d H:i:s");
    mysqli_query($con, "UPDATE meddolic_user_details SET name='$name',email_id='$emailId',phone='$phone' WHERE member_id='$memberId'"); ?>
    <script>
        alert("Profile Updated Successfully!!!");
        window.top.location.href = "profileUpdate";
    </script>
    <?php }
if (isset($_POST['addWalletAddress'])) {

    // 1️⃣ Session se user check
    if (!isset($_SESSION['member_user_id'])) {
        echo "<script>
            alert('Session expired. Please login again.');
            window.location.href='LoginAuth';
        </script>";
        exit;
    }

    // 2️⃣ Member ID nikalo
    $userId = mysqli_real_escape_string($con, $_SESSION['member_user_id']);
    $queryAccess = mysqli_query($con, "
        SELECT member_id 
        FROM meddolic_user_details 
        WHERE user_id = '$userId'
        LIMIT 1
    ");

    if (!$queryAccess || mysqli_num_rows($queryAccess) == 0) {
        echo "<script>
            alert('Invalid user.');
            window.location.href='LoginAuth';
        </script>";
        exit;
    }

    $valAccess = mysqli_fetch_assoc($queryAccess);
    $memberId  = $valAccess['member_id'];

    // 3️⃣ Form values
    $currencyId    = mysqli_real_escape_string($con, $_POST['currencyId']);
    $walletAddress = mysqli_real_escape_string($con, $_POST['walletAddress']);
    $addDate       = date("Y-m-d H:i:s");

    // 4️⃣ Check duplicate (same user + same currency)
    $check = mysqli_query($con, "
        SELECT payment_id 
        FROM meddolic_user_wallet_address_details
        WHERE member_id = '$memberId'
          AND currency_id = '$currencyId'
        LIMIT 1
    ");

    if (mysqli_num_rows($check) > 0) {
        echo "<script>
            alert('You have already added a wallet address for this currency.');
            window.location.href='walletAddressAdd';
        </script>";
        exit;
    }

    // 5️⃣ Insert wallet address
    $insert = mysqli_query($con, "
        INSERT INTO meddolic_user_wallet_address_details
        (currency_id, member_id, walletAddress, addDate)
        VALUES
        ('$currencyId', '$memberId', '$walletAddress', '$addDate')
    ");

    if ($insert) {
        echo "<script>
            alert('Wallet Address Added Successfully');
            window.location.href='walletAddressAdd';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Something went wrong. Please try again.');
            window.location.href='walletAddressAdd';
        </script>";
        exit;
    }
}
if (isset($_POST['changeLogin'])) {
    $queryAccess = mysqli_query($con, "SELECT member_id FROM meddolic_user_details 
    WHERE user_id='{$_SESSION['member_user_id']}'");
    $valAccess = mysqli_fetch_array($queryAccess);
    if (!$valAccess) {
        echo "<script>alert('Invalid session. Please log in again.'); window.top.location.href='LoginAuth';</script>";
        exit;
    }
    $memberId = $valAccess['member_id'];
    $password = $_POST['password'];
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];

    $d = date("Y-m-d H:i:s");
    // $emailOtp=md5($_POST['emailOtp']);
    // 	$actualOtp=$_SESSION['passOTP'];

    if ($password2 != $password1) { ?>
        <script>
            alert("New Login passwords do not match!!!");
            window.top.location.href = 'Changepass';
        </script>
    <?php
        exit;
    }
    $result = mysqli_query($con, "SELECT count(*) FROM meddolic_user_details WHERE member_id='$memberId' AND password='$password'");
    $val = mysqli_fetch_array($result);
    if ($val[0] == 0) { ?>
        <script>
            alert("Incorrect Current Login password!!!");
            window.top.location.href = 'Changepass';
        </script>
    <?php
        exit;
    }



    $result1 = mysqli_query($con, "UPDATE meddolic_user_details SET password='$password1' WHERE member_id='$memberId'");
    if ($result1) {
        unset($_SESSION['user_member_id']);
        unset($_SESSION['member_user_id']);
        unset($_SESSION['member_password']); ?>
        <script>
            alert("Login Password Updated Successfully!!!\nNow please login again with new password. ");
            window.top.location.href = 'Changepass';
        </script>
    <?php
    }
}
if (isset($_POST['changeTrn'])) {
    $queryAccess = mysqli_query($con, "SELECT member_id FROM meddolic_user_details 
    WHERE user_id='{$_SESSION['member_user_id']}'");
    $valAccess = mysqli_fetch_array($queryAccess);
    if (!$valAccess) {
        echo "<script>alert('Invalid session. Please log in again.'); window.top.location.href='LoginAuth';</script>";
        exit;
    }
    $memberId = $valAccess['member_id'];
    $password = $_POST['password'];
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];
    $d = date("Y-m-d H:i:s");
    if ($password2 != $password1) { ?>
        <script>
            alert("New Login passwords do not match!!!");
            window.top.location.href = 'ChangeTransactionpass';
        </script>
    <?php
        exit;
    }

    $result = mysqli_query($con, "SELECT count(*) FROM meddolic_user_details WHERE member_id='$memberId' AND trnPassword='$password'");
    $val = mysqli_fetch_array($result);
    if ($val[0] == 0) { ?>
        <script>
            alert("Incorrect Current Transaction password!!!");
            window.top.location.href = 'ChangeTransactionpass';
        </script>
    <?php
        exit;
    }

    $result1 = mysqli_query($con, "UPDATE meddolic_user_details SET trnPassword='$password1' WHERE member_id='$memberId'");
    if ($result1) { ?>
        <script>
            alert("Transaction Password Updated Successfully!!!");
            window.top.location.href = 'ChangeTransactionpass';
        </script>
<?php
    }
}
?>
<?php include("../close-connection.php"); ?>