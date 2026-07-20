<?php
include '../Controllers/staffController.php';
include '../Controllers/paymentController.php';
if(isset($_POST["btn_upd__"])){
    $staff = new staffController();
    $msg = $staff->updateUserPassword();
}

if(isset($_POST["btn_fees"])){
    $pay = new paymentController();
    $msg = $pay->UpdatePartPayment();
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>--::--SMART -||- Admin--::--</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta property="og:type" content="website">
        <meta property="og:description" content="Education, School, Institution, Secondary, Achievers Academy, Academy, Primary School, Secondary School, Private School, School, Religious School.">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,700,400italic&amp;display=swap">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    </head>
    <body>
        <?php

echo '<form action="" method="POST">'
        . '<input type="submit" name="btn_upd" class="btn btn-danger" value="Update Password">'
        . '</form>';
?>
        
        <br/><br/>
        
         <?php

echo '<form action="" method="POST">'
        . '<input type="submit" name="btn_fees" class="btn btn-primary" value="Update School Fees">'
        . '</form>';
?>



<?php
$a = 2; $b='3e';
echo is_numeric($a) ?  $a :  0;
echo "<br/>";
echo is_numeric($b)? $b : 0;

?>
    </body>
</html>