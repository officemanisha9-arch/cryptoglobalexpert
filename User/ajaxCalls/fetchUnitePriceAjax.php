<?php include('../../conection.php');

  $unitPrice=$_POST['unitPrice'];
  $quantity=$_POST['quantity'];
  $memberId=$_POST['memberId'];

   ?>
  <div class="box">
    <div class="card-header"> <?=$valDetails['paymentName']?> </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-12">
          <textarea type='text' class="form-control" readonly onclick="copyTronLink()" id="tronLink" ><?=$valDetails['paymentAddress']?></textarea>
        </div>
        <div class="col-md-6">
          <?php if($valDetails['paymentImage']!="") { ?><img src="../<?=$valDetails['paymentImage']?>" class="img-responsive" width="200%" height="100%"><?php } ?>
        </div>
      </div>
    </div>
  </div>