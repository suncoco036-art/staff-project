<?php
include("../controllers/StaffModel.php");
$staff = new StaffModel($con);
$restult = $staff->selectAllStaff();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <style>
        td{
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <div class="container text-center">
        <div class="row">
            <div class="col">
                <h2>WELCOME TO SMS</h2>
            </div>
            <div class="col">
                <p>Logo Company</p>
            </div>
            <div class="col">
                <a href="login.php">Logout</a>
            </div>
        </div>

        <div class="row">
            <div class="col">

            </div>
            <div class="col">
                <a href="addStaff.php" class="btn btn-primary">Add New Staff</a>
            </div>
            <div class="col">

            </div>
        </div>
        <br>
        <div class="row">
            <table class="table table-hover">
                <tr>
                    <th>No</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Action</th>
                </tr>
                <?php
                    $i=1;
                    foreach($restult as $row){
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><img src="<?php echo $row['photo'] ?>" alt="" width="200px" height="200px"></td>
                    <td><?php echo $row['lastname'] . " ".$row['firstname']; ?></td>
                    <td><?php echo $row['gender'] ?></td>
                    <td><?php echo $row['dob'] ?></td>
                    <td>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" data-id="<?php echo $row['id']; ?>" title="View" ><i class="fa-solid fa-eye"></i></a> | 
                        <a href="staffEdit.php?id=<?php echo $row['id']; ?>"><i class="fa-solid fa-pen-to-square"></i></a> | 
                        <a href="deleteStaff.php?id=<?php echo $row['id']; ?>" onclick="return confirm('តើអ្នកប្រកដចិត្តថាចង់លុបខ្ញុំចេះពីបេះដូងរបស់អ្នក?')"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
                <?php
                $i++;
                    }
                ?>
            </table>
        </div>
    </div>
<!-- Modal Box for Staff View -->

<!-- Modal -->
<div class="modal fade modal-lg" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Staff Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-8 col-sm-6">
            <img src="" alt="" id="staffPhoto" width="300px">
          </div>
          <div class="col-4 col-sm-6">
            <p><b>Full Name:</b> <span id="staffName"></span></p>
            <p><b>Gender:</b> <span id="staffGender"></span></p>
            <p><b>Date of Birth:</b> <span id="staffDOB"></span></p>
            <p><b>Current Address:</b> <span id="staffAddress"></span></p>
            <p><b>Date Created:</b> <span id="staffCreated"></span></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Modal Box -->
<script>
    var myModal = document.getElementById("exampleModal");
    myModal.addEventListener('show.bs.modal', function(event){
        var button = event.relatedTarget;
        var staffID = button.getAttribute('data-id');

        fetch('getStaff.php?id=' + staffID)
            .then(res => res.json())
            .then(data => {
                document.getElementById("staffPhoto").src = data.photo;
                document.getElementById("staffName").textContent = data.lastname + " " + data.firstname;
                document.getElementById("staffGender").textContent = data.gender;
                document.getElementById("staffDOB").textContent = data.dob;
                document.getElementById("staffAddress").textContent = data.current_address;
                document.getElementById("staffCreated").textContent = data.date_create;
            })
    });
</script>
</body>

</html>