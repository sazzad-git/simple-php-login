<?php

$conn = mysqli_connect("localhost", "root", "", "phptestdb");

if (!$conn) {
    echo "Not connected to database";
}

$empmsg_firstname = $empmsg_lastname = $empmsg_email = $empmsg_password = $empmsg_password_again = "";

if (isset($_POST["submit"])) {
    $user_first_name = $_POST["user_first_name"];
    $user_last_name = $_POST["user_last_name"];
    $user_email = $_POST["user_email"];
    $user_password = $_POST["user_password"];
    $user_password_again = $_POST["user_password_again"];

    $md5_user_password = md5($user_password);

    // echo $md5_user_password;

    if (empty($user_first_name)) {
        $empmsg_firstname = "First name is required ";
    }
    if (empty($user_last_name)) {
        $empmsg_lastname = "Last name is required";
    }
    if (empty($user_email)) {
        $empmsg_email = "Email is required";
    }
    if (empty($user_password)) {
        $empmsg_password = "Password is required";
    }
    if (empty($user_password_again)) {
        $empmsg_password_again = "Password again is required";
    }

    if (!empty($user_first_name) && !empty($user_last_name) && !empty($user_email) && !empty($user_password) && !empty($user_password_again)) {
        // echo "All fields are filled";

        if ($user_password === $user_password_again) {
            // echo "Passwords match";
            $sql = "INSERT INTO users (user_first_name, user_last_name, user_email, user_password) VALUES ('$user_first_name', '$user_last_name', '$user_email', '$md5_user_password')";

            if ($conn->query($sql) === TRUE) {
                header("Location: login.php?usercreated");
            } else {
                echo "user not submit successfully";
            }

        } else {
            echo "Passwords do not match";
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
                <form action="user.php" method="POST">
                    <div class="mt-5">
                        <label class="form-label" for="">First Name</label>
                        <input type="text" name="user_first_name" class="form-control border border-success" value="<?php if (isset($_POST["user_first_name"]))
                            echo $_POST["user_first_name"]; ?>">
                        <?php if (isset($_POST["submit"])) {
                            echo "<span class='text-danger'>" . $empmsg_firstname . "</span>";
                        } ?>
                    </div>
                    <div class="mt-2">
                        <label class="form-label" for="">Last Name</label>
                        <input type="text" name="user_last_name" class="form-control border border-success" value="<?php if (isset($_POST["user_last_name"]))
                            echo $_POST["user_last_name"]; ?>">
                        <?php if (isset($_POST["submit"])) {
                            echo "<span class='text-danger'>" . $empmsg_lastname . "</span>";
                        } ?>
                    </div>
                    <div class="mt-2">
                        <label class="form-label" for="">Email</label>
                        <input type="email" name="user_email" class="form-control border border-success" value="<?php if (isset($_POST["user_email"]))
                            echo $_POST["user_email"]; ?>">
                        <?php if (isset($_POST["submit"])) {
                            echo "<span class='text-danger'>" . $empmsg_email . "</span>";
                        } ?>
                    </div>
                    <div class="mt-2">
                        <label class="form-label" for="">Password</label>
                        <input type="password" name="user_password" class="form-control border border-success">
                        <?php if (isset($_POST["submit"])) {
                            echo "<span class='text-danger'>" . $empmsg_password . "</span>";
                        } ?>
                    </div>
                    <div class="mt-2">
                        <label class="form-label" for="">Password Again</label>
                        <input type="password" name="user_password_again" class="form-control border border-success">
                        <?php if (isset($_POST["submit"])) {
                            echo "<span class='text-danger'>" . $empmsg_password_again . "</span>";
                        } ?>
                    </div>
                    <div class="mt-2">
                        <button class="btn btn-success" name="submit">Sign Up</button>
                    </div>
                </form>
                <h5 class="mt-2">Already have an account? <a href="login.php">Please Login</a> </h5>
            </div>
            <div class="col-md-4"></div>

        </div>
    </div>
</body>

</html>