<?php
include '../Controllers/resultController.php';
//if(isset(base64_decode($_GET["g"]))){

$admno = base64_decode($_GET["r"]); //echo $admno;
//$pin = base64_decode($_GET["p"]); //echo $pin;
$ses = base64_decode($_GET["s"]); //echo $ses;
$tem = base64_decode($_GET["t"]); //echo $tem;
//$viewResult = $admno . " - ".$ses." - ".$tem;
$result = new resultController();
$viewResult = $result->printResult($admno, $ses, $tem);

if (isset($_POST["btn_goBack"])) {
    header("location: dashboard.php");
}
/**
  $student = new studentController();
  //echo $ses.$tem;
  $fetstud = $student->checkStudent($admno, $tem, $ses);

  //echo $ses.$tem;
  $studave = $student->studave($admno, $tem, $ses);
  //$ftave = $student->;
  $studresult = $student->check_result($admno, $ses, $tem);
 * 
 * 
 */
?>
<!DOCTYPE html>
<html>
    <head>
        <?php include '../Entities/header.php'; ?>
    </head>
    <body>
        <table align="center" width="1000" style="background-image:url('../Helpers/images/bg.png')">
            
            <tr>
                <td>
                    <?= $viewResult ?>
                </td>
            </tr>
        </table>
    </body>
</html>
