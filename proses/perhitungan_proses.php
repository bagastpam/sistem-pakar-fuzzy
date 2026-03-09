<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * FUNGSI KURVA KEANGGOTAAN (Mamdani Optimized)
 * Menggunakan logika bahu untuk kategori ujung (0 dan 100)
 */
function hitungMu($x, $a, $b, $c)
{
    // Kategori Rendah (Bahu Kiri): Jika x di bawah atau sama dengan titik tengah, mu = 1
    if ($a == 0 && $x <= $b)
        return 1;

    // Kategori Tinggi (Bahu Kanan): Jika x di atas atau sama dengan titik tengah, mu = 1
    if ($c == 100 && $x >= $b)
        return 1;

    // Kurva Segitiga Standar (Untuk kategori Sedang atau transisi)
    if ($x <= $a || $x >= $c)
        return 0;
    if ($x == $b)
        return 1;
    if ($x > $a && $x < $b)
        return ($x - $a) / ($b - $a);
    if ($x > $b && $x < $c)
        return ($c - $x) / ($c - $b);

    return 0;
}

if (isset($_POST['hitung'])) {
    if (!isset($_SESSION['user_id'])) {
        die("Silakan login kembali.");
    }
    $user_id = $_SESSION['user_id'];

    // 1. Ambil Input (Pastikan name di form HTML sesuai)
    $inputs = [
        'Frekuensi' => (int) $_POST['frekuensi'],
        'Pembelian' => (int) $_POST['pembelian'],
        'Pengeluaran' => (int) $_POST['pengeluaran'],
        'Impulsif' => (int) $_POST['impulsif'],
        'Psikologis' => (int) $_POST['psikologis'],
        'Sosial' => (int) $_POST['sosial']
    ];

    // 2. FUZZIFIKASI
    $hasil_fuzzifikasi = [];
    foreach ($inputs as $nama_var => $nilai_x) {
        $hasil_fuzzifikasi[$nama_var] = []; // Inisialisasi agar tidak null

        // Gunakan LOWER untuk menghindari masalah Case Sensitive di Database
        $q_v = mysqli_query($conn, "SELECT id FROM variabel WHERE LOWER(nama_variabel) = LOWER('$nama_var')");
        $v_data = mysqli_fetch_assoc($q_v);

        if ($v_data) {
            $v_id = $v_data['id'];
            $q_m = mysqli_query($conn, "SELECT * FROM membership WHERE variabel_id = '$v_id'");
            while ($m = mysqli_fetch_assoc($q_m)) {
                $mu = hitungMu($nilai_x, $m['batas_bawah'], $m['batas_tengah'], $m['batas_atas']);
                $hasil_fuzzifikasi[$nama_var][$m['kategori']] = (float) $mu;
            }
        }
    }

    // 3. INFERENSI & AGREGASI (MIN - MAX) – versi aman
    $q_rules = mysqli_query($conn, "SELECT * FROM rules");
    $nilai_agregasi = ['Ringan' => 0, 'Sedang' => 0, 'Berat' => 0];

    while ($r = mysqli_fetch_assoc($q_rules)) {
        $text = strtolower($r['rule_text']);

        // Pecah rule menjadi pasangan "variabel kategori"
        // Contoh: "IF Frekuensi Tinggi AND Pembelian Tinggi" → [["frekuensi","tinggi"], ["pembelian","tinggi"]]
        preg_match_all('/([a-z]+)\s+(rendah|sedang|tinggi)/i', $text, $matches, PREG_SET_ORDER);

        if (empty($matches))
            continue;

        $mu_list = [];
        foreach ($matches as $m) {
            $var = ucfirst(strtolower($m[1]));
            $kat = ucfirst(strtolower($m[2]));
            if (isset($hasil_fuzzifikasi[$var][$kat])) {
                $mu_list[] = $hasil_fuzzifikasi[$var][$kat];
            } else {
                $mu_list[] = 0;
            }
        }

        if (!empty($mu_list)) {
            $alfa_predikat = min($mu_list); // AND = MIN
            $output_rule = ucfirst(strtolower($r['hasil'])); // Ringan/Sedang/Berat

            // Agregasi per kategori = MAX
            if ($alfa_predikat > $nilai_agregasi[$output_rule]) {
                $nilai_agregasi[$output_rule] = $alfa_predikat;
            }
        }
    }

    // 4. DEFUZZIFIKASI (Centroid)
    $titik_tengah = ['Ringan' => 25, 'Sedang' => 50, 'Berat' => 85];
    $pembilang = 0;
    $penyebut = 0;

    foreach ($nilai_agregasi as $kat => $mu_max) {
        $pembilang += ($titik_tengah[$kat] * $mu_max);
        $penyebut += $mu_max;
    }

    $nilai_akhir = ($penyebut > 0) ? ($pembilang / $penyebut) : 0;

    // Tentukan Kategori Final
    if ($nilai_akhir >= 70)
        $kategori_final = "Berat";
    elseif ($nilai_akhir >= 40)
        $kategori_final = "Sedang";
    else
        $kategori_final = "Ringan";

    // 5. SIMPAN KE DATABASE
    $query_master = "INSERT INTO perhitungan (user_id, frekuensi, pembelian, pengeluaran, impulsif, psikologis, sosial, nilai_akhir, kategori, created_at) 
                     VALUES ('$user_id', '{$inputs['Frekuensi']}', '{$inputs['Pembelian']}', '{$inputs['Pengeluaran']}', '{$inputs['Impulsif']}', '{$inputs['Psikologis']}', '{$inputs['Sosial']}', '$nilai_akhir', '$kategori_final', NOW())";

    if (mysqli_query($conn, $query_master)) {
        $perhitungan_id = mysqli_insert_id($conn);
        foreach ($inputs as $nama => $nilai) {
            // Ambil derajat keanggotaan tertinggi untuk detail
            $nf = (!empty($hasil_fuzzifikasi[$nama])) ? max($hasil_fuzzifikasi[$nama]) : 0;

            mysqli_query($conn, "INSERT INTO hasil_detail (perhitungan_id, variabel, nilai_input, nilai_fuzzy) 
                                 VALUES ('$perhitungan_id', '$nama', '$nilai', '$nf')");
        }
        header("Location: ../user/riwayat.php");
        exit;
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}