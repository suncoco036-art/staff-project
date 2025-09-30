<?php
    include("../controllers/StaffModel.php");

    $id = $_GET['id'];
    $staff = new StaffModel($con);

    $result = $staff->deleteStaff($id);

    if($result){
        header("Location: dashboard.php");
    }else{
        echo "Staff delete fail.";
    }
?>