<?php
include("loginCheck.php");

if (isset($_POST['supportTicket'])) {

  $memberId = $_POST['memberId'];
  $subjectId = $_POST['subjectId'];
  $priorityId = $_POST['priorityId'];
  $ticketMessage = $_POST['ticketMessage'];
  $d = date("Y-m-d H:i:s");

  /* Check existing open tickets */
  $stmt = $con->prepare(
    "SELECT COUNT(*) FROM meddolic_user_support_ticket 
         WHERE memberId = ? AND ticketStatus IN (1,2)"
  );
  $stmt->bind_param("i", $memberId);
  $stmt->execute();
  $stmt->bind_result($count);
  $stmt->fetch();
  $stmt->close();

  if ($count > 0) {
    echo "<script>
            alert('Your previous request is still being processed!');
            window.top.location.href = 'support';
        </script>";
    exit;
  }

  /* Generate ticket code */
  $ticketCode = "AT" . rand(11101, 99999) . $memberId . date('His');

  /* Insert ticket */
  $stmt = $con->prepare(
    "INSERT INTO meddolic_user_support_ticket 
        (memberId, ticketCode, subjectId, priorityId, ticketMessage, raiseDate) 
        VALUES (?, ?, ?, ?, ?, ?)"
  );
  $stmt->bind_param(
    "isiiss",
    $memberId,
    $ticketCode,
    $subjectId,
    $priorityId,
    $ticketMessage,
    $d
  );
  $stmt->execute();
  $ticketId = $stmt->insert_id;
  $stmt->close();

  /* File upload */
//   if (!empty($_FILES['transactionImage']['name'])) {

//     $allowedExts = ['gif', 'jpeg', 'jpg', 'png', 'pdf'];
//     $allowedMime = [
//       'image/gif',
//       'image/jpeg',
//       'image/png',
//       'application/pdf'
//     ];

//     $fileExt = strtolower(pathinfo($_FILES['transactionImage']['name'], PATHINFO_EXTENSION));
//     $fileType = $_FILES['transactionImage']['type'];
//     $fileSize = $_FILES['transactionImage']['size'];

//     if (
//       in_array($fileExt, $allowedExts) &&
//       in_array($fileType, $allowedMime) &&
//       $fileSize <= 5000000 &&
//       $_FILES['transactionImage']['error'] === 0
//     ) {
//       $location = "../assets/SupportFile/";
//       $newFileName = uniqid('Trans-', true) . "." . $fileExt;

//       if (move_uploaded_file($_FILES['transactionImage']['tmp_name'], $location . $newFileName)) {

//         $transaction_path = $location . $newFileName;

//         $stmt = $con->prepare(
//           "UPDATE meddolic_user_support_ticket 
//                      SET transactionImage = ? 
//                      WHERE memberId = ?"
//         );
//         $stmt->bind_param("si", $transaction_path, $ticketId);
//         $stmt->execute();
//         $stmt->close();
//       }
//     }
//   }

  echo "<script>
        alert('Support Ticket Raised Successfully');
        window.top.location.href = 'support';
    </script>";
}

include("../close-connection.php");
?>