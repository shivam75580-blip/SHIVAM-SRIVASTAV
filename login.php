<?php
session_start();
include("connect.php");

$mobile = $_POST['mobile'];
$password = $_POST['password'];
$role = $_POST['role'];

// User ko check karo
$check = mysqli_query($connect, "SELECT * FROM user WHERE mobile='$mobile' AND password='$password' AND role='$role'");

if (mysqli_num_rows($check) > 0) {
    $userdata = mysqli_fetch_array($check);

    // Agar user voter hai (role = 1), tabhi groups laana hai
    if ($userdata['role'] == 1) {
        $groups = mysqli_query($connect, "SELECT * FROM user WHERE role = 2");
        $groupdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);
        $_SESSION['groupdata'] = $groupdata; // ✅ singular name fix
    }

    // Session me user data store karo
    $_SESSION['userdata'] = $userdata;

    echo '
    <script>
        alert("Login Successful!");
        window.location = "../routes/dashboard.php";
    </script>
    ';
} else {
    echo '
    <script>
        alert("Invalid Login Credentials! Please try again.");
        window.location = "../routes/login.html";
    </script>
    ';
}
?>
