<?php
$username = $_POST['username'];
$password = $_POST['pass'];
if ((($username == "jake") && ($password == "edan")) ||
    (($username == "amir") && ($password == "passamir"))) {
    echo "Login sukses";
}
else {
    echo "Login gagal";
}
?>