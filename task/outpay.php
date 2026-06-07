<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../favicon.png">
</head>

<?php
     $amount = trim(filter_var($_POST['amount'], FILTER_SANITIZE_SPECIAL_CHARS));
     $data = trim(filter_var($_POST['data'], FILTER_SANITIZE_SPECIAL_CHARS));
     $radio = $_POST['exampleRadios'];
     $am = (int)$amount;
     $d = 'Минимальная сумма платежа: ';
     $UserBal = 0.1;
     $pay = 5;
     $tether = 200;
     include('../files/functions.php');
  //  if( $am > (int)$UserBalance) {
//        echo 'Не хватает баланса для совершения платежа';
//   }
//   else if(0 < $am && $am <= (int)$UserBalance) {
//        header('Location: ../tasks.php');
//   }
  // else {
//    echo 'Укажите сумму';
   //}
   if($am > 0 && $radio == 'UserBalance') {
    echo 'Не хватает баланса для совершения платежа';
   }
   else if ($am <= 0 ) {
    echo 'Укажите сумму';
    }
   else if($radio == 'Card' && $am < $pay  || $radio == 'Qiwi' && $am < $pay || $radio == 'Payeer' && $am < $pay || $radio == 'PerfectMoney' && $am < $pay || $radio == 'Yandex' && $am < $pay || $radio == 'mc' && $am < $pay) {
    echo $d.$pay.' $';
   }
   else if($radio == 'Tether' && $am < $tether) {
    echo $d.$tether.' $';
   }
   else if (ctype_alpha($amount)) {
    echo 'Укажите сумму';
    }
   else if($radio == 'UserBalance' && $am < 0) {
    echo $d.$UserBal.' $';
   }
   else {
    header('Location: ../tasks.php');
   }

    echo  '<br><a href="../tasks.php">Назад</a>';
?>