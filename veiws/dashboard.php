<?php
require '../Controllers/staffController.php';
require '../Controllers/studentController.php';
require '../Controllers/resultController.php';
///require '../Controllers/paymentController.php';
require '../Helpers/Pages/renderPages.php';

$staff = new staffController();
$student = new studentController();
$aut = new authController();
$result = new resultController();
$render = new renderPages();
$pay = new paymentController();

$rol = $_SESSION["rolename"];
$fid = $_SESSION["user_id"];

$outputPage = "";
$stud = "";

$studentFeeHistory = "";
$errorMessages = "";
$successMessages = "";

if ($rol == "Student") {

    $style = "style='background: #F90F90'";
    $userDetail = $student->fetchStudentInfo($fid);
    $u_name = $student->getStudName($fid);
} else {
    $style = "style='background: #FF9900'";
    $userDetail = $staff->fetchStaffInfo($fid);
    $u_name = $staff->getStaffName($fid);
}


//Change student now 

if (isset($_POST["updStud"])) {
    $admno = $_POST["admno"];
    $discount = $_POST["discount"];
    if (!empty($admno)) {
        $successMessages = $staff->updateStudentDiscountStatus($admno, $discount);
    } else {
        $errorMessages = "No Student Admission Entered! Try Again.";
    }
}

if ($rol == "Principal" || $rol == "Super Administrator") {
    $outputPage = $staff->principalMap();
    //$princepalMap = "Welcome to Workflow";
    //Post The Get Question 
    if (isset($_GET["q"])) {
        $q = base64_decode($_GET["q"]);

        if ($q == "crSess") {
            $outputPage = $render->createSessionPage();
        }
        if ($q == "newStaff") {
            $outputPage = $render->createNewStaffPage();
        }
        if ($q == "newStudent") {

            $outputPage = $render->addNewStudentPage(); //
        }

        if ($q == "pwdreset") {

            $outputPage = $render->adminChangePage(); //
        }

        if ($q == "actSess") {
            $outputPage = $render->activateSessionPage();
        }

        if ($q == "actStaff") {
            $outputPage = $q; //$render->actStaffPage();
        }
        if ($q == "applicant") {
            $outputPage = $render->loadApplicant();
        }
        if ($q == "viewsubjlist") {
            $outputPage = $render->displaySubjectListPage();
        }
        if ($q == "stafflist") {
            $outputPage = $render->displayStaffListPage();
        }
        if ($q == "newSubject") {
            $outputPage = $render->addNewSubjectPage();
        }
        if ($q == "viewStudentList") {
            $outputPage = $render->viewStudentListPage();
        }
        if ($q == "graduated") {
            $outputPage = $student->graduateStudent();
        }
        if ($q == "staffStatus") {
            $outputPage = $render->displayStaffStatusListPage();
        }
        if ($q == "studStatus") {
            $outputPage = $render->displayStudentStatusListPage();
        }
        if ($q == "asFTeacher") {
            $outputPage = $render->displayAssignFMToClass();
        }
        if ($q == "divideClass") {
            //$outputPage = $staff->divideClassPage();
        }
        if ($q == "assignResp") {
            $outputPage = $render->assignRolePage();
        }
        if ($q == "assignSubjToTeacher") {
            $outputPage = $render->assignSubjectPage();
        }
        if ($q == "subjectAllocationList") {
            $outputPage = $render->subjectAllocationList();
        }

        if ($q == "createClass") {
            $outputPage = $render->createClassPage();
        }
        if ($q == "subjectAllocationList") {
            $outputPage = $render->subjectAllocationList();
        }
        if ($q == "chgpwd") {
            $outputPage = $render->changePasswordPage();
        }
        //divideClass
        if ($q == "divideClass") {
            $outputPage = $render->divideClassPage();
        }

        if ($q == "princomm") {
            $outputPage = $render->principalCommentPage();
        }
        if ($q == "paymentList") {
            $outputPage = $render->paymentListPage();
        }
        if ($q == "admincomputeresult") {
            $outputPage = $render->adminComputeResultPage();
        }
    }
}

//Principal Select class to make comment

if (isset($_POST["btn_prin_comm"])) {
    $class_id = $_POST["class_id"];
    $term = $_POST["term"];
    $session_id = $_POST["session_id"];
    //echo $class_id." -".$term."-".$session_id;
    $outputPage = $result->principalMakeComment($class_id, $term, $session_id);
}

