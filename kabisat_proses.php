<?php
// Membaca input tahun dari form
$tahun = $_POST['tahun'];

// Logika penentuan tahun kabisat
if (($tahun % 4 == 0) && ($tahun % 100 != 0) || ($tahun % 400 == 0)) {
    $status = "adalah Tahun Kabisat";
} else {
    $status = "bukan Tahun Kabisat";
}

echo "Tahun yang Anda masukkan **" . $tahun . "** " . $status . ".";
?>