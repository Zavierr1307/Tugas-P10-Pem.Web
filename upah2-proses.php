<?php
// Membaca input jam kerja dan golongan
$jam_kerja = $_POST['jam_kerja'];
$golongan = $_POST['golongan'];

$upah_lembur_per_jam = 3000;
$jam_normal = 48;
$upah_normal_per_jam = 0;
$total_upah = 0;
$jam_lembur = 0;

// Menentukan Upah Normal berdasarkan Golongan menggunakan IF/ELSE IF
if ($golongan == 'A') {
    $upah_normal_per_jam = 4000;
} elseif ($golongan == 'B') {
    $upah_normal_per_jam = 5000;
} elseif ($golongan == 'C') {
    $upah_normal_per_jam = 6000;
} elseif ($golongan == 'D') {
    $upah_normal_per_jam = 7500;
}

if ($jam_kerja > $jam_normal) {
    // Ada jam lembur
    $jam_lembur = $jam_kerja - $jam_normal;
    $upah_normal = $jam_normal * $upah_normal_per_jam;
    $upah_lembur = $jam_lembur * $upah_lembur_per_jam;
    $total_upah = $upah_normal + $upah_lembur;
} else {
    // Tidak ada jam lembur
    $total_upah = $jam_kerja * $upah_normal_per_jam;
}

echo "Golongan Karyawan: **" . $golongan . "**<br/>";
echo "Jumlah Jam Kerja: **" . $jam_kerja . " jam**<br/>";
echo "Upah Normal per Jam: **Rp. " . number_format($upah_normal_per_jam, 0, ',', '.') . ",-**<br/>";
echo "Jam Lembur: **" . $jam_lembur . " jam**<br/>";
echo "Total Upah yang diterima: **Rp. " . number_format($total_upah, 0, ',', '.') . ",-**";
?>