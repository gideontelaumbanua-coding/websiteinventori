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

    <title>Barang Keluar - Gideon Inventory</title>

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>

        body{
            background:#f4f6f9;
            font-family:'Segoe UI',Arial,sans-serif;
        }

        .sb-topnav{
            background-color:#1a252f!important;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }

        .sb-topnav .navbar-brand{
            font-weight:700;
            font-size:1.15rem;
        }

        .sb-sidenav-dark{
            background-color:#151922!important;
        }

        .sb-sidenav-dark .sb-sidenav-menu-heading{
            color:rgba(255,255,255,0.4);
            font-size:0.75rem;
            text-transform:uppercase;
            letter-spacing:0.5px;
            padding-top:15px;
            padding-bottom:5px;
        }

        .sb-sidenav .nav-link{
            color:rgba(255,255,255,0.7);
            font-size:0.85rem;
            padding:0.75rem 1rem;
            margin:2px 10px;
            border-radius:6px;
            transition:all 0.2s;
        }

        .sb-sidenav .nav-link.active{
            background-color:rgba(255,255,255,0.1);
            color:#fff!important;
            font-weight:500;
        }

        .sb-sidenav .nav-link:hover{
            background-color:rgba(255,255,255,0.05);
            color:#fff;
        }

        .stat-card{
            border:none;
            border-radius:8px;
            color:white;
            padding:15px 20px;
            position:relative;
            box-shadow:0 2px 6px rgba(0,0,0,0.05);
        }

        .stat-card .card-title{
            font-size:11px;
            text-transform:uppercase;
            font-weight:600;
            opacity:0.8;
            margin-bottom:5px;
        }

        .stat-card .card-value{
            font-size:26px;
            font-weight:700;
        }

        .stat-card i{
            position:absolute;
            right:20px;
            top:50%;
            transform:translateY(-50%);
            font-size:24px;
            opacity:0.3;
        }

        .bg-orange-custom{
            background-color:#fd7e14;
        }

        .bg-red-custom{
            background-color:#dc3545;
        }

        .card-table-container{
            background:#fff;
            border-radius:8px;
            border:1px solid #e3e6f0;
            box-shadow:0 2px 6px rgba(0,0,0,0.02);
        }

        .card-table-header{
            background:#fff;
            padding:15px 20px;
            border-bottom:1px solid #f2f4f8;
            font-weight:600;
            font-size:0.95rem;
            color:#333;
        }

        .btn-blue-primary{
            background-color:#0d6efd;
            color:white;
            border-radius:6px;
            font-size:0.85rem;
            font-weight:500;
            padding:6px 14px;
            border:none;
        }

        .btn-blue-primary:hover{
            background-color:#0b5ed7;
            color:white;
        }

        .form-control,
        .form-select{
            border-radius:6px;
            font-size:0.9rem;
        }

    </style>

</head>

<body class="sb-nav-fixed">

<nav class="sb-topnav navbar navbar-expand navbar-dark">

    <a class="navbar-brand ps-3" href="index.php">
        <i class="fas fa-boxes me-2 text-info"></i>
        Gideon Inventory
    </a>

</nav>

<div id="layoutSidenav">

    <div id="layoutSidenav_nav">

        <nav class="sb-sidenav accordion sb-sidenav-dark">

            <div class="sb-sidenav-menu">

                <div class="nav">

                    <div class="sb-sidenav-menu-heading">
                        Menu Utama
                    </div>

                    <a class="nav-link" href="index.php">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-th-large"></i>
                        </div>
                        Dashboard
                    </a>

                    <a class="nav-link" href="masuk.php">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        Barang Masuk
                    </a>

                    <a class="nav-link active" href="keluar.php">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        Barang Keluar
                    </a>

                    <a class="nav-link" href="logout.php">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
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
                        <h2 class="fw-bold mb-0" style="color:#111;font-size:1.75rem;">
                            Barang Keluar
                        </h2>

                        <small class="text-muted">
                            Ringkasan operasional manajemen data barang keluar gudang
                        </small>
                    </div>

                    <div class="bg-white px-3 py-2 border rounded shadow-sm d-flex align-items-center">

                        <i class="far fa-calendar-alt text-primary me-2"></i>

                        <span class="text-muted me-1">
                            HARI INI:
                        </span>

                        <span class="fw-bold text-dark">
                            <?= date('d M Y'); ?>
                        </span>

                    </div>

                </div>

                <?php

                $totalkeluar = mysqli_query($conn,"
                    SELECT SUM(qty) as totalkeluar
                    FROM keluar
                ");

                $datakeluar = mysqli_fetch_array($totalkeluar);

                $hariini = date('Y-m-d');

                $baranghariini = mysqli_query($conn,"
                    SELECT SUM(qty) as totalhariini
                    FROM keluar
                    WHERE DATE(tanggal)='$hariini'
                ");

                $datahariini = mysqli_fetch_array($baranghariini);

                ?>

                <div class="row mb-4">

                    <div class="col-xl-6 col-md-6 mb-3">

                        <div class="stat-card bg-orange-custom">

                            <div class="card-title">
                                Total Qty Keluar
                            </div>

                            <div class="card-value">
                                <?= number_format($datakeluar['totalkeluar'] ?? 0,0,',','.'); ?>
                            </div>

                            <i class="fas fa-shipping-fast"></i>

                        </div>

                    </div>

                    <div class="col-xl-6 col-md-6 mb-3">

                        <div class="stat-card bg-red-custom">

                            <div class="card-title">
                                Keluar Hari Ini
                            </div>

                            <div class="card-value">
                                <?= number_format($datahariini['totalhariini'] ?? 0,0,',','.'); ?>
                            </div>

                            <i class="fas fa-clock"></i>

                        </div>

                    </div>

                </div>

                <div class="mb-3">

                    <button type="button"
                        class="btn btn-blue-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalKeluar">

                        <i class="fas fa-plus me-1"></i>
                        Tambah Barang Keluar

                    </button>

                </div>

                <div class="card-table-container mb-4">

                    <div class="card-table-header">

                        <i class="fas fa-list me-2 text-secondary"></i>
                        Data Log Transaksi Keluar

                    </div>

                    <div class="p-3">

                        <table id="datatablesSimple"
                            class="table table-hover align-middle">

                            <thead>

                                <tr class="table-light">

                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nama Barang</th>
                                    <th>Qty</th>
                                    <th>Harga Beli</th>
                                    <th>Harga Jual</th>
                                    <th>Penerima</th>
                                    <th>Aksi</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                $ambilsemuadatakeluar = mysqli_query($conn,"
                                    SELECT k.*, s.namabarang,
                                    s.hargabeli,
                                    s.hargajual
                                    FROM keluar k
                                    JOIN stok s ON s.idbarang = k.idbarang
                                    ORDER BY k.tanggal DESC
                                ");

                                $i = 1;

                                while($data = mysqli_fetch_array($ambilsemuadatakeluar)){

                                    $idk = $data['idkeluar'];
                                    $idb = $data['idbarang'];
                                    $tanggal = $data['tanggal'];
                                    $namabarang = $data['namabarang'];
                                    $qty = $data['qty'];
                                    $penerima = $data['penerima'];
                                    $hargabeli = $data['hargabeli'];
                                    $hargajual = $data['hargajual'];

                                ?>

                                <tr>

                                    <td><?= $i++; ?></td>

                                    <td>
                                        <?= date('d/m/Y H:i', strtotime($tanggal)); ?>
                                    </td>

                                    <td class="fw-bold">
                                        <?= $namabarang; ?>
                                    </td>

                                    <td>

                                        <span class="badge bg-danger">
                                            -<?= $qty; ?>
                                        </span>

                                    </td>

                                    <td>
                                        Rp <?= number_format($hargabeli,0,',','.'); ?>
                                    </td>

                                    <td class="text-primary fw-bold">
                                        Rp <?= number_format($hargajual,0,',','.'); ?>
                                    </td>

                                    <td>
                                        <?= $penerima; ?>
                                    </td>

                                    <td class="text-center">

                                        <button type="button"
                                            class="btn btn-warning btn-sm text-white me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#edit<?= $idk; ?>">

                                            <i class="fas fa-edit"></i>

                                        </button>

                                        <button type="button"
                                            class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#delete<?= $idk; ?>">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </td>

                                </tr>

                                <!-- MODAL EDIT -->

                                <div class="modal fade"
                                    id="edit<?= $idk; ?>"
                                    tabindex="-1">

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content">

                                            <form method="post">

                                                <div class="modal-header">

                                                    <h5 class="modal-title">
                                                        Edit Barang Keluar
                                                    </h5>

                                                    <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>

                                                </div>

                                                <div class="modal-body">

                                                    <div class="mb-3">

                                                        <label>Nama Barang</label>

                                                        <input type="text"
                                                            class="form-control"
                                                            value="<?= $namabarang; ?>"
                                                            disabled>

                                                    </div>

                                                    <div class="mb-3">

                                                        <label>Qty</label>

                                                        <input type="number"
                                                            name="qty"
                                                            value="<?= $qty; ?>"
                                                            class="form-control"
                                                            required>

                                                    </div>

                                                    <div class="mb-3">

                                                        <label>Penerima</label>

                                                        <input type="text"
                                                            name="penerima"
                                                            value="<?= $penerima; ?>"
                                                            class="form-control"
                                                            required>

                                                    </div>

                                                    <input type="hidden"
                                                        name="idkeluar"
                                                        value="<?= $idk; ?>">

                                                    <input type="hidden"
                                                        name="idbarang"
                                                        value="<?= $idb; ?>">

                                                </div>

                                                <div class="modal-footer">

                                                    <button type="button"
                                                        class="btn btn-secondary btn-sm"
                                                        data-bs-dismiss="modal">

                                                        Batal

                                                    </button>

                                                    <button type="submit"
                                                        class="btn btn-warning btn-sm text-white"
                                                        name="updatebarangkeluar">

                                                        Simpan

                                                    </button>

                                                </div>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                                <!-- MODAL DELETE -->

                                <div class="modal fade"
                                    id="delete<?= $idk; ?>"
                                    tabindex="-1">

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content">

                                            <form method="post">

                                                <div class="modal-header bg-danger text-white">

                                                    <h5 class="modal-title">
                                                        Hapus Data
                                                    </h5>

                                                    <button type="button"
                                                        class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>

                                                </div>

                                                <div class="modal-body">

                                                    Yakin ingin menghapus data
                                                    <strong><?= $namabarang; ?></strong> ?

                                                    <br><br>

                                                    <small class="text-danger">
                                                        Stok akan otomatis dikembalikan.
                                                    </small>

                                                    <input type="hidden"
                                                        name="idkeluar"
                                                        value="<?= $idk; ?>">

                                                    <input type="hidden"
                                                        name="idbarang"
                                                        value="<?= $idb; ?>">

                                                    <input type="hidden"
                                                        name="qty"
                                                        value="<?= $qty; ?>">

                                                </div>

                                                <div class="modal-footer">

                                                    <button type="button"
                                                        class="btn btn-secondary btn-sm"
                                                        data-bs-dismiss="modal">

                                                        Batal

                                                    </button>

                                                    <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        name="hapusbarangkeluar">

                                                        Hapus

                                                    </button>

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

<!-- MODAL TAMBAH -->

<div class="modal fade"
    id="modalKeluar"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form method="post">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Input Barang Keluar
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label>Pilih Barang</label>

                        <select name="barangnya"
                            class="form-select"
                            required>

                            <option value="">
                                -- Pilih Barang --
                            </option>

                            <?php

                            $ambilstok = mysqli_query($conn,"
                                SELECT *
                                FROM stok
                                WHERE stok > 0
                                ORDER BY namabarang ASC
                            ");

                            while($fetch = mysqli_fetch_array($ambilstok)){

                            ?>

                            <option value="<?= $fetch['idbarang']; ?>">

                                <?= $fetch['namabarang']; ?>
                                -
                                Stok:
                                <?= $fetch['stok']; ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>Qty</label>

                        <input type="number"
                            name="qty"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label>Penerima</label>

                        <input type="text"
                            name="penerima"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit"
                        class="btn btn-primary btn-sm"
                        name="barangkeluar">

                        Simpan

                    </button>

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