<?php
session_start(); // Mulai session agar array tetap tersimpan antar halaman

// Jika alamat dibuka dengan ?reset=1, hapus data di session agar kembali ke data awal
if (isset($_GET['reset'])) { unset($_SESSION['siswa']); }

// Daftar nama mata pelajaran (urutannya sama dengan posisi nilai di array siswa: index 1, 2, 3)
$mapel = [1 => 'Matematika', 2 => 'Bahasa', 3 => 'IPA'];

// Jika array siswa belum ada, buat dulu (urutan: nama, matematika, bahasa, ipa)
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [
        ['Aldi', 75, 89, 90],   // Data siswa ke-1
        ['Citra', 90, 78, 80],  // Data siswa ke-2
        ['Ari', 70, 68, 65],    // Data siswa ke-3
    ];
}

// Jika tombol Tambah Data ditekan (form dikirim lewat POST)
if (isset($_POST['nama'])) {
    // Tambahkan data baru ke akhir array (yang tersimpan di session)
    $_SESSION['siswa'][] = [$_POST['nama'], (int)$_POST['mat'], (int)$_POST['bhs'], (int)$_POST['ipa']];
    // Muat ulang halaman agar data tidak terkirim dua kali saat refresh
    header('Location: index.php');
    // Hentikan program
    exit;
}

$siswa = $_SESSION['siswa']; // Ambil array siswa untuk dipakai di halaman
$mode = 'daftar';            // Secara default tampilkan halaman daftar nilai

