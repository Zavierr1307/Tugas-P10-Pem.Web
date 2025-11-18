<?php
// Membaca input jam kerja
$jam_kerja = $_POST['jam_kerja'];

$upah_normal_per_jam = 2000;
$jam_normal = 48;
$upah_lembur_per_jam = 3000;
$total_upah = 0;
$jam_lembur = 0;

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

echo "Jumlah Jam Kerja: **" . $jam_kerja . " jam**<br/>";
echo "Jam Lembur: **" . $jam_lembur . " jam**<br/>";
echo "Total Upah yang diterima: **Rp. " . number_format($total_upah, 0, ',', '.') . ",-**";
?>