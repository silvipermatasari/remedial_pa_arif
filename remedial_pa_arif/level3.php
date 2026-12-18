<?php
// LEVEL 3 - Rekap + Function

$dataSiswa = [
    "Raka" => [88, 76, 92],
    "Sinta" => [65, 70, 60],
    "Fajar" => [95, 90, 98],
    "Maya" => [72, 68, 80]
];

// Function menghitung rata-rata
function hitungRata($nilai) {
    return array_sum($nilai) / count($nilai);
}

// Function menentukan grade
function tentukanGrade($rata) {
    if ($rata >= 85) {
        return "A";
    } elseif ($rata >= 75) {
        return "B";
    } else {
        return "C";
    }
}

$totalRata = 0;
$jumlahSiswa = count($dataSiswa);

$nilaiTertinggi = 0;
$siswaTertinggi = "";

// Perulangan data siswa
foreach ($dataSiswa as $nama => $nilai) {

    $rata = hitungRata($nilai);
    $grade = tentukanGrade($rata);

    // Menentukan status kelulusan
    if ($rata >= 75) {
        $status = "Lulus";
    } else {
        $status = "Belum Lulus";
    }

    // Menampilkan hasil
    echo "$nama | ";
    echo number_format($rata, 2) . " | ";
    echo "$grade | $status<br>";

    // Menghitung rata-rata kelas
    $totalRata += $rata;

    // Mencari nilai tertinggi
    if ($rata > $nilaiTertinggi) {
        $nilaiTertinggi = $rata;
        $siswaTertinggi = $nama;
    }
}

// Menghitung rata-rata kelas
$rataKelas = $totalRata / $jumlahSiswa;

// Menampilkan hasil akhir
echo "Rata-rata kelas: " .
     number_format($rataKelas, 2) . "<br>";

echo "Tertinggi: $siswaTertinggi (" .
     number_format($nilaiTertinggi, 2) . ")";
?>