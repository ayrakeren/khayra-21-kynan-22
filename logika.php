<?php

// 1. Hanya satu kondisi positif
$suhu = "stabil";

if ($suhu == "stabil") {
    echo "Tanaman dapat tumbuh dengan baik.<br>";
}


// 2. Hanya satu kondisi negatif
$suhu = "tidak stabil";

if ($suhu == "tidak stabil") {
    echo "Pertumbuhan tanaman terganggu.<br>";
}


// 3. Dua kondisi
$suhu = "terlalu panas";

if ($suhu == "terlalu panas") {
    echo "Ventilasi akan dibuka.<br>";
} else {
    echo "Ventilasi tetap ditutup.<br>";
}


// 4. Lebih dari 2 kondisi
$kondisi_rumah_kaca = "panas";

if ($kondisi_rumah_kaca == "sangat panas") {
    echo "Kipas dan ventilasi harus dinyalakan.<br>";
} elseif ($kondisi_rumah_kaca == "panas") {
    echo "Ventilasi perlu dibuka.<br>";
} elseif ($kondisi_rumah_kaca == "normal") {
    echo "Kondisi dibiarkan seperti biasa.<br>";
} elseif ($kondisi_rumah_kaca == "terlalu dingin") {
    echo "Pemanas perlu dinyalakan.<br>";
} elseif ($kondisi_rumah_kaca == "kelembapan tinggi") {
    echo "Ventilasi perlu dibuka.<br>";
} elseif ($kondisi_rumah_kaca == "tidak diketahui") {
    echo "Perlu dilakukan pengecekan terlebih dahulu.<br>";
} else {
    echo "Kondisi tidak dikenali.<br>";
}


// 5. Kondisi bersarang (nested)
$jenis_tanaman = "sayuran";
$suhu = "terlalu panas";
$kelembapan = "tinggi";

if ($jenis_tanaman == "sayuran") {

    if ($suhu == "terlalu panas") {
        echo "Ventilasi dibuka.<br>";
    } elseif ($suhu == "normal") {
        echo "Tanaman dirawat seperti biasa.<br>";
    }

} elseif ($jenis_tanaman == "bunga") {

    if ($kelembapan == "tinggi") {
        echo "Ventilasi dibuka.<br>";
    } elseif ($kelembapan == "normal") {
        echo "Tanaman tumbuh dengan baik.<br>";
    }

} else {
    echo "Jenis tanaman tidak dikenali.<br>";
}


// 6. Menggunakan syarat DAN (&&)
$suhu = "tinggi";
$kelembapan = "tinggi";

if ($suhu == "tinggi" && $kelembapan == "tinggi") {
    echo "Ventilasi harus dibuka.<br>";
} elseif ($suhu == "normal" && $kelembapan == "normal") {
    echo "Kondisi rumah kaca tetap dipertahankan.<br>";
} else {
    echo "Kondisi rumah kaca perlu diperiksa secara berkala.<br>";
}


// 7. Menggunakan syarat ATAU (||)
$suhu = "terlalu panas";
$kelembapan = "normal";

if ($suhu == "terlalu panas" || $kelembapan == "terlalu tinggi") {
    echo "Ventilasi harus dibuka.<br>";
} elseif ($suhu == "normal" || $kelembapan == "normal") {
    echo "Rumah kaca dapat dibiarkan seperti biasa.<br>";
} else {
    echo "Kondisi disesuaikan dengan kebutuhan tanaman.<br>";
}

?>
