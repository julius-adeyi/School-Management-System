<?php

include '../Controllers/staffController.php';
$staff = new staffController();
$fid = $_SESSION["user_id"];
$role = $_SESSION["role"];
?>

<?php

if (isset($_SESSION["user_id"]) == "") {
    $header = "location: login.php";
    header($header);
}
?>

<?php

//echo  $fid." : ".$role;
$staff->chkStaff($fid, $role);

