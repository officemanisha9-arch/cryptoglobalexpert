<?php include('../../conection.php');

$payment_id = $_POST['paymentId'];

$queryDetails = mysqli_query($con, "SELECT * FROM meddolic_config_payment_details WHERE payment_id='$payment_id'");
$valDetails = mysqli_fetch_assoc($queryDetails); ?>
<div class="box">
  <div class="card-header"> <?= $valDetails['paymentName'] ?> </div>
  <!-- <div class="card-body"> -->
  <div class="row">
    <div class="col-md-12">
      <textarea type='text' class="form-control" readonly onclick="copyTronLink()"
        id="tronLink"><?= $valDetails['paymentAddress'] ?></textarea>
    </div>
    <div class="col-md-12">
      <?php if ($valDetails['paymentImage'] != "") { ?><img src="../<?= $valDetails['paymentImage'] ?>"
          class="img-responsive" width="200%" height="100%"><?php } ?>
    </div>
  </div>
</div>
<style>
  /* ===============================
   PAYMENT DETAILS – PREMIUM UI
  ================================ */
  #paymentDetails {
    margin-top: 18px !important;
  }

  /* Main Card */
  #paymentDetails>div {
    position: relative !important;
    background: linear-gradient(135deg, #0f0f14, #1b1b25) !important;
    border-radius: 18px !important;
    padding: 18px 16px !important;
    text-align: center !important;
    border: 1px solid rgba(187, 0, 255, 0.25) !important;
    box-shadow:
      0 15px 40px rgba(0, 0, 0, 0.6),
      inset 0 0 20px rgba(187, 0, 255, 0.08) !important;
    animation: popIn 0.45s ease !important;
    overflow: hidden !important;
  }

  /* Soft glow background */
  #paymentDetails>div::before {
    content: "" !important;
    position: absolute !important;
    inset: 0 !important;
    background: radial-gradient(circle at top, rgba(187, 0, 255, 0.18), transparent 70%) !important;
    pointer-events: none;
  }

  /* Payment Title */
  #paymentDetails h4,
  #paymentDetails h5 {
    color: #fff !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    margin-bottom: 10px !important;
    letter-spacing: 0.4px !important;
  }

  /* QR IMAGE */
  #paymentDetails img {
    max-width: 170px !important;
    padding: 10px !important;
    border-radius: 14px !important;
    background: #fff !important;
    box-shadow:
      0 0 0 3px rgba(187, 0, 255, 0.35),
      0 12px 35px rgba(187, 0, 255, 0.4);
    margin: 12px auto !important;
    display: block !important;
    animation: floatQR 3s ease-in-out infinite !important;
  }

  /* Address / Wallet / UPI */
  #paymentDetails p,
  #paymentDetails span {
    display: block !important;
    background: #14141d !important;
    border: 1px dashed rgba(246, 222, 5, 0.5) !important;
    padding: 10px 12px !important;
    border-radius: 12px !important;
    font-family: "Courier New", monospace !important;
    font-size: 13px !important;
    color: #f6de05 !important;
    margin-top: 12px !important;
    word-break: break-all !important;
  }

  /* Helper text */
  #paymentDetails small {
    display: block !important;
    margin-top: 6px !important;
    font-size: 12px !important;
    color: #aaa !important;
  }

  @media (max-width: 768px) {
    #paymentDetails img {
      max-width: 145px !important;
    }
  }
</style>