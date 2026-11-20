<?php
include "koneksi.php";
$nama = $_POST['name'];
$email = $_POST['email'];
$pass = $_POST['password'];
$role = $_POST['role'];

$sql = mysqli_query($koneksi,"INSERT INTO tbuser(nama, email, pass, role) VALUES('$nama', '$email', '$pass', '$role')");;


if (!$sql){
    echo "Gagal memuat" . mysqli_connect_error();
} else {
    header("Location:formUser.php");
}
?>