<?php

session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "phptestdb");

if (!$conn) {
    echo "Not connected to database";
}

$empmsg_email = $empmsg_password = "";

if (isset($_POST["submit"])) {
    $user_email = $_POST["user_email"];
    $user_password = $_POST["user_password"];

    $md5_user_password = md5($user_password);

    if (empty($user_email)) {
        $empmsg_email = "Email is required";
    }
    if (empty($user_password)) {
        $empmsg_password = "Password is required";
    }

    if (!empty($user_email) && !empty($user_password)) {
        $sql = "SELECT * FROM users WHERE user_email = '$user_email' AND user_password = '$md5_user_password'";
        $query = $conn->query($sql);

        if ($query->num_rows > 0) {
            $row = $query->fetch_assoc();
            $_SESSION['login'] = "login success";
            $_SESSION['user_id'] = $row['user_id'];
            // echo 'found';
            header("Location: dashboard.php");

        } else {
            echo "Not found";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Login</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mt-5"></div>
            <div class="col-md-4">
                <?php
                if (isset($_GET["usercreated"])) {
                    echo "User created successfully. Please login.";
                }
                ?>
                <form action="login.php" method="POST">
                    <div class="mt-5">
                        <label class="form-label" for="">Email</label>
                        <input type="email" name="user_email" class="form-control border border-success" value="<?php if (isset($_POST["user_email"]))
                            echo $_POST["user_email"]; ?>" required>
                        <?php if (isset($_POST["submit"])) {
                            echo "<span class='text-danger'>" . $empmsg_email . "</span>";
                        } ?>
                    </div>
                    <div class="mt-2">
                        <label class="form-label" for="">Password</label>
                        <input type="text" name="user_password" class="form-control border border-success" value="<?php if (isset($_POST["user_password"]))
                            echo $_POST["user_password"]; ?>" required>
                        <?php if (isset($_POST["submit"])) {
                            echo "<span class='text-danger'>" . $empmsg_password . "</span>";
                        } ?>
                    </div>
                    <div class="mt-2">
                        <button class="btn btn-success" name="submit">Login</button>
                    </div>
                </form>
                <h5 class="mt-2">Not have an account? <a href="user.php">Register</a> </h5>
            </div>
            <div class="col-md-4"></div>

        </div>
    </div>
</body>

</html>