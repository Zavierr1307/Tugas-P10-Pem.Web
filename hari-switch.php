<?php
// Mengambil angka bulan saat ini (1=Januari, 12=Desember)
$angka_bulan = date("n");

// Mengambil nama tahun untuk penentuan bulan Februari (kabisat)
$tahun = date("Y");

$nama_bulan = "";
$jumlah_hari = 0;

// Menentukan nama bulan dan jumlah hari menggunakan SWITCH
switch ($angka_bulan) {
    case 1:
        $nama_bulan = "Januari";
        $jumlah_hari = 31;
        break;
    case 2:
        $nama_bulan = "Februari";
        // Cek kabisat: habis dibagi 4 TAPI tidak habis dibagi 100, ATAU habis dibagi 400
        if (($tahun % 4 == 0) && ($tahun % 100 != 0) || ($tahun % 400 == 0)) {
            $jumlah_hari = 29; // Kabisat
        } else {
            $jumlah_hari = 28; // Bukan Kabisat
        }
        break;
    case 3:
        $nama_bulan = "Maret";
        $jumlah_hari = 31;
        break;
    case 4:
        $nama_bulan = "April";
        $jumlah_hari = 30;
        break;
    case 5:
        $nama_bulan = "Mei";
        $jumlah_hari = 31;
        break;
    case 6:
        $nama_bulan = "Juni";
        $jumlah_hari = 30;
        break;
    case 7:
        $nama_bulan = "Juli";
        $jumlah_hari = 31;
        break;
    case 8:
        $nama_bulan = "Agustus";
        $jumlah_hari = 31;
        break;
    case 9:
        $nama_bulan = "September";
        $jumlah_hari = 30;
        break;
    case 10:
        $nama_bulan = "Oktober";
        $jumlah_hari = 31;
        break;
    case 11:
        $nama_bulan = "November";
        $jumlah_hari = 30;
        break;
    case 12:
        $nama_bulan = "Desember";
        $jumlah_hari = 31;
        break;
    default:
        $nama_bulan = "Tidak diketahui";
        $jumlah_hari = 0;
        break;
}

echo "Bulan saat ini adalah **" . $nama_bulan . " (" . $angka_bulan . "/" . $tahun . ")**.<br/>";
echo "Jumlah hari dalam bulan **" . $nama_bulan . "** adalah **" . $jumlah_hari . " hari**.";
?>