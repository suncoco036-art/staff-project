<?php
include("../controllers/StaffModel.php");
$err = "";
$staff = new StaffModel($con);
if (isset($_POST["firstname"])) {
    $firstName = $_POST["firstname"];
    $lastName = $_POST["lastname"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $current_address = $_POST["current_address"];
    $photoDirectory = "../storage/photos/" . basename($_FILES['staffPhoto']['name']);
    $temp = $_FILES['staffPhoto']['tmp_name'];
    $date_insert = date("Y-m-d H:i:s");

    if (move_uploaded_file($temp, $photoDirectory)) {
        $staff->insertStaff($firstName, $lastName, $gender, $dob, $current_address, $photoDirectory, $date_insert);
        header("Location: dashboard.php");
    } else {
        $err = '<div class="alert alert-danger" role="alert">Staff insert fail!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <style>
        .main {
            width: 600px;
            margin: 0 auto;
            border: 1px solid silver;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
        }

        input {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="main">
        <h1>Add a New Staff</h1>
        <hr>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="text" name="firstname" class="form-control" placeholder="Firstname">
            <input type="text" name="lastname" class="form-control" placeholder="Lastname">
            <p>Select gender:</p>
            <input type="radio" name="gender" value="Male" class="form-check-input"> <label for="gender">Male</label>
            <input type="radio" name="gender" value="Female" class="form-check-input"> <label for="gender">Female</label>
            <input type="radio" name="gender" value="Others" class="form-check-input"> <label for="gender">Others</label>
            <br>
            <input type="date" name="dob" class="form-control">
            <p>Current Address:</p>
            <textarea name="current_address" class="form-control"></textarea>
            <br>
            <input type="file" name="staffPhoto" class="form-control">
            <input type="submit" value="Save" class="btn btn-primary">
        </form>
        <?php
        echo $err;
        ?>
    </div>
</body>

</html>