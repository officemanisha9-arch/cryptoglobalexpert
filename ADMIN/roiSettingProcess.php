
<br><br><br>
<center>
<h2>Processing your request!!!</h2>
<h3>Please do not press back or refresh!!!</h3>
</center>
<?php 

ob_start();
error_reporting(E_ALL ^ E_NOTICE);
date_default_timezone_set("Asia/Kolkata"); 
include("login-check.php");
if(isset($_POST['miscUpdate'])){
    $roiPercentDay90=$_POST['roiPercentDay90'];
    $roiPercentDay180=$_POST['roiPercentDay180'];
    $roiPercentDay360=$_POST['roiPercentDay360'];
    $miscId=$_POST['miscId'];
    $d=date('Y-m-d H:i:s');
    
    $queryIn=mysqli_query($con,"UPDATE meddolic_config_misc_setting SET roiPercentDay90='$roiPercentDay90',roiPercentDay180='$roiPercentDay180',roiPercentDay360='$roiPercentDay360' WHERE id='$miscId'");
    if($queryIn){ ?>
        <script>
            alert('ROI Setting Updated Successfully');
            window.top.location.href="roiSetting";
        </script>
        <?php
        exit;
    }else{ ?>
        <script>
            alert('ROI Setting Not Updated...Try Again');
            window.top.location.href="roiSetting";
        </script>
        <?php
        exit;
    } } ?>
<?php include("../close-connection.php"); ?>