if (isset($_POST["appro"])) {
    $id = $_POST["id"];
    if ($id == "" || $id == null) {
        $errorMessages = '<center><font Class="btn btn-warning text-dark">Select Applicant for Admission, Please!</font></center>';
    } else {
        $successMessages = $staff->approveAdmission($id);
    }
}

if (isset($_POST["btnstatus"])) {
    $f_id = $_POST["file_no"];
    $successMessages = $staff->changeStatus($f_id);
    //$msg = $f_id;
}

//Class for student status operation
if (isset($_POST["searklas"])) {
    $klass = $_POST["klass"];
    if (!empty($klass)) {
        // echo $klass;
        $k = base64_encode($klass);
        $outputPage = $render->displayStudentStatusList($k); //("location: studentstatus.php?k=$k");
    } else {
        $errorMessages = "Select A Class, Please!";
    }
}

if (isset($_POST["assignFM"])) {
    $sess = $_POST["sess"];
    $term = $_POST["term"];
    $class_id = $_POST["classlist"];
    $fid = $_POST["stafflist"];

    $successMessages = $staff->assignFT($sess, $term, $class_id, $fid);
}

//Perform change of status on student account
if (isset($_POST["btn_stud_status"])) {
    $hregno = $_POST["hadmno"];
    $successMessages = $staff->deactStudent($hregno);
}

//Move student to graduated list


if (isset($_POST["gradStud"])) {
    $sess = $_POST["csess"];
    $cname = $_POST["cname"];

    if (!empty($sess) && !empty($cname)) {
        $outputPage = $student->graduateStudents($sess, $cname);
    } else {
        $errorMessages = mysqli_error();
    }
}

if (isset($_POST["btn_grad"])) {
    $admno = $_POST["admno"];
    if (!empty($admno)) {
        $successMessages = $student->moveStudentToGradList($admno);
    }
}

//Teacher responsibilities

if ($rol == "Teacher" || $rol == "Form Teacher" || $rol == "Vice Principal") {
    $outputPage = $staff->loadTeacherSubject($fid);
    if (isset($_GET["q"])) {
        $q = base64_decode($_GET["q"]);
        if ($q == "chgpwd") {
            $outputPage = $render->changePasswordPage();
        }
    }
}
//Teacher responsibilities

if ($rol == "Form Teacher") {

    if (isset($_GET["q"])) {
        $q = base64_decode($_GET["q"]);
        if ($q == "RepeatList") {
            $outputPage = $render->repeatListPage();
        }
        if ($q == "computeResult") {

            $outputPage = $render->getFormTeacherAllocation();
            //$outputPage = $render->computeResultPage();
        }
        if ($q == "behaveRating") {
            $outputPage = $render->behaveratingPage();
        }
        if ($q == "skillRating") {
            $outputPage = $render->skillRatingPage();
        }
        if ($q == "formMasterComm") {
            $outputPage = $render->formTeacherCommPage();
        }
        if ($q == "classList") {
            $outputPage = $render->classListPage();
        }

        if ($q == "behaveAssignClass") {
            $outputPage = $render->assignBehaveClass();
        }

        if ($q == "skillAssignClass") {
            $outputPage = $render->assignSkillClass();
        }

        if ($q == "commAssignClass") {
            $outputPage = $render->assignCommClass();
        }

        if ($q == "submittedResult") {
            $outputPage = $render->viewSubmittedResultPage();
        }
    }



//Perform behavioural assessment

    if (isset($_POST["assign_Behaviour"])) {
        $cClass = $_POST["cClass"];
        $cTerm = $_POST["cTerm"];
        $cSess = $_POST["cSess"];
        //echo $cClass."--".$cSess."--".$cTerm;

        if (!empty($cClass) && !empty($cTerm) && !empty($cSess)) {
            $outputPage = $render->behaveRatingPage($cClass, $cTerm, $cSess);
        } else {
            $beh = 'Please ensure all fields are selected';
            echo $compMsg;
        }
    }

    //Perform Skills assessment

    if (isset($_POST["assign_Skills"])) {
        $cClass = $_POST["cClass"];
        $cTerm = $_POST["cTerm"];
        $cSess = $_POST["cSess"];
        //echo $cClass."--".$cSess."--".$cTerm;

        if (!empty($cClass) && !empty($cTerm) && !empty($cSess)) {
            $outputPage = $render->skillRating($cClass, $cTerm, $cSess);
        } else {
            $beh = 'Please ensure all fields are selected';
            echo $compMsg;
        }
    }


    //Perform Skills assessment

    if (isset($_POST["assign_Submitted_Result"])) {
        $cClass = $_POST["cClass"];
        $cTerm = $_POST["cTerm"];
        $cSess = $_POST["cSess"];
        //  echo $cClass."--".$cSess."--".$cTerm;

        if (!empty($cClass) && !empty($cTerm) && !empty($cSess)) {
            $outputPage = $render->viewTeacherResultList($cClass, $cTerm, $cSess);
        } else {
            $beh = 'Please ensure all fields are selected';
            echo $compMsg;
        }
    }


    //View Class Result
    //
    if (isset($_POST["btn_viewResult"])) {
        echo 'Welcome to Class Result';

        $class_id = $_POST["class_id"];
        $subject_id = $_POST["subject_id"];
        $session_id = $_POST["session_id"];
        $term = $_POST["term"];

        $outputPage = $result->viewScoreByFormTeacher($class_id, $session_id, $term, $subject_id);
    }

    //Perform Form Master Comment assessment

    if (isset($_POST["assign_Comment"])) {
        $cClass = $_POST["cClass"];
        $cTerm = $_POST["cTerm"];
        $cSess = $_POST["cSess"];
        //echo $cClass."--".$cSess."--".$cTerm;

        if (!empty($cClass) && !empty($cTerm) && !empty($cSess)) {
            $outputPage = $render->formMasterComm($cClass, $cTerm, $cSess);
        } else {
            $beh = 'Please ensure all fields are selected';
            echo $compMsg;
        }
    }
}


