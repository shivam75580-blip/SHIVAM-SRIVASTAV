<?php
session_start();
include("connect.php");

if (!isset($_SESSION['userdata'])) {
    header("location: ../routes/login.html");
    exit();
}

$userdata = $_SESSION['userdata'];

if (!isset($_POST['gid']) || !isset($_POST['gvotes'])) {
    echo '<script>alert("Invalid vote request!"); window.location="../routes/dashboard.php";</script>';
    exit();
}

$gid = $_POST['gid'];
$votes = (int)$_POST['gvotes'];
$uid = $userdata['id'];
$update_votes = $votes + 1;

// ✅ Step 1: Update group votes (column name is 'vote')
$update_group = mysqli_query($connect, "UPDATE user SET vote='$update_votes' WHERE id='$gid'");

// ✅ Step 2: Update user status
$update_user_status = mysqli_query($connect, "UPDATE user SET status=1 WHERE id='$uid'");

if ($update_group && $update_user_status) {
    $groups = mysqli_query($connect, "SELECT * FROM user WHERE role=2");
    $groupdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);

    $_SESSION['userdata']['status'] = 1;
    $_SESSION['groupdata'] = $groupdata;

    echo '
    <script>
        alert("✅ Vote cast successfully!");
        window.location = "../routes/dashboard.php";
    </script>
    ';
} else {
    echo '
    <script>
        alert("Database error: '.mysqli_error($connect).'");
        window.location = "../routes/dashboard.php";
    </script>
    ';
}
?>
