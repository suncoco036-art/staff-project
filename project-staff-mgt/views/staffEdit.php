<?php
    include("../controllers/StaffModel.php");
    $staff = new StaffModel($con);
    $id = $_GET['id'];
    $result = $staff->selectStaffById($id);

    if(isset($_POST['firstname'])){
        $firstName = $_POST["firstname"];
        $lastName = $_POST["lastname"];
        $gender = $_POST["gender"];
        $dob = $_POST["dob"];
        $current_address = $_POST["current_address"];
        $updatePhotoDirectory = "../storage/photos/" . basename($_FILES['staffPhoto']['name']);
        $temp = $_FILES['staffPhoto']['tmp_name'];

        //លុបរូបថតចាស់ចេញពី Folder
        unlink($result['photo']);
        if (move_uploaded_file($temp, $updatePhotoDirectory)) {
        $staff->updateStaff($id, $firstName, $lastName, $gender, $dob, $current_address, $updatePhotoDirectory);
        header("Location: dashboard.php");
    } else {
        $err = '<div class="alert alert-danger" role="alert">Staff update fail!</div>';
    }
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Staff</title>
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
        <h1>Edit Staff Info</h1>
        <hr>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="text" name="firstname" class="form-control" placeholder="Firstname" value="<?php echo $result['firstname']; ?>">
            <input type="text" name="lastname" class="form-control" placeholder="Lastname" value="<?php echo $result['lastname']; ?>">
            <p>Select gender:</p>
            <input type="radio" name="gender" value="Male" class="form-check-input" <?php if($result['gender'] == 'Male') {echo "checked";} ?> > <label for="gender">Male</label>
            <input type="radio" name="gender" value="Female" class="form-check-input" <?php if($result['gender'] == 'Female') {echo "checked";} ?> > <label for="gender">Female</label>
            <input type="radio" name="gender" value="Others" class="form-check-input" <?php if($result['gender'] == 'Others') {echo "checked";} ?> > <label for="gender">Others</label>
            <br>
            <input type="date" name="dob" class="form-control" value="<?php echo $result['dob']; ?>">
            <p>Current Address:</p>
            <textarea name="current_address" class="form-control"><?php echo $result['current_address']; ?></textarea>
            <br>
            <p>Old Photo</p>
            <p><img src="<?php echo $result['photo']; ?>" width="200px"></p>
            <input type="file" name="staffPhoto" class="form-control">
            <input type="submit" value="Update" class="btn btn-primary">
        </form>
        <?php
        echo $err;
        ?>
    </div>
</body>

</html>