//Form Master Comment
if (isset($_POST["btn_comment"])) {

    $cClass = $_POST["class_id"];
    $cTerm = $_POST["term"];
    $cSess = $_POST["session_id"];
    $admno = $_POST["regno"];
    $comments = $_POST["comment"];

    $successMessages = $result->staffComment($cClass, $cTerm, $cSess, $admno, $comments);
}

//Principal Comment
if (isset($_POST["save_prin_comm"])) {

    $cClass = $_POST["class_id"];
    $cTerm = $_POST["term"];
    $cSess = $_POST["session_id"];
    $admno = $_POST["regno"];
    $comments = $_POST["comment"];

    $successMessages = $result->principalComment($cClass, $cTerm, $cSess, $admno, $comments);
}

///Skills Rating
if (isset($_POST["btn_skill"])) {
    $cClass = $_POST["class_id"];
    $cTerm = $_POST["term"];
    $cSess = $_POST["session_id"];
    $admno = $_POST["regno"];
    $handwriting = $_POST["handwriting"];
    $fluency = $_POST["fluency"];
    $games = $_POST["games"];
    $handling = $_POST["handling"];

    $successMessages = $result->skillRating($cClass, $cTerm, $cSess, $admno, $handwriting, $fluency, $games, $handling);
}

//Behavioural Rating

if (isset($_POST["btn_behaviour"])) {
    $admno = $_POST["regno"];
    $behave = $_POST["behave"];
    $reliab = $_POST["reliab"];
    $neatness = $_POST["neatness"];
    $polit = $_POST["polit"];
    $honesty = $_POST["honesty"];
    $staffrel = $_POST["staffrel"];
    $studentrel = $_POST["studentrel"];
    $selfcont = $_POST["selfcont"];
    $senserel = $_POST["senseres"];

    $cClass = $_POST["class_id"];
    $cTerm = $_POST["term"];
    $cSess = $_POST["session_id"];

    $successMessages = $result->behaviourRating($cClass, $cTerm, $cSess, $admno, $behave, $reliab, $neatness, $polit, $honesty, $staffrel, $studentrel, $selfcont, $senserel);
}

//Account responsibilities

if ($rol == "Bursary" || $rol == "Super Administrator" || $rol == "Principal") {
    //$outputPage = $staff->bursaryDashboard();
    if (isset($_GET["q"])) {
        $q = base64_decode($_GET["q"]);
        if ($q == "chgpwd") {
            $outputPage = $render->changePasswordPage();
        }

        if ($q == "feestatus") {
            $outputPage = $render->loadClassForFeePayment();
        }

        if ($q == "enableResult") {
            $outputPage = $render->enableResultPage();
        }

        if ($q == "getReport") {
            $outputPage = $render->reportPage();
        }

        if ($q == "expensesReport") {
            $outputPage = $render->expensesReportPage();
        }

        if ($q == "chgStudDisStatus") {
            $outputPage = $render->chgDisStatusPage();
        }

        if ($q == "createexp") {
            $outputPage = $render->createExpensesPage();
        }
    }
}

