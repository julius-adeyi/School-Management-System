<?php
require '../Controllers/staffController.php';
require '../Controllers/resultController.php';
require '../Controllers/paymentController.php';

$staff = new staffController();
$result = new resultController();
$pay = new paymentController();

$getSess = $staff->getsess();
$getClass = $staff->getClassList();

if (isset($_POST['chkresult'])) {
    $sess_id = base64_encode($_POST['sessname']);
    $term_name = base64_encode($_POST['term']);
    $admno = base64_encode($_POST['regno']);
    $class_id = base64_encode($_POST['class_id']);
    if (!empty($admno)) {
        //CHeck if fee is Paid
       // $msg = $pay->isFeePaid($admno, $sess_id, $term_name, $class_id);
        
        $msg = "Paid";
        //$result->printResult($admno, $class_id, $sess_id, $term_name);
        if ($msg == "Paid") {
            $header = "location: displayresult.php?k=$class_id&t=$term_name&s=$sess_id&a=$admno";
            header($header);
        }
        
    } else {
        $msg = "Ensure all field are selected and input";
    }
    // echo $sess_id . "-" . $term_name . "-" . $admno;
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


        <div class="container">
            <div class="row">
                <div class="col-md-3" style="margin-top: 30px">

                </div>
                <div class="col-md-7">
                    <div class="card">
                        <div class="table-responsive">
                            <div class="card-header">
                                <h3>Check Results</h3>
                            </div>
                            <div class="card-body">
                                <table align="center" style="width:400px" class="table  table-bordered table-light table-hover">
                                    <tr>
                                        <td colspan="2" class="text-center">
                                            <h3>
                                                <span class="btn-danger">
                                                    <?= $msg ?>
                                                </span>
                                            </h3>
                                        </td>
                                    </tr>
                                    <form method="POST" action="" name="frmchk">
                                        <tr>
                                            <th>Year:</th>
                                            <td>
                                                <select name="sessname" class="form-control">
                                                    <?= $getSess ?>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Term:</th>
                                            <td>
                                                <select name="term" class="form-control">
                                                    <option value="">-Select Term</option>
                                                    <option value="first">First Term (1st Term)</option>
                                                    <option value="second">Second Term (2nd Term)</option>
                                                    <option value="third">Third Term (3rd Term)</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Class:</th>
                                            <td>
                                                <select name="class_id" class="form-control">
                                                    <?= $getClass ?>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Admission Number:</th>
                                            <td><input name="regno" type="text" class="form-control" /></td>
                                        </tr>


                                        <tr>
                                            <td colspan="2" align="center">
                                                <input type="submit" class="btn btn-danger" value="Check Result" name="chkresult" />
                                            </td>
                                        </tr>
                                    </form>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">

                    </div>
                </div>
            </div>

            <?php
            require_once '../Entities/footer.php';
            ?>
    </body>
</html>
