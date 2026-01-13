<?php
    require_once("../conection.php");
    use PHPMailer\PHPMailer\PHPMailer;
    $userId = mysqli_real_escape_string($con,$_POST['userId']);
    $emailId = mysqli_real_escape_string($con,$_POST['emailId']);
    $authToken = mysqli_real_escape_string($con,$_POST['userAgent']);
    $sessionToken=$_SESSION['passTokenSet'];
    if($authToken==$sessionToken){
        $queryMail=mysqli_query($con,"SELECT name,phone,password,email_id FROM meddolic_user_details WHERE user_id='$userId' AND email_id='$emailId' AND user_type=2 AND account_status=1");
        if($valMail=mysqli_fetch_array($queryMail)){
            $emailId=$valMail['email_id'];
            $name=$valMail['name'];
            $password=$valMail['password'];
           

            require_once "../PHPMailer/PHPMailer.php";
            require_once "../PHPMailer/SMTP.php";
            require_once "../PHPMailer/Exception.php";
            require_once "../PHPMailer/OAuthCredential.php";

            $mailSubject="META MINE Password Recover";
            $newMsg='<html>
                        <head>
                            <title>META MINE Password Recover</title>
                            <link href="https://svc.webspellchecker.net/spellcheck31/lf/scayt3/ckscayt/css/wsc.css" rel="stylesheet" type="text/css" />
                        </head>
                        <body><span style="background-color:#ffffff; color:#222222; font-family:arial,helvetica,sans-serif; font-size:small">Dear ,&nbsp;</span><span style="color:#ff0000"><span style="font-family:comic sans ms,cursive"><span style="font-size:small"><strong>'.$name.'</strong></span></span></span><span style="background-color:#ffffff; color:#222222; font-family:arial,helvetica,sans-serif; font-size:small">,&nbsp;<br />
                        <br />
                        <span style="background-color:#ffffff; color:#222222; font-family:arial,helvetica,sans-serif; font-size:small"><em><strong><span style="font-size:14px">META MINE</span></strong></em> has registered a account on your name. Below are its access details<br /><br />
                        <strong>AffiliateId -: </strong>  <strong>'.$userId.'</strong></span><br />
                        <span style="color:#FF8C00"><span style="background-color:rgb(255, 255, 255); font-family:arial,helvetica,sans-serif; font-size:small"><strong>Login Password -: </strong></span></span><span style="background-color:rgb(255, 255, 255); color:rgb(34, 34, 34); font-family:arial,helvetica,sans-serif; font-size:small">  <em>'.$password.'</em></span><br />
                 
                        <span style="font-family:georgia,serif"><span style="background-color:rgb(255, 255, 255); font-size:small"><strong>META MINE TEAM</strong></span></span><span style="background-color:rgb(255, 255, 255); color:rgb(34, 34, 34); font-family:arial,helvetica,sans-serif; font-size:small">.</span></body></html>';
            $mail = new PHPMailer();
            $mail->isSMTP();
            // $mail->SMTPDebug = 4;  //Keep It commented this is used for debugging                          
            $mail->Host = smtpServer; // smtp address of your email
            $mail->SMTPAuth = true;
            $mail->Username = EmailCode;
            $mail->Password = addCode;
            $mail->Port = smtpPort; 
            $mail->SMTPSecure = "tls"; 
            $mail->smtpConnect([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
                ]
            ]);

            //Email Settings
            $mail->isHTML(true);
            $mail->setFrom(EmailCode, mailerName);
            $mail->addAddress($emailId); // enter email address whom you want to send
            $mail->Subject = ("$mailSubject");
            $mail->Body = $newMsg;
            $mail->send();

            echo "true";
            return true;
        } else {
            return false ;
        }    
    }else {
        return false ;
    } ?>