//Enter The Term Expenses into the database


if (isset($_POST["addExp"])) {
    $term = $_POST["term"];
    $ses = $_POST["sess"];
    $desc = $_POST["desc"];
    $qty = $_POST["qty"];
    $amount = $_POST["amount"];

    if (!empty($desc) && ($amount) && ($qty)) {
        $successMessages = $pay->createExpense($desc, $qty, $amount, $term, $ses);
    } else {
        $errorMessages = "Ensure no field is left empty";
    }
}

//Expenditure Report

if (isset($_POST["genExpRpt"])) {
    $session_id = $_POST["sess"];
    $term = $_POST["term"];
    $pstatus = $_POST["pstatus"];

    if ($pstatus == "expense") {
        if (!empty($session_id && $term && $pstatus)) {
            // header("location: report.php?s=$s&t=$t&p=$p&k=$k");
            $outputPage = $pay->displayExpensesReport($session_id, $term, $pstatus);
        }
    }
}

//Report Operation

if (isset($_POST["genRpt"])) {
    $session_id = $_POST["sess"];
    $term = $_POST["term"];
    $class_id = $_POST["klass"];
    $pstatus = $_POST["pstatus"];

    if ($pstatus == "expense") {
        if (!empty($sess && $term && $pstatus)) {
            header("location: report.php?s=$s&t=$t&p=$p&k=$k");
        }
    } else {
        if (!empty($session_id && $term && $pstatus && $class_id)) {
            // header("location: report.php?s=$s&t=$t&p=$p&k=$k");
            $outputPage = $pay->displayReport($session_id, $term, $pstatus, $class_id);
        }
    }
}

//Admin Officer Responsibilities
if ($rol == "Admin Office" || $rol == "Super Administrator" || $rol == "Principal") {
    //$outputPage = $staff->bursaryDashboard();
    if (isset($_GET["q"])) {
        $q = base64_decode($_GET["q"]);
        if ($q == "chgpwd") {
            $outputPage = $render->changePasswordPage();
        }

        if ($q == "admincheckresult") {
            $outputPage = $render->adminCheckResultPage();
        }
    }
    if (isset($_GET["m"])) {
        $errorMessages = $_GET["m"];
    }
}

if (isset($_POST["btn_try"])) {
    $headers = 'location: dashboard.php?q=' . base64_encode('admincheckresult');
    header($headers);
    echo "Click Menu";
}

//Admin Check Result Button Press


if (isset($_POST["chkresult"])) {
    $admno = base64_encode($_POST["admno"]);
    //$pin = base64_encode($_POST["pin"]);
    $ses = base64_encode($_POST["session_id"]);
    $tem = base64_encode($_POST["term"]);
    if (!empty($admno) && !empty($ses) && !empty($tem)) {
        //$ss = base64_encode("r=$admno&p=$pin&s=$ses&t=$tem");
        header("location: displayresult_1.php?r=$admno&s=$ses&t=$tem");
        //$msg = $student->checkResult($admno, $pin, $ses, $tem);
    } else {
        $errorMessages = "Ensure to enter your admission number and access token!";
    }
}

if (isset($_POST["fetchclass"])) {

    $clname = $_POST["classname"];
    $cn = $staff->getClassValue($clname);
    $outputPage = $pay->getStudentByClass($cn);
}


if (isset($_POST["chkstud"])) {
    $stud_id = $_POST["admno"];
    if (!empty($stud_id)) {
        $outputPage = $pay->stud_fee_status($stud_id);
    } else {
        $errorMessages = "Ensure student Admission Number!";
    }
}


if (isset($_POST["chkoutstan"])) {
    $stud_id = $_POST["admno"];
    if (!empty($stud_id)) {
        $fstatus = $payment->pay_fees_outstanding($stud_id);
    } else {
        $errorMessages = "Ensure student Admission Number!";
    }
}

