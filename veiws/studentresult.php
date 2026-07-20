<?php
require '../Controllers/resultController.php';
require '../Controllers/studentController.php';
require '../Controllers/staffController.php';
require '../Controllers/paymentController.php';

$student = new studentController();
$staff = new staffController();
$pay = new paymentController();

$rol = $_SESSION["rolename"];
$fid = $_SESSION["user_id"];
$msg = "";

if (isset($_SESSION["user_id"]) != "" && ($_SESSION["rolename"]) != "" || ($_SESSION["user_id"]) == "" || ($_SESSION["rolename"]) == "") {
    if (($rol != "Principal") && ($rol != "Student")) {
        $header = "location: login.php";
        header($header);
    }
}

$style = "style='background: #F90F90'";

$userDetail = $student->fetchStudentInfo($fid);
$fetchResult = $student->fetchStudentResult($fid);
?>
<?php
if (isset($_POST["logoff"])) {
    header("location: logout.php");
}

if (isset($_POST["print_result"])) {
    $sess_id = base64_encode($_POST['sid']);
    $term_name = base64_encode($_POST['term']);
    $admno = base64_encode($_POST['admno']);
    $class_id = base64_encode($_POST['cid']);

    if (!empty($admno)) {
        //$result->printResult($admno, $class_id, $sess_id, $term_name);

        $role = $rol;
        $act = "Student Check Result";
        $staff->createlog($fid, $role, $act);
        //CHeck if fee is Paid
        $msg = $pay->isFeePaid($admno, $sess_id, $term_name, $class_id);
        // $msg = "Paid";
        //$result->printResult($admno, $class_id, $sess_id, $term_name);
        if ($msg == "Paid") {
            $header = "location: displayresult.php?k=$class_id&t=$term_name&s=$sess_id&a=$admno";
            header($header);
        }
    } else {
        echo "Ensure all field are selected and input";
    }
}
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>        
        <?php include '../Entities/headers.php'; ?>
    </head>
    <body>

        <?php
        include '../Entities/menu.php';
        ?>
        <div class="container" style="margin-top: 150px">
            <h1>
                You are logged in! <span style="color:yellow"><?= $rol ?></span>
            </h1>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-3" style="margin-top: 30px">
                    <div class="row">
                        <table class="table table-sm table-dark">
                            <thead>
                                <tr align="center">
                                    <th scope="col" <?=$style?>><h4>User Details</h4></th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>
                                        <?= $userDetail ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="col-md-1">

                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-info">
                            <h3><font color="#fff">View Results</font></h3>
                        </div>
                        <div class="card-body">                        
                            <div class="container">
                                <?= $fetchResult ?>
                            </div>
                        </div>

                        <div class="alert-warning">
                            <?= $msg ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        require_once '../Entities/footer.php';
        ?>
    </body>
</html>
