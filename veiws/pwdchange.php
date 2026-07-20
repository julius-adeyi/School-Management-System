<?php
include '../Controllers/authController.php';
$msg = "";

if (isset($_GET["m"]) ? $_GET["m"] : "") {
    $msg = $_GET["m"];
}
?>


<?php
$auth = new authController();
if (isset($_POST['btn_reset'])) {
    $email = $_POST["email"];
    $msg = $auth->SendLink($email);
}

if (isset($_POST['goback'])) {
    header("location logout.php");
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>--::--Achiever's Baptist College -||- Password Reset--::--</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta property="og:type" content="website">
        <meta property="og:description" content="Education, School, Institution, Secondary, Achievers Academy, Academy, Primary School, Secondary School, Private School, School, Religious School.">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,700,400italic&amp;display=swap">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    </head>
    <body>
        <section class="vh-100" style=" background-image: url('images/bg-01.jpg');">
            <div class="container py-5 h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col col-sm-4">
                        <div class="card" style="border-radius: 1rem;">
                            <div class="row g-0">                                
                                <div class="col d-flex align-items-center">
                                    <div class="card-body p-4 p-lg-5 text-black">

                                        <form action="" method="POST">

                                            <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">User's Password Reset</h5>

                                            <center><h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;"><font color="red"><?= $msg ?></font></h5></center>

                                            <div class="form-outline mb-4">
                                                <input type="text" placeholder="Enter your Email" name="email" id="email" class="form-control form-control-lg" />
                                                <label class="form-label" for="username" align="center">Enter Your Email Address</label>
                                            </div>



                                            <div class="pt-1 mb-4">
                                                <input type="submit" value="Reset Password" class="btn btn-primary btn-lg btn-block" name="btn_reset" />&Tab;
                                                <input type="submit" value="Back Home" class="btn btn-secondary btn-lg btn-block" name="chklogin" />
                                            </div>

                                            <a class="medium text-muted" href="login.php">Back to Login</a>
                                            <p>&nbsp;</p>
                                            <a href="#!" class="small text-muted">Terms of use.</a>
                                            <a href="#!" class="small text-muted">Privacy policy</a>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>