if (isset($_POST["btnpayO"])) {
    $hregno = $_POST["hregno"];
    //$amt_paid = $_POST["amt_paid"];
    $hid = $_POST["hid"];
    // $tellerno = $_POST["tellerno"];
    $pay_out = $_POST["payoutstanding"];

    if (!empty($hregno)) {
        //$msg = $payment->makePayment($hregno, $amt_paid, $pay_out, $hid, $tellerno);
        $successMessages = $payment->makeOutPayment($hregno, $pay_out, $hid);
    } else {
        $errorMessages = "An error occur! Try again";
    }
}


if (isset($_POST["btnpay"])) {
    $hregno = $_POST["hregno"];
    $amt_paid = $_POST["amt_paid"];
    $hid = $_POST["hid"];
    $tellerno = $_POST["tellerno"];
    $pay_out = $_POST["payoutstanding"];

    if (!empty($hregno)) {
        //echo $hregno."=".$amt_paid."=".$pay_out."=".$hid."=".$tellerno;
        $successMessages = $pay->makePayment($hregno, $amt_paid, $pay_out, $hid, $tellerno);
    } else {
        $errorMessages = "An error occur! Try again";
    }
}

//Enable result printing

if (isset($_POST["search_rec"])) {

    $sess = $_POST["sess"];
    $term = $_POST["term"];
    $admno = $_POST["admno"];

    if (!empty($_POST["admno"])) {
        $outputPage = $result->enableResultPrinting($sess, $term, $admno);
    }
}


if (isset($_POST["clearstudent"])) {
    $admno = $_POST["hadmno"];
    $sess = $_POST["hsess"];
    $term = $_POST["hterm"];

    //echo $admno; echo $sess; echo $term;
    $successMessages = $result->enableResult($admno, $sess, $term);
}


//Vice Principal responsibilities

if ($rol == "Vice Principal") {
    $outputPage = $staff->loadTeacherSubject($fid);
    if (isset($_GET["q"])) {
        $q = base64_decode($_GET["q"]);
        if ($q == "chgpwd") {
            $outputPage = $render->changePasswordPage();
        }
        if ($q == "newStudent") {
            $outputPage = $render->addNewStudentPage();
        }
    }
}
//Subject Button Response Start -----------------------------------------------------------

if (isset($_POST['vsAss1'])) {
    $subj_id = $_POST['viewstudlist'];
    $k_id = $_POST['getclass']; //getclass
//echo $fid;
    $score_title = 'Ass1';
    $stud = $result->chkStudentList($fid, $subj_id, $k_id, $score_title);
}

if (isset($_POST['vsAss2'])) {
    $subj_id = $_POST['viewstudlist'];
    $k_id = $_POST['getclass']; //getclass
//echo $fid;
    $score_title = 'Ass2';
    $stud = $result->chkStudentList($fid, $subj_id, $k_id, $score_title);
}


if (isset($_POST['vsCa1'])) {
    $subj_id = $_POST['viewstudlist'];
    $k_id = $_POST['getclass']; //getclass
//echo $fid;
    $score_title = 'CA1';
    $stud = $result->chkStudentList($fid, $subj_id, $k_id, $score_title);
}

if (isset($_POST['vsCa2'])) {
    $subj_id = $_POST['viewstudlist'];
    $k_id = $_POST['getclass']; //getclass
//echo $fid;
    $score_title = 'CA2';
    $stud = $result->chkStudentList($fid, $subj_id, $k_id, $score_title);
}

if (isset($_POST['vsExam'])) {
    $subj_id = $_POST['viewstudlist'];  // The Score for the selected subject
    $k_id = $_POST['getclass']; // The Score for the selected class
//echo $fid;
    $score_title = 'ExamScore';
    $stud = $result->chkStudentList($fid, $subj_id, $k_id, $score_title);
}

if (isset($_POST["vsScore"])) {

    $subj_id = $_POST['viewstudlist'];  // The Score for the selected subject
    $k_id = $_POST['getclass']; // The Score for the selected class

    $outputPage = $result->viewStudScore($fid, $subj_id, $k_id);
}
// Subject Button Response End -----------------------------------------------------------


if (isset($_POST["savescore"])) {
    $regno = $_POST["admno"];
    $subject = $_POST["subj"];
    $ass1 = $_POST["score"];
    $sess = $_POST["sess"];
    $term = $_POST["term"];
    $klass = $_POST["klass"];
    $scoreT = $_POST["scoreT"];

    $msg = $result->enterScore($regno, $subject, $ass1, $sess, $term, $klass, $scoreT);
}