// Jika ada ?index=... di alamat, berarti halaman Detail yang dibuka
if (isset($_GET['index'])) {
    // Jika nomor siswa tidak ada di array, kembali ke halaman utama
    if (!isset($siswa[$_GET['index']])) { header('Location: index.php'); exit; }
    $mode = 'detail';                         // Ubah mode menjadi detail
    $s = $siswa[$_GET['index']];              // Ambil siswa sesuai nomor di URL
    $total = $s[1] + $s[2] + $s[3];           // Hitung nilai total
    $rata = round($total / 3, 2);             // Hitung rata-rata
    $lulus = $rata >= 70;                     // true jika lulus
    $tinggi = -1;                             // Nilai tertinggi sementara
    $rendah = 101;                            // Nilai terendah sementara
    $m_tinggi = '';                           // Nama mapel nilai tertinggi
    $m_rendah = '';                           // Nama mapel nilai terendah
    // Ulangi tiga mata pelajaran milik siswa ini
    foreach ($mapel as $k => $nama_mapel) {
        if ($s[$k] > $tinggi) { $tinggi = $s[$k]; $m_tinggi = $nama_mapel; } // Simpan jika lebih tinggi
        if ($s[$k] < $rendah) { $rendah = $s[$k]; $m_rendah = $nama_mapel; } // Simpan jika lebih rendah
    }
} else {
    // Mode daftar: siapkan variabel untuk statistik seluruh kelas
    $rata2 = [];        // Wadah semua rata-rata siswa
    $tinggi = -1;       // Nilai tertinggi sementara
    $info_tinggi = '';  // Pemilik nilai tertinggi
    $rendah = 101;      // Nilai terendah sementara
    $info_rendah = '';  // Pemilik nilai terendah
    $jml_lulus = 0;     // Penghitung siswa lulus
    $jml_tidak = 0;     // Penghitung siswa tidak lulus
    // Ulangi setiap siswa
    foreach ($siswa as $x) {
        $r = round(($x[1] + $x[2] + $x[3]) / 3, 2); // Hitung rata-rata siswa
        $rata2[] = $r;                               // Simpan rata-rata ke wadah
        if ($r >= 70) { $jml_lulus++; } else { $jml_tidak++; } // Hitung lulus / tidak lulus
        // Ulangi tiga mata pelajaran untuk mencari nilai tertinggi dan terendah
        foreach ($mapel as $k => $nama_mapel) {
            if ($x[$k] > $tinggi) { $tinggi = $x[$k]; $info_tinggi = $x[0] . ' - ' . $nama_mapel; } // Simpan jika lebih tinggi
            if ($x[$k] < $rendah) { $rendah = $x[$k]; $info_rendah = $x[0] . ' - ' . $nama_mapel; } // Simpan jika lebih rendah
        }
    }
    // Hitung rata-rata kelas (jika ada data)
    $rata_kelas = count($rata2) > 0 ? round(array_sum($rata2) / count($rata2), 2) : 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> <!-- Encoding karakter -->
    <title>Aplikasi Pengolahan Nilai Ujian</title> <!-- Judul tab -->
    <link rel="stylesheet" href="style.css"> <!-- Hubungkan file CSS -->
</head>
<body>
    <div class="wadah"> <!-- Pembungkus seluruh halaman -->

    <?php if ($mode == 'detail'): ?> <!-- ===== TAMPILAN HALAMAN DETAIL ===== -->

        <h3>Detail Nilai Siswa</h3> <!-- Judul halaman detail -->
        <table class="data"> <!-- Tabel nilai siswa -->
            <tr> <!-- Baris judul kolom -->
                <th>Nama</th> <!-- Kolom nama -->
                <th class="tengah">Matematika</th> <!-- Kolom matematika -->
                <th class="tengah">Bahasa</th> <!-- Kolom bahasa -->
                <th class="tengah">IPA</th> <!-- Kolom IPA -->
                <th class="tengah">Rata-rata</th> <!-- Kolom rata-rata -->
                <th class="tengah">Keterangan</th> <!-- Kolom keterangan -->
            </tr>
            <tr> <!-- Baris data -->
                <td><?= htmlspecialchars($s[0]) ?></td> <!-- Nama -->
                <td class="tengah"><?= $s[1] ?></td> <!-- Matematika -->
                <td class="tengah"><?= $s[2] ?></td> <!-- Bahasa -->
                <td class="tengah"><?= $s[3] ?></td> <!-- IPA -->
                <td class="tengah"><?= number_format($rata, 2) ?></td> <!-- Rata-rata -->
                <td class="tengah <?= $lulus ? 'hijau' : 'merah' ?>"><?= $lulus ? 'Lulus' : 'Tidak Lulus' ?></td> <!-- Keterangan berwarna -->
            </tr>
        </table>

        <table class="statistik"> <!-- Tabel ringkasan siswa -->
            <tr><th>Nilai Total</th><td><?= number_format($total, 2) ?></td></tr> <!-- Nilai total -->
            <tr><th>Nilai Tertinggi</th><td><?= $tinggi ?> (<?= $m_tinggi ?>)</td></tr> <!-- Nilai tertinggi + mapel -->
            <tr><th>Nilai Terendah</th><td><?= $rendah ?> (<?= $m_rendah ?>)</td></tr> <!-- Nilai terendah + mapel -->
        </table>

        <p><a href="index.php">&laquo; Kembali ke Daftar Nilai</a></p> <!-- Link kembali ke daftar -->

    <?php else: ?> <!-- ===== TAMPILAN HALAMAN DAFTAR NILAI ===== -->

        <div class="kop"> <!-- Kop sekolah -->
            <h1>Aplikasi Pengolahan Nilai Ujian</h1> <!-- Judul -->
            <h2>SMK Negeri 1 Tengaran</h2> <!-- Nama sekolah -->
            <p>Jl. Darun'naim Desa Karangduren Kec. Tengaran Kab. Semarang</p> <!-- Alamat -->
        </div>

        <form method="post" class="form"> <!-- Form input data -->
            <label>Nama Siswa:</label> <!-- Label nama -->
            <input type="text" name="nama" required> <!-- Input nama -->
            <label>Nilai Matematika:</label> <!-- Label matematika -->
            <input type="number" name="mat" min="0" max="100" required> <!-- Input matematika -->
            <label>Nilai Bahasa:</label> <!-- Label bahasa -->
            <input type="number" name="bhs" min="0" max="100" required> <!-- Input bahasa -->
            <label>Nilai IPA:</label> <!-- Label IPA -->
            <input type="number" name="ipa" min="0" max="100" required> <!-- Input IPA -->
            <button>Tambah Data</button> <!-- Tombol kirim -->
        </form>

        <h3>Daftar Nilai Siswa</h3> <!-- Judul tabel -->
        <table class="data"> <!-- Tabel nilai -->
            <tr> <!-- Baris judul kolom -->
                <th class="tengah">No</th> <!-- Kolom nomor -->
                <th>Nama</th> <!-- Kolom nama -->
                <th class="tengah">Matematika</th> <!-- Kolom matematika -->
                <th class="tengah">Bahasa</th> <!-- Kolom bahasa -->
                <th class="tengah">IPA</th> <!-- Kolom IPA -->
                <th class="tengah">Rata-rata</th> <!-- Kolom rata-rata -->
                <th class="tengah">Keterangan</th> <!-- Kolom keterangan -->
                <th class="tengah">Detail</th> <!-- Kolom detail -->
            </tr>
            <?php foreach ($siswa as $i => $x): ?> <!-- Ulangi tiap siswa -->
                <?php $r = round(($x[1] + $x[2] + $x[3]) / 3, 2); ?> <!-- Hitung rata-rata -->
                <?php $ok = $r >= 70; ?> <!-- true jika lulus -->
                <tr> <!-- Baris data siswa -->
                    <td class="tengah"><?= $i + 1 ?></td> <!-- Nomor urut -->
                    <td><?= htmlspecialchars($x[0]) ?></td> <!-- Nama (aman dari kode HTML) -->
                    <td class="tengah"><?= $x[1] ?></td> <!-- Matematika -->
                    <td class="tengah"><?= $x[2] ?></td> <!-- Bahasa -->
                    <td class="tengah"><?= $x[3] ?></td> <!-- IPA -->
                    <td class="tengah"><?= number_format($r, 2) ?></td> <!-- Rata-rata 2 desimal -->
                    <td class="tengah <?= $ok ? 'hijau' : 'merah' ?>"><?= $ok ? 'Lulus' : 'Tidak Lulus' ?></td> <!-- Keterangan berwarna -->
                    <td class="tengah"><a href="index.php?index=<?= $i ?>">Detail</a></td> <!-- Link ke detail (halaman yang sama) -->
                </tr>
            <?php endforeach; ?> <!-- Akhir perulangan siswa -->
        </table>

        <h3>Statistik Nilai</h3> <!-- Judul statistik -->
        <table class="statistik"> <!-- Tabel statistik -->
            <tr><th>Nilai Tertinggi</th><td><?= $tinggi ?> (<?= htmlspecialchars($info_tinggi) ?>)</td></tr> <!-- Nilai tertinggi -->
            <tr><th>Nilai Terendah</th><td><?= $rendah ?> (<?= htmlspecialchars($info_rendah) ?>)</td></tr> <!-- Nilai terendah -->
            <tr><th>Rata-rata Kelas</th><td><?= number_format($rata_kelas, 2) ?></td></tr> <!-- Rata-rata kelas -->
            <tr><th>Jumlah Lulus</th><td class="hijau"><?= $jml_lulus ?> siswa</td></tr> <!-- Jumlah lulus -->
            <tr><th>Jumlah Tidak Lulus</th><td class="merah"><?= $jml_tidak ?> siswa</td></tr> <!-- Jumlah tidak lulus -->
        </table>

    <?php endif; ?> <!-- Akhir pilihan tampilan -->

    </div>
</body>
</html>
