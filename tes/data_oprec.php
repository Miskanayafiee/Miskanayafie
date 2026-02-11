<?php
// WAJIB ADA DI BARIS PERTAMA: Memulai sesi
session_start();

// 1. Inisialisasi Session Array jika belum ada
// (Agar saat pertama kali dibuka tidak error)
if (!isset($_SESSION['data_panitia'])) {
    $_SESSION['data_panitia'] = [];
}

// 2. Jika Tombol "Simpan" ditekan
if (isset($_POST['simpan'])) {
    // Tangkap data dari form
    $data_baru = [
        'nama'      => $_POST['nama'],
        'nim'       => $_POST['nim'],
        'angkatan'  => $_POST['angkatan'],
        'prodi'     => $_POST['prodi'],
        'divisi'    => $_POST['divisi'],
        'alasan'    => $_POST['alasan']
    ];

    // Masukkan data baru ke dalam Session Array
    // array_push($_SESSION['data_panitia'], $data_baru);
    $_SESSION['data_panitia'][] = $data_baru; 
}

// 3. Fitur Reset (Hapus Semua Data)
if (isset($_POST['hapus_semua'])) {
    session_destroy(); // Hancurkan sesi
    header("Location: data_oprec.php"); // Refresh halaman
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Session</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Pendaftar (Session Storage)</h3>
        <div>
            <a href="belajar.html" class="btn btn-secondary">Tambah Data Lagi</a>
            
            <form method="POST" style="display:inline;">
                <button type="submit" name="hapus_semua" class="btn btn-danger">Reset Tabel</button>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama & NIM</th>
                            <th>Prodi & Angkatan</th>
                            <th>Divisi</th>
                            <th>Alasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($_SESSION['data_panitia'])): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i>Belum ada data di sesi ini. Silakan input dari form.</i>
                                </td>
                            </tr>
                        <?php else: ?>
                            
                            <?php 
                            $no = 1;
                            // Kita pakai array_reverse agar data terbaru muncul di paling atas
                            $data_tampil = array_reverse($_SESSION['data_panitia']); 
                            
                            foreach ($data_tampil as $row): 
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['nama']); ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($row['nim']); ?></small>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['prodi']); ?> <br>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($row['angkatan']); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($row['divisi']); ?></span>
                                </td>
                                <td>
                                    <small><i>"<?= htmlspecialchars($row['alasan']); ?>"</i></small>
                                </td>
                            </tr>
                            <?php endforeach; ?>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer text-muted">
            Total Pendaftar Sesi Ini: <strong><?= count($_SESSION['data_panitia']); ?></strong>
        </div>
    </div>
</div>

</body>
</html>