///////Start result computation

if (isset($_POST["btn_compute"])) {
    $cClass = $_POST["cClass"];
    $cTerm = $_POST["cTerm"];
    $cSess = $_POST["cSess"];
    //echo $cClass."--".$cSess."--".$cTerm;
    $status = "";

    if (!empty($cClass) && !empty($cTerm) && !empty($cSess)) {
        $successMessages = $result->startResultComp($cClass, $cTerm, $cSess, $status);
        //$compMsg = $result->ComputeResult($cClass, $cTerm, $cSess);
        //echo $compMsg;
    } else {
        $errorMessages = 'Please ensure all fields are selected';
        //echo $compMsg;
    }
}

if (isset($_POST["btn_adminResultComp"])) {
    $cClass = $_POST["class_id"];
    $cTerm = $_POST["term"];
    $cSess = $_POST["session_id"];
    //echo $cClass."--".$cSess."--".$cTerm;
    $status = "";

    if (!empty($cClass) && !empty($cTerm) && !empty($cSess)) {
        $successMessages = $result->startResultComp($cClass, $cTerm, $cSess, $status);
        //$compMsg = $result->ComputeResult($cClass, $cTerm, $cSess);
        //echo $compMsg;
    } else {
        $errorMessages = 'Please ensure all fields are selected';
        //echo $compMsg;
    }
}



///////////////End Result Computation
//Teacher responsibilities

if ($rol == "Super Administrator") {
    if (isset($_GET["q"])) {
        $q = base64_decode($_GET["q"]);
        if ($q == "chgpwd") {
            $outputPage = $render->changePasswordPage();
        }

        if ($q == "chgStudDisStatus") {
            $outputPage = $render->chgDisStatusPage();
        }
    }
}


//Student Dashboard Operation

if ($rol == "Student") {
    $outputPage = $student->fetchFeeHistory($fid);
    if (isset($_GET["q"])) {

        $q = base64_decode($_GET["q"]);
        if ($q == "chgpwd") {
            $outputPage = $render->changePasswordPage();
        }

        if ($q == "studentresult") {
            $outputPage = $render->studentResultPage($fid);
        }
    }
}


//Change Password

if (isset($_POST["btnchgpwd"])) {
    $pw = $_POST['newpwd'];
    $cpw = $_POST['connewpwd'];
    if ($pw != $cpw) {
        $errorMessages = "Password Mismatch!!!";
    } else {
        $successMessages = $aut->changePassword($fid, $pw);
    }
    //echo $fid;
}

//Delete Subject Assign Teacher
if (isset($_POST["del_allo"])) {
    $chksubj = $_POST["chkSubj"];

    $successMessages = $staff->deleteAllocation($chksubj);
    //  echo var_dump($chksubj) ;
    //  echo var_dump($subj_id). " : ". var_dump($class_id)  ;
}

//create class query

if (isset($_POST["createClass"])) {
    $ccat = $_POST["ccat"];
    $classname = $_POST["classname"];
    $classcode = $_POST["classcode"];

    if (!empty($ccat) && !empty($classname) && !empty($classcode)) {
        $successMessages = $staff->createClass($ccat, $classname, $classcode);
    } else {
        $errorMessages = "Ensure no field is left empty";
    }
}

//Enter the Activate Session Parameters

if (isset($_POST["actSession"])) {
    $ses = $_POST["sess"];
    $term = $_POST["tem"];
    $termstart = $_POST["termstart"];
    $termends = $_POST["termends"];
    if (!empty($ses) && !empty($term) && !empty($termstart) && !empty($termends)) {
        $successMessages = $staff->activateSession($ses, $term, $termstart, $termends);
    } else {
        $errorMessages = 'Ensure to make selection';
    }
}

if (isset($_SESSION["user_id"]) == "" && ($_SESSION["rolename"]) == "") {
    $header = "location: login.php";
    header($header);
}

if (isset($_POST["btn_edit"])) {
    $fid = $_POST["hfid"];
    if (!empty($fid)) {
        $hf = base64_encode($fid);
        header("location: updateprofile.php?pid=$hf");
        // $upmes = $staff->editProfile($fid);
    } else {
        echo "Please ensure no field is left empty!";
    }
}


