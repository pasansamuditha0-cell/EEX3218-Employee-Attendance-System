<?php
session_start();
include("db_connect.php");

if (isset($_POST['login_btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM SYSTEM_USER WHERE Username = '$username' AND Password = '$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id']  = $row['User_ID'];
        $_SESSION['username'] = $row['Username'];
        $_SESSION['role']     = $row['Role'];

        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>
                alert('Invalid Username or Password! Please try again.');
                window.location.href = 'index.html';
              </script>";
    }
} else {
    header("Location: index.html");
    exit();
}
?>