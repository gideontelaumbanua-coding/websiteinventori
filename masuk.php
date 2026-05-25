<?php
require 'function.php';
require 'cek.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barang Masuk - Gideon Inventory</title>

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        /* Topbar sesuai screenshot */
        .sb-topnav {
            background-color: #1a252f !important;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .sb-topnav .navbar-brand {
            font-weight: 700;
            font-size: 1.15rem;
        }

        /* Sidebar Sesuai Gambar */
        .sb-sidenav-dark {
            background-color: #151922 !important;
        }
        .sb-sidenav-dark .sb-sidenav-menu-heading {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding-top: 15px;
            padding-bottom: 5px;
        }
        .sb-sidenav .nav-link {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            padding: 0.75rem 1rem;
            margin: 2px 10px;
            border-radius: 6px;
            transition: all 0.2s;
        }
        .sb-sidenav .nav-link .sb-nav-link-icon {
            color: rgba(255, 255, 255, 0.5);
            margin-right: 10px;
        }
        .sb-sidenav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff !important;
            font-weight: 500;
        }
        .sb-sidenav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #fff;
        }

        /* Card Statistik Minimalis (Sesuai Karakteristik Dashboard-mu) */
        .stat-card {
            border: none;
            border-radius: 8px;
            color: white;
            padding: 15px 20px;
            position: relative;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .stat-card .card-title {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 600;
            opacity: 0.8;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        .stat-card .card-value {
            font-size: 26px;
            font-weight: 700;
        }
        .stat-card i {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 24px;
            opacity: 0.3;
        }
        .bg-blue-custom { background-color: #3b71ca; }
        .bg-cyan-custom { background-color: #17a2b8; }

        /* Desain Card Tabel & Elemen Utama */
        .card-table-container {
            background: #fff;
            border-radius: 8px;
            border: 1px solid #e3e6f0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }
        .card-table-header {
            background: #fff;
            padding: 15px 20px;
            border-bottom: 1px solid #f2f4f8;
            font-weight: 600;
            font-size: 0.95rem;
            color: #333;
        }
        
        /* Tombol & Form */
        .btn-blue-primary {
            background-color: #0d6efd;
            color: white;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 6px 14px;
        }
        .btn-blue-primary:hover {
            background-color: #0b5ed7;
            color: white;
        }
        .form-control, .form-select {
            border-radius: 6px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="sb-nav-fixed">

    <nav class="sb-topnav navbar navbar-expand navbar-dark">
        <a class="navbar-brand ps-3" href="index.php">
            <i class="fas fa-boxes me-2 text-info"></i> Gideon Inventory
        </a>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Menu Utama</div>
                        
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-th-large"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link active" href="masuk.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                            Barang Masuk
                        </a>
                        <a class="nav-link" href="keluar.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-shipping-fast"></i></div>
                            Barang Keluar
                        </a>
                        <a class="nav-link" href="logout.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                            Logout
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                        <div>
                            <h2 class="fw-bold mb-0" style="color: #111; font-size: 1.75rem;">Barang Masuk</h2>
                            <small class="text-muted" style="font-size: 0.8rem;">Ringkasan operasional manajemen data barang masuk</small>
                        </div>
                        <div class="bg-white px-3 py-2 border rounded shadow-sm d-flex align-items-center" style="font-size: 0.85rem;">
                            <i class="far fa-calendar-alt text-primary me-2"></i>
                            <span class="text-muted me-1">HARI INI:</span>
                            <span class="fw-bold text-dark"><?= date('d M Y'); ?></span>
                        </div>
                    </div>

                    <?php
                    // Ambil Angka Statistik Komponen Masuk
                    $totalmasuk = mysqli_query($conn,"SELECT SUM(qty) as totalmasuk FROM masuk");
                    $datamasuk = mysqli_fetch_array($totalmasuk);

                    $hariini = date('Y-m-d');
                    $baranghariini = mysqli_query($conn,"SELECT SUM(qty) as totalhariini FROM masuk WHERE DATE(tanggal)='$hariini'");
                    $datahariini = mysqli_fetch_array($baranghariini);
                    ?>

                    <div class="row mb-4">
                        <div class="col-xl-6 col-md-6 mb-3">
                            <div class="stat-card bg-blue-custom">
                                <div class="card-title"><i class="fas fa-download me-1"></i> Total Qty Masuk</div>
                                <div class="card-value"><?= number_format($datamasuk['totalmasuk'] ?? 0,0,',','.'); ?></div>
                                <i class="fas fa-box"></i>
                            </div>
                        </div>
                        <div class="col-xl-6 col-md-6 mb-3">
                            <div class="stat-card bg-cyan-custom">
                                <div class="card-title"><i class="fas fa-calendar-day me-1"></i> Masuk Hari Ini</div>
                                <div class="card-value"><?= number_format($datahariini['totalhariini'] ?? 0,0,',','.'); ?></div>
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="button" class="btn btn-blue-primary" data-bs-toggle="modal" data-bs-target="#modalMasuk">
                            <i class="fas fa-plus me-1"></i> Tambah Barang Masuk
                        </button>
                    </div>

                    <div class="card-table-container mb-4">
                        <div class="card-table-header">
                            <i class="fas fa-list me-2 text-secondary"></i> Data Log Transaksi Masuk
                        </div>
                        <div class="p-3">
                            <table id="datatablesSimple" class="table table-hover align-middle" style="font-size: 0.9rem;">
                                <thead>
                                    <tr class="table-light">
                                        <th width="5%">No</th>
                                        <th>Tanggal</th>
                                        <th>Nama Barang</th>
                                        <th>Qty</th>
                                        <th>Keterangan</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $ambilsemuadatamasuk = mysqli_query($conn,"
                                        SELECT m.*, s.namabarang
                                        FROM masuk m
                                        JOIN stok s ON s.idbarang = m.idbarang
                                        ORDER BY m.tanggal DESC
                                    ");
                                    $i = 1;
                                    while($data = mysqli_fetch_array($ambilsemuadatamasuk)){
                                        $idm = $data['idmasuk'];
                                        $idb = $data['idbarang'];
                                        $tanggal = $data['tanggal'];
                                        $namabarang = $data['namabarang'];
                                        $qty = $data['qty'];
                                        $keterangan = $data['keterangan'];
                                    ?>
                                    <tr>
                                        <td><?= $i++; ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($tanggal)); ?></td>
                                        <td class="fw-bold text-dark"><?= $namabarang; ?></td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success px-2 py-1">+<?= $qty; ?></span></td>
                                        <td><?= $keterangan; ?></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning text-white py-1 px-2" style="font-size:0.75rem;" data-bs-toggle="modal" data-bs-target="#edit<?= $idm; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger py-1 px-2" style="font-size:0.75rem;" data-bs-toggle="modal" data-bs-target="#delete<?= $idm; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="edit<?= $idm; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border-radius: 8px;">
                                                <form method="post">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold" style="font-size: 1.05rem;"><i class="fas fa-edit text-warning me-2"></i>Edit Data Masuk</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label text-muted small">Nama Barang</label>
                                                            <input type="text" class="form-control bg-light" value="<?= $namabarang; ?>" disabled />
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small">Jumlah Qty Baru</label>
                                                            <input type="number" name="qty" value="<?= $qty; ?>" class="form-control" required min="1" />
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small">Keterangan / Supplier</label>
                                                            <input type="text" name="keterangan" value="<?= $keterangan; ?>" class="form-control" required />
                                                        </div>
                                                        <input type="hidden" name="idmasuk" value="<?= $idm; ?>" />
                                                        <input type="hidden" name="idbarang" value="<?= $idb; ?>" />
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-sm btn-warning text-white" name="updatebarangmasuk">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="delete<?= $idm; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border-radius: 8px;">
                                                <form method="post">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title fw-bold" style="font-size: 1.05rem;"><i class="fas fa-trash me-2"></i>Konfirmasi Hapus</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Yakin ingin menghapus catatan barang masuk untuk <strong><?= $namabarang; ?></strong> sejumlah <strong><?= $qty; ?></strong>?
                                                        <p class="text-danger small mb-0 mt-2">*Stok gudang utama otomatis akan dikurangi kembali.</p>
                                                        
                                                        <input type="hidden" name="idmasuk" value="<?= $idm; ?>" />
                                                        <input type="hidden" name="idbarang" value="<?= $idb; ?>" />
                                                        <input type="hidden" name="qty" value="<?= $qty; ?>" />
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-sm btn-danger" name="hapusbarangmasuk">Hapus</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="modalMasuk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 8px;">
                <form method="post">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" style="font-size: 1.05rem;"><i class="fas fa-plus-circle text-primary me-2"></i>Input Barang Masuk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small">Pilih Barang</label>
                            <select name="barangnya" class="form-select" required>
                                <option value="" selected disabled>-- Pilih dari Daftar Stok --</option>
                                <?php
                                $ambilstok = mysqli_query($conn, "SELECT * FROM stok ORDER BY namabarang ASC");
                                while($fetch = mysqli_fetch_array($ambilstok)){
                                    echo '<option value="'.$fetch['idbarang'].'">'.$fetch['namabarang'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Jumlah (Qty)</label>
                            <input type="number" name="qty" class="form-control" placeholder="0" required min="1" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Keterangan / Supplier</label>
                            <input type="text" name="penerima" class="form-control"
                            placeholder="Detail keterangan asal barang" required />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary" name="barangmasuk">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>
</html>