if (isset($_POST["btn_app"])) {
    $sname = $_POST["sname"];
    $onames = $_POST["onames"];
    $sex = $_POST["sex"];
    $dob = $_POST["dob"];
    $ptel = $_POST["ptel"];
    $addr = $_POST["addr"];
    $email = $_POST["email"];
    $class_apply = $_POST["classapplied"];
    $discount = $_POST["discount"];
    $studtype = $_POST["studtype"];

    $msg = $student->create_student_record($sname, $onames, $sex, $dob, $ptel, $addr, $email, $class_apply, $studtype, $discount);
}


if (isset($_POST["logoff"])) {
    header("location: logout.php");
}

//Add New Subject

if (isset($_POST["addSubject"])) {

    $specialSubj = $_POST["spSubj"];
    $scode = $_POST["subcode"];
    $sname = $_POST["subname"];

    //conditions if met
    if (!empty($scode) && !empty($sname)) {
        $successMessages = $staff->createSubject($specialSubj, $scode, $sname);
    } else {
        $errorMessages = "Ensure all field are not empty!";
    }
}

//Re-Assign Roles Staff

if (isset($_POST["assignstaff"])) {
    //$fid = $_POST["fid"];
    $ro = $_POST["role"];
    $fid = $_POST["fileid"];

    if (!empty($fid) && !empty($ro)) {
        $successMessages = $staff->updateRoleToStaff($ro, $fid);
    } else {
        $errorMessages = "Ensure to field required fields";
    }
}

//Assign Subject to Teacher


if (isset($_POST["assign"])) {
    $sess = $_POST['sess'];
    $klas = $_POST['klass'];
    $term = $_POST['tem'];
    $teach = $_POST['teachlist'];
    $subj = $_POST['subjlist'];
    if ($teach == "") {
        $errorMessages = 'Select a Teacher name, Please!';
    } else if ($subj == "") {
        $errorMessages = 'Select a Subject name, Please!';
    } else {
        //conditions if met
        $successMessages = $staff->createSubjXrefTeacher($sess, $klas, $term, $teach, $subj);
    }
}


//Create New Staff Record

if (isset($_POST["createstaff"])) {
    $fid = $_POST["fid"];
    $sname = $_POST["surname"];
    $oname = $_POST["oname"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];
    $state = $_POST["state"];
    $qual = $_POST["qual"];
    $addr = $_POST["addr"];
    $cour = $_POST["cour"];

    if (!empty($fid) && !empty($sname) && !empty($oname) && !empty($email) && !empty($tel)) {
        $successMessages = $staff->createStaff($fid, $sname, $oname, $email, $tel, $state, $qual, $addr, $cour);
    } else {
        $errorMessages = "Ensure to field required fields";
    }
}


date_default_timezone_set("Africa/Lagos");
$h = date('G');

if ($h >= 5 && $h <= 11) {
    $greet = "Good morning";
} else if ($h >= 12 && $h <= 15) {
    $greet = "Good afternoon";
} else {
    $greet = "Good evening";
}
//Post Create Session

if (isset($_POST["createSession"])) {
    $ses = $_POST["txtSess"];
    if (!empty($ses)) {
        $successMessages = $staff->CreateSession($ses);
    } else {
        $errorMessages = 'Ensure No Field is Empty!!!';
    }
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
        $errorMessages = $pay->isFeePaid($admno, $sess_id, $term_name, $class_id);
        // $msg = "Paid";
        //$result->printResult($admno, $class_id, $sess_id, $term_name);
        if ($errorMessages == "Paid") {
            $header = "location: displayresult_1.php?k=$class_id&t=$term_name&s=$sess_id&r=$admno";
            header($header);
        }
    } else {
        echo "Ensure all field are selected and input";
    }
}


//Administrator Chanage user password

if (isset($_POST["btnchgpwd"])) {
    $newpwd = $_POST['newpwd'];
    $cnewpwd = $_POST['connewpwd'];
    $huser = $_POST['huser'];

    if (!empty($newpwd) && !empty($cnewpwd) && !empty($huser)) {
        if ($newpwd == $cnewpwd) {
            $msg = $aut->chgpword($newpwd, $huser);
        } else {
            $msg = "New password Mismatch !!! Try Again.";
        }
    } else {
        $msg = "Ensure no field is empty!!!";
    }
}


//Send query to display class for divide

