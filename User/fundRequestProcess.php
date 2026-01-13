<?php
include("loginCheck.php");
require('../PHPMailer/EncrptyModel.php');
if (isset($_POST['addFundNow'])) {
  $queryAccess = mysqli_query($con, "SELECT member_id FROM meddolic_user_details 
    WHERE user_id='{$_SESSION['member_user_id']}'");
  $valAccess = mysqli_fetch_array($queryAccess);
  if (!$valAccess) {
    echo "<script>alert('Invalid session. Please log in again.'); window.top.location.href='LoginAuth';</script>";
    exit;
  }
  $loginMemberId = $valAccess['member_id'];
  $investmentAmount = mysqli_real_escape_string($con, $_POST['requestFund']);
  $currencyId = mysqli_real_escape_string($con, $_POST['currencyId']);
  $d = date("Y-m-d H:i:s");
  $todayDate = date("Y-m-d");

  if ($investmentAmount < 10) { ?>
    <script>
      alert("Minimum Add Amount will be 10 !!!");
      window.top.location.href = "FundRequest";
    </script>
  <?php
    exit;
  }

  $queryOld = mysqli_query($con, "SELECT COUNT(1) FROM meddolic_user_invest_purchase_details WHERE memberId='$loginMemberId' AND actionType=2 AND nextPayOpen=0");
  $valOld = mysqli_fetch_array($queryOld);
  if ($valOld[0] > 0) { ?>
    <script>
      alert("Your Previous Request is on Pending!!!");
      window.top.location.href = "FundRequest";
    </script>
  <?php
    exit;
  }
  $queryDetails = mysqli_query($con, "SELECT member_id,name,phone,email_id,user_id,sponser_id FROM meddolic_user_details WHERE member_id='$loginMemberId'");
  $valDetails = mysqli_fetch_assoc($queryDetails);
  $memberId = $valDetails['member_id'];
  $name = $valDetails['name'];
  $phone = $valDetails['phone'];
  $emailId = $valDetails['email_id'];
  $userId = $valDetails['user_id'];
  $sponserId = $valDetails['sponser_id'];

  $queryCoin = mysqli_query($con, "SELECT currencyCode FROM meddolic_config_currency_list WHERE currency_id='$currencyId'");
  $valCoin = mysqli_fetch_assoc($queryCoin);
  $currencyCode = $valCoin['currencyCode'];



  //Payment Gateway Code Starts//    
  $orderId = "UTX" . time() . $memberId . "AF" . rand(0000, 9999);
  $packageName = "New Add Order Crypto Global Expert";
  $queryTemp = mysqli_query($con, "INSERT INTO meddolic_user_invest_purchase_details (`memberId`,`loginMemberId`,`name`,`phone`,`emailId`,`addDate`,`orderId`,`packagePrice`,`actionType`) VALUES ('$memberId','$loginMemberId','$name','$phone','$emailId','$d','$orderId','$investmentAmount',2)");
  $tempId = $con->insert_id;
  //Test Url -: https://api-sandbox.nowpayments.io/v1/payment
  //Live Url -: https://api.nowpayments.io/v1/payment
  $curl = curl_init();
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://api.nowpayments.io/v1/payment',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => '{
    "price_amount": "' . $investmentAmount . '",
    "price_currency": "usd",
    "pay_currency": "' . $currencyCode . '",
    "ipn_callback_url": "https://tradeorbit.world/returnNowPaymentApi",
    "order_id": "' . $orderId . '",
    "order_description": "' . $packageName . '"
  }',
    CURLOPT_HTTPHEADER => array(
      'x-api-key: 9BDAE8F-4RR40GG-JE806M5-HTJ00PA',
      'Content-Type: application/json'
    ),
  ));

  $returnResponse = curl_exec($curl);
  $paymentData = json_decode($returnResponse, true);

  // print_r($paymentData);
  $paymentId = $paymentData['payment_id'];
  $paymentStatus = $paymentData['payment_status'];
  $payAddress = $paymentData['pay_address'];
  $priceAmount = $paymentData['price_amount'];
  $priceCurrency = $paymentData['price_currency'];
  $payAmount = $paymentData['pay_amount'];
  $payCurrency = $paymentData['pay_currency'];
  $amountReceived = $paymentData['amount_received'];
  $returnOrderId = $paymentData['order_id'];
  $createdAt = $paymentData['created_at'];
  $updatedAt = $paymentData['updated_at'];
  $purchaseId = $paymentData['purchase_id'];

  mysqli_query($con, "UPDATE meddolic_user_invest_purchase_details SET paymentId='$paymentId',paymentStatus='$paymentStatus',payAddress='$payAddress',priceAmount='$priceAmount',priceCurrency='$priceCurrency',payAmount='$payAmount',payCurrency='$payCurrency',amountReceived='$amountReceived',createdTime='$createdAt',updateTime='$updatedAt',purchaseId='$purchaseId' WHERE orderId='$returnOrderId'");
  curl_close($curl);
  //Payment Gateway Code Ends// 
  ?>
  <script>
    window.top.location.href = "fundRequestSuccessNew?orderId=<?= $returnOrderId ?>";
  </script>
<?php } ?>
<?php include("../close-connection.php"); ?>