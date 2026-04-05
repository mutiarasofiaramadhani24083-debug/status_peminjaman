<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Peminjaman Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f4f8; }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.08); border-radius: 12px; }
        .card-header { border-radius: 12px 12px 0 0 !important; font-weight: 600; }
        .stat-card { border-radius: 12px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-3px); }
        .badge-level { font-size: 0.9rem; padding: 8px 16px; border-radius: 20px; }
        .info-row { border-bottom: 1px solid #f0f0f0; padding: 10px 0; }
        .info-row:last-child { border-bottom: none; }
        .alert { border-radius: 10px; border: none; }
        .progress { border-radius: 50px; height: 10px; }
        .progress-bar { border-radius: 50px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-book-half me-2"></i>PERPUSTAKAAN DIGITAL
        </a>
        <span class="text-white-50 small">Sistem Manajemen Anggota</span>
    </div>
</nav>

<div class="container py-5">
    <h2 class="fw-bold mb-1"><i class="bi bi-person-badge text-primary me-2"></i>Status Peminjaman Anggota</h2>
    <p class="text-muted mb-4">Informasi lengkap status peminjaman dan denda anggota perpustakaan</p>

    <?php
    // ============================================
    // DATA ANGGOTA
    // ============================================
    $nama_anggota       = "Budi Santoso";
    $id_anggota         = "AGT-2024-0087";
    $total_pinjaman     = 2;       // buku yang sedang dipinjam saat ini
    $buku_terlambat     = 1;       // jumlah buku yang terlambat dikembalikan
    $hari_keterlambatan = 5;       // hari keterlambatan
    $total_historis     = 3;       // total peminjaman sepanjang masa (untuk level member)

    // ============================================
    // HITUNG DENDA
    // ============================================
    $denda_per_hari   = 1000;      // Rp 1.000 per hari per buku
    $denda_maksimal   = 50000;     // Rp 50.000
    $total_denda_raw  = $buku_terlambat * $hari_keterlambatan * $denda_per_hari;

    // Terapkan batas maksimal denda
    if ($total_denda_raw > $denda_maksimal) {
        $total_denda = $denda_maksimal;
        $kena_cap    = true;
    } else {
        $total_denda = $total_denda_raw;
        $kena_cap    = false;
    }

    // ============================================
    // CEK APAKAH BISA PINJAM (IF-ELSEIF-ELSE)
    // ============================================
    $batas_pinjam = 3;

    if ($buku_terlambat > 0) {
        $bisa_pinjam   = false;
        $alasan        = "Anda memiliki $buku_terlambat buku yang terlambat dikembalikan. Harap kembalikan terlebih dahulu.";
        $alert_class   = "danger";
        $alert_icon    = "x-circle-fill";
    } elseif ($total_pinjaman >= $batas_pinjam) {
        $bisa_pinjam   = false;
        $alasan        = "Anda sudah mencapai batas maksimal peminjaman ($batas_pinjam buku). Kembalikan buku untuk dapat meminjam lagi.";
        $alert_class   = "warning";
        $alert_icon    = "exclamation-triangle-fill";
    } else {
        $bisa_pinjam   = true;
        $sisa_kuota    = $batas_pinjam - $total_pinjaman;
        $alasan        = "Anda dapat meminjam $sisa_kuota buku lagi.";
        $alert_class   = "success";
        $alert_icon    = "check-circle-fill";
    }

    // ============================================
    // LEVEL MEMBER (SWITCH)
    // ============================================
    switch (true) {
        case ($total_historis >= 0 && $total_historis <= 5):
            $level_member = "Bronze";
            $warna_level  = "warning";
            $icon_level   = "award";
            $deskripsi_level = "Anggota baru – terus aktif meminjam untuk naik level!";
            break;
        case ($total_historis >= 6 && $total_historis <= 15):
            $level_member = "Silver";
            $warna_level  = "secondary";
            $icon_level   = "trophy";
            $deskripsi_level = "Anggota reguler – nikmati keuntungan Silver Member.";
            break;
        case ($total_historis > 15):
            $level_member = "Gold";
            $warna_level  = "warning";
            $icon_level   = "star-fill";
            $deskripsi_level = "Anggota setia – terima kasih atas keaktifan Anda!";
            break;
        default:
            $level_member = "Tidak Diketahui";
            $warna_level  = "secondary";
            $icon_level   = "question-circle";
            $deskripsi_level = "Level tidak dapat ditentukan.";
    }

    // ============================================
    // PERINGATAN KETERLAMBATAN (IF)
    // ============================================
    if ($hari_keterlambatan >= 14) {
        $status_terlambat = "Sangat Terlambat";
        $warna_terlambat  = "danger";
    } elseif ($hari_keterlambatan >= 7) {
        $status_terlambat = "Terlambat";
        $warna_terlambat  = "warning";
    } elseif ($hari_keterlambatan > 0) {
        $status_terlambat = "Sedikit Terlambat";
        $warna_terlambat  = "info";
    } else {
        $status_terlambat = "Tepat Waktu";
        $warna_terlambat  = "success";
    }
    ?>

    <!-- ============================================
         BARIS 1: KARTU STATISTIK
         ============================================ -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card stat-card text-center p-3 border-start border-primary border-4">
                <div class="card-body p-2">
                    <i class="bi bi-book fs-2 text-primary"></i>
                    <h3 class="fw-bold mt-1 mb-0"><?php echo $total_pinjaman; ?></h3>
                    <small class="text-muted">Sedang Dipinjam</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card text-center p-3 border-start border-danger border-4">
                <div class="card-body p-2">
                    <i class="bi bi-clock-history fs-2 text-danger"></i>
                    <h3 class="fw-bold mt-1 mb-0"><?php echo $buku_terlambat; ?></h3>
                    <small class="text-muted">Buku Terlambat</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card text-center p-3 border-start border-warning border-4">
                <div class="card-body p-2">
                    <i class="bi bi-currency-dollar fs-2 text-warning"></i>
                    <h3 class="fw-bold mt-1 mb-0">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></h3>
                    <small class="text-muted">Total Denda</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card text-center p-3 border-start border-success border-4">
                <div class="card-body p-2">
                    <i class="bi bi-<?php echo $icon_level; ?> fs-2 text-<?php echo $warna_level; ?>"></i>
                    <h3 class="fw-bold mt-1 mb-0"><?php echo $level_member; ?></h3>
                    <small class="text-muted">Level Member</small>
                </div>
            </div>
        </div>

    </div>

    <!-- ============================================
         BARIS 2: INFO ANGGOTA + STATUS PINJAM
         ============================================ -->
    <div class="row g-4 mb-4">

        <!-- Info Anggota -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-person-circle me-2"></i>Informasi Anggota
                </div>
                <div class="card-body">
                    <div class="info-row d-flex justify-content-between align-items-center">
                        <span class="text-muted">Nama Lengkap</span>
                        <strong><?php echo $nama_anggota; ?></strong>
                    </div>
                    <div class="info-row d-flex justify-content-between align-items-center">
                        <span class="text-muted">ID Anggota</span>
                        <code><?php echo $id_anggota; ?></code>
                    </div>
                    <div class="info-row d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Pinjaman Aktif</span>
                        <span class="badge bg-primary rounded-pill"><?php echo $total_pinjaman; ?> / <?php echo $batas_pinjam; ?> buku</span>
                    </div>
                    <div class="info-row d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Historis Pinjaman</span>
                        <strong><?php echo $total_historis; ?> kali</strong>
                    </div>
                    <div class="info-row d-flex justify-content-between align-items-center">
                        <span class="text-muted">Level Member</span>
                        <span class="badge bg-<?php echo $warna_level; ?> badge-level text-dark">
                            <i class="bi bi-<?php echo $icon_level; ?> me-1"></i><?php echo $level_member; ?>
                        </span>
                    </div>
                    <p class="text-muted small mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i><?php echo $deskripsi_level; ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Status Peminjaman -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-info text-white">
                    <i class="bi bi-clipboard-check me-2"></i>Status Peminjaman
                </div>
                <div class="card-body">

                    <!-- Kuota pinjaman -->
                    <p class="mb-1 fw-semibold">Kuota Peminjaman</p>
                    <div class="progress mb-1">
                        <?php
                        $persen_kuota = ($total_pinjaman / $batas_pinjam) * 100;
                        $warna_kuota  = ($persen_kuota >= 100) ? "danger" : (($persen_kuota >= 66) ? "warning" : "success");
                        ?>
                        <div class="progress-bar bg-<?php echo $warna_kuota; ?>" style="width: <?php echo $persen_kuota; ?>%"></div>
                    </div>
                    <small class="text-muted"><?php echo $total_pinjaman; ?> dari <?php echo $batas_pinjam; ?> slot digunakan</small>

                    <hr>

                    <!-- Status bisa pinjam -->
                    <div class="alert alert-<?php echo $alert_class; ?> d-flex align-items-start gap-2 mb-3">
                        <i class="bi bi-<?php echo $alert_icon; ?> fs-5 mt-1 flex-shrink-0"></i>
                        <div>
                            <strong><?php echo $bisa_pinjam ? "Dapat Meminjam" : "Tidak Dapat Meminjam"; ?></strong><br>
                            <small><?php echo $alasan; ?></small>
                        </div>
                    </div>

                    <!-- Status keterlambatan -->
                    <?php if ($buku_terlambat > 0): ?>
                    <div class="alert alert-<?php echo $warna_terlambat; ?> d-flex align-items-start gap-2 mb-0">
                        <i class="bi bi-clock-history fs-5 mt-1 flex-shrink-0"></i>
                        <div>
                            <strong>Status: <?php echo $status_terlambat; ?></strong><br>
                            <small>
                                <?php echo $buku_terlambat; ?> buku terlambat <?php echo $hari_keterlambatan; ?> hari.
                                <?php if ($kena_cap): ?>
                                    Denda sudah mencapai batas maksimal.
                                <?php endif; ?>
                            </small>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-success d-flex align-items-center gap-2 mb-0">
                        <i class="bi bi-check-circle fs-5"></i>
                        <small>Tidak ada keterlambatan pengembalian.</small>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>

    <!-- ============================================
         BARIS 3: DETAIL DENDA
         ============================================ -->
    <?php if ($buku_terlambat > 0): ?>
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <i class="bi bi-receipt-cutoff me-2"></i>Rincian Denda Keterlambatan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Keterangan</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Buku terlambat</td>
                            <td class="text-center"><?php echo $buku_terlambat; ?> buku</td>
                            <td class="text-end">—</td>
                        </tr>
                        <tr>
                            <td>Hari keterlambatan</td>
                            <td class="text-center"><?php echo $hari_keterlambatan; ?> hari</td>
                            <td class="text-end">—</td>
                        </tr>
                        <tr>
                            <td>Tarif denda</td>
                            <td class="text-center">per hari per buku</td>
                            <td class="text-end">Rp <?php echo number_format($denda_per_hari, 0, ',', '.'); ?></td>
                        </tr>
                        <tr>
                            <td>Denda sebelum batas</td>
                            <td class="text-center"><?php echo $buku_terlambat; ?> × <?php echo $hari_keterlambatan; ?> × Rp <?php echo number_format($denda_per_hari, 0, ',', '.'); ?></td>
                            <td class="text-end">Rp <?php echo number_format($total_denda_raw, 0, ',', '.'); ?></td>
                        </tr>
                        <?php if ($kena_cap): ?>
                        <tr class="table-warning">
                            <td colspan="2"><i class="bi bi-info-circle me-1"></i>Denda dibatasi maksimal</td>
                            <td class="text-end text-danger fw-bold">Rp <?php echo number_format($denda_maksimal, 0, ',', '.'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr class="table-danger fw-bold">
                            <td colspan="2">TOTAL DENDA YANG HARUS DIBAYAR</td>
                            <td class="text-end">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0 small">&copy; <?php echo date('Y'); ?> Sistem Perpustakaan Digital</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>