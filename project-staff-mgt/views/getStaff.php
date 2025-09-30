<?php
    include("../controllers/StaffModel.php");
    $staff = new StaffModel($con);

    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $result= $staff->selectStaffById($id);
        header("Content-Type: application/json");
        echo json_encode($result);
    }
?>