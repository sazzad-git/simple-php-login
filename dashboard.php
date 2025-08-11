<?php
session_start();

if (empty($_SESSION['login'])) {
    header('Location: login.php');
    exit();
}

// DB connection
$conn = mysqli_connect("localhost", "root", "", "phptestdb");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get user ID from session
$user_id = $_SESSION['user_id'];

// Fetch user info
$sql = "SELECT * FROM users WHERE user_id = $user_id";
$query = mysqli_query($conn, $sql);

if ($query && mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);
    $firstName = $user['user_first_name'];
    $lastName = $user['user_last_name'];
    $email = $user['user_email'];
} else {
    echo "User not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>

    <h2>Welcome, <?php echo $firstName . ' ' . $lastName; ?></h2>
    <p>Email: <?php echo $email; ?></p>

    <a class="btn btn-success" href="logout.php">Logout</a>

</body>

</html>