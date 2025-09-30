<?php
include("../controllers/UserModel.php");
$err = "";
$user = new UserModel($con);
if (isset($_POST['username'])) {
    $userLogin = $_POST['username'];
    $passwordLogin = $_POST['password'];

    $result = $user->selectUser($userLogin);
    if ($result) {
        foreach ($result as $row) {
            if ($userLogin == $row["username"] && $passwordLogin == $row["password"]) {
                header("Location: dashboard.php");
            }
        }
    } else {
        $err = '<div class="alert alert-danger" role="alert">
  Username or Password incorrect!
</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <style>
        .main {
            width: 400px;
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
        <h1>Login</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="username" class="form-control" placeholder="Username...">
            <input type="password" name="password" class="form-control" placeholder="Password...">
            <input type="submit" value="Login" class="btn btn-primary">
        </form>
        <?php
            echo $err;
        ?>
    </div>
</body>

</html>