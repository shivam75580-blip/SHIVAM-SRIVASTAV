<?php
include("connect.php");

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'];
$address = $_POST['address'];
$role = $_POST['role'];

$image = $_FILES['photo']['name'];
$tmp_name = $_FILES['photo']['tmp_name'];
$folder = "../uploads/" . $image;

if ($password == $cpassword) {
    move_uploaded_file($tmp_name, $folder);

    $insert = mysqli_query($connect, "INSERT INTO user (name, mobile, password, address, photo, role, status, vote) 
    VALUES ('$name', '$mobile', '$password', '$address', '$image', '$role', 0, 0)");

    if ($insert) {
        echo '<script>alert("Registration Successful!"); window.location="../routes/login.html";</script>';
    } else {
        echo "Database Error: " . mysqli_error($connect);
    }
} else {
    echo '<script>alert("Passwords do not match!"); window.location="../routes/register.html";</script>';
}
?>
