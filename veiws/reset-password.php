<?php
include '../Controllers/authController.php';
$email = $_GET["email"];
$key = $_GET["key"];
$userAuth = new authController();
$msg = "";
$username = $userAuth->fetchuid($email);

if (empty($email) && empty($key)) {
    header("location: login.php");
}

if(isset($email) && ($key)){
    $msg = $userAuth->chkKey($email, $key);
}
//create a function to validate token


if (isset($_POST["btnchgpwd"])) {
    $newpwd = $_POST['newpwd'];
    $cnewpwd = $_POST['connewpwd'];
    $huser = $_POST['huser'];

    if (!empty($newpwd) && !empty($cnewpwd) && !empty($huser)) {
        
        if ($newpwd == $cnewpwd) {
            $msg = $userAuth->changeEmailPassword($newpwd, $huser, $email);
        } else {
            $msg = "New password Mismatch !!! Try Again.";
        }
    } else {
        $msg = "Ensure no field is empty!!!";
    }
}
?>
<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>--::-- -- Account Management--Change Password --::--</title>
        <?php include '../Entities/header.php'; ?>
    </head>
    <body>
        <?php
        include '../Entities/menu.php';
        ?>
        <div class="container" style="margin-top: 150px">
            <h1>
                You are logged in! <span style="color:yellow"><?= $username ?></span>
            </h1>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-2" style="margin-top: 30px">
                    <div class="row">

                    </div>

                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3>Change User Password</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <form action="" method="POST">
                                    <table align="center" width="600" class="table table-dark">
                                        <tr>
                                            <td colspan="2" align="center"><strong><?= $msg ?></strong></td>
                                        </tr>

                                        <tr>
                                            <td align="right"><strong><label>New Password: </label></strong></td>
                                            <td>
                                                <input name="huser" type="hidden" value="<?= $username ?>">
                                                <input name="newpwd" type="password" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="right"><strong><label>Confirm New Password: </label></strong></td>
                                            <td><input name="connewpwd" type="password" class="form-control"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" align="center"><input name="btnchgpwd" type="submit" value="Change Password" class="btn btn-danger"></td>
                                        </tr>
                                    </table>
                                </form>
                            </div>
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