if (isset($_POST["btn_load_class"])) {
    $class_id = $_POST["class_id"];
    $stud_status = $_POST["status"];

    $outputPage = $student->fetchClassListToDivide($class_id, $stud_status);
}

if (isset($_POST["btn_divide_class"])) {
    $admno = $_POST["chkAdm"];
    $class = $_POST["class_id"];
    $prevClass = $_POST["prevClass"];

    $successMessages = $staff->activateStudent($admno, $class, $prevClass);
}
?>

<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>        
<?php include '../Entities/header.php'; ?>
    </head>
    <body  onLoad="goforit()">

        <?php
        include '../Entities/menu.php';
        ?>
        <div class="container" style="margin-top: 0px" >
            <p style="font-size: 18px; float: right;">
                <script>

                    /*
                     Live Date Script- 
                     (c) Dynamic Drive (www.dynamicdrive.com)
                     For full source code, installation instructions, 100's more DHTML scripts, and Terms Of Use,
                     visit http://www.dynamicdrive.com
                     */


                    var dayarray = new Array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday")
                    var montharray = new Array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December")

                    function getthedate() {
                        var mydate = new Date()
                        var year = mydate.getYear()
                        if (year < 1000)
                            year += 1900
                        var day = mydate.getDay()
                        var month = mydate.getMonth()
                        var daym = mydate.getDate()
                        if (daym < 10)
                            daym = "0" + daym
                        var hours = mydate.getHours()
                        var minutes = mydate.getMinutes()
                        var seconds = mydate.getSeconds()
                        var dn = "AM"
                        if (hours >= 12)
                            dn = "PM"
                        if (hours > 12) {
                            hours = hours - 12
                        }
                        if (hours == 0)
                            hours = 12
                        if (minutes <= 9)
                            minutes = "0" + minutes
                        if (seconds <= 9)
                            seconds = "0" + seconds
                        //change font size here
                        var cdate = "<medium><font color='green' face='Arial'><b>Today is:</font><font color='blue' face='Arial'> " + dayarray[day] + ", " + montharray[month] + " " + daym + ", " + year + " " + hours + ":" + minutes + ":" + seconds + " " + dn
                                + "</b></font></medium>"
                        if (document.all)
                            document.all.clock.innerHTML = cdate
                        else if (document.getElementById)
                            document.getElementById("clock").innerHTML = cdate
                        else
                            document.write(cdate)
                    }
                    if (!document.all && !document.getElementById)
                        getthedate()
                    function goforit() {
                        if (document.all || document.getElementById)
                            setInterval("getthedate()", 1000)
                    }

                </script>
                <span id="clock"></span>
            </p>   
        </div>
        <div class="container" style="margin-top:30px" >
            <p align="center"> <span  style="font-size: 20px; color:blue;"><b><?= $greet ?>,</span>&nbsp;<span style="font-size: 24px; color:maroon;"><?= $u_name ?></span></b></p>
        </div>
        <div class="container" style="margin-top: 80px">
            <h3>
                You are logged in! <span style="color:blue"><?= $rol ?></span>
            </h3>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-3" style="margin-top: 30px">
                    <div class="row">
                        <table class="table table-sm table-dark">
                            <thead align="center">
                                <tr>
                                    <th scope="col" <?= $style ?>><h4>User Details</h4></th>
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

                    <!-- Output Messages Start-->

                    <center><h4><span class="bg-warning text-white"> <?= $errorMessages ?></span></h4></center>
                    <center><h4><span class="bg-success text-white"> <?= $successMessages ?></span></h4></center>

                    <!-- Output Messages End-->





                    <!-- Output to Dashboard Start-->

<?= $outputPage ?>

<?php
if ($stud != "") {
    echo '<table class="table table-bordered table-responsive table-hover table-info">
            <tr>
                <th>S/No</th>
                <th>Reg No</th>
                <th>Name</th>
                <th>' . $score_title . '</th>
                
                
            </tr>
            <form name="enterscore" method="POST" action="">';
    ?>

                        <?= $stud ?>
                        <?php
                        echo '<tr>
                    <td colspan="6">
                        <input type="submit" class="btn btn-primary" value="Save Score" name="savescore">
                        
                    </td>
                </tr>
            </form>
           
        </table>'
                        ;
                    }
                    ?>
                    <!-- Output to Dashboard End-->


                </div>
            </div>
        </div>

<?php
require_once '../Entities/footer.php';
?>
    </body>
</html>
