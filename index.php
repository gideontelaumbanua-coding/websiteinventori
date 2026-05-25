<?php
require 'function.php';
require 'cek.php';

// ================= DASHBOARD =================

// TOTAL BARANG
$totalbarang = mysqli_query($conn,"SELECT COUNT(idbarang) as total FROM stok");
$databarang = mysqli_fetch_array($totalbarang);
$totalbarangcount = $databarang['total'];

// TOTAL STOK
$cekstok = mysqli_query($conn,"SELECT SUM(stok) as totalstok FROM stok");
$datastok = mysqli_fetch_array($cekstok);
$totalstok = $datastok['totalstok'];

// TOTAL BARANG MASUK
$masuk = mysqli_query($conn,"SELECT SUM(qty) as masuk FROM masuk");
$datamasuk = mysqli_fetch_array($masuk);
$totalmasuk = $datamasuk['masuk'];

// TOTAL BARANG KELUAR
$keluar = mysqli_query($conn,"SELECT SUM(qty) as keluar FROM keluar");
$datakeluar = mysqli_fetch_array($keluar);
$totalkeluar = $datakeluar['keluar'];

// TOTAL ASSET
$asset = mysqli_query($conn,"SELECT SUM(stok*hargabeli) as totalasset FROM stok");
$dataasset = mysqli_fetch_array($asset);
$totalassetdashboard = $dataasset['totalasset'];

// TOTAL KEUNTUNGAN
$untung = mysqli_query($conn,"SELECT SUM((hargajual-hargabeli)*stok) as totaluntung FROM stok");
$datauntung = mysqli_fetch_array($untung);
$totaluntungdashboard = $datauntung['totaluntung'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Inventory Gideon</title>

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>

        body{
            background:#f1f5f9;
            font-family:'Segoe UI',sans-serif;
            color:#334155;
        }

        /* NAVBAR */

        .sb-topnav{
            background:linear-gradient(135deg,#0f172a,#1e293b)!important;
            box-shadow:0 4px 15px rgba(0,0,0,.08);
        }

        .navbar-brand{
            font-weight:700;
            letter-spacing:.5px;
        }

        /* SIDEBAR */

        .sb-sidenav-dark{
            background:#0f172a!important;
        }

        .sb-sidenav .nav-link{
            border-radius:12px;
            margin:5px 10px;
            color:#94a3b8!important;
            transition:.2s ease;
        }

        .sb-sidenav .nav-link:hover,
        .sb-sidenav .nav-link.active{
            background:rgba(255,255,255,.06)!important;
            color:#fff!important;
            padding-left:20px;
        }

        /* TITLE */

        .dashboard-title{
            font-weight:700;
            color:#0f172a;
        }

        /* DASHBOARD CARDS */

        .dashboard-card{
            border:none;
            border-radius:20px;
            padding:22px;
            color:white;
            position:relative;
            overflow:hidden;
            box-shadow:0 10px 20px rgba(0,0,0,.05);
            transition:.25s ease;
        }

        .dashboard-card:hover{
            transform:translateY(-4px);
        }

        .dashboard-card i{
            position:absolute;
            right:-10px;
            bottom:-10px;
            font-size:75px;
            opacity:.15;
        }

        .dashboard-card h5{
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:1px;
            margin-bottom:10px;
        }

        .dashboard-card h2{
            font-size:28px;
            font-weight:700;
            margin:0;
        }

        .bg1{background:linear-gradient(135deg,#3b82f6,#1d4ed8);}
        .bg2{background:linear-gradient(135deg,#10b981,#047857);}
        .bg3{background:linear-gradient(135deg,#06b6d4,#0891b2);}
        .bg4{background:linear-gradient(135deg,#f59e0b,#b45309);}
        .bg5{background:linear-gradient(135deg,#ef4444,#b91c1c);}
        .bg6{background:linear-gradient(135deg,#8b5cf6,#6d28d9);}

        /* CARD */

        .modern-card{
            border:none;
            border-radius:18px;
            overflow:hidden;
            background:#fff;
            transition:.25s ease;
            box-shadow:0 4px 10px rgba(0,0,0,.04);
        }

        .modern-card:hover{
            transform:translateY(-3px);
            box-shadow:0 15px 30px rgba(0,0,0,.06);
        }

        .modern-header{
            background:#fff!important;
            border-bottom:1px solid #e2e8f0!important;
            padding:18px 22px!important;
            font-weight:700;
            color:#0f172a;
        }

        /* TABLE */

        .table th{
            font-size:12px;
            text-transform:uppercase;
            color:#64748b;
            letter-spacing:.5px;
        }

        .table td,
        .table th{
            vertical-align:middle;
            padding-top:14px;
            padding-bottom:14px;
            border-color:#f1f5f9;
        }

        .table-hover tbody tr:hover{
            background:#f8fafc;
        }

        /* BADGE */

        .badge-danger-custom{
            background:#fef2f2;
            color:#ef4444;
            padding:6px 12px;
            border-radius:999px;
            font-weight:600;
            font-size:12px;
        }

        .badge-success-custom{
            background:#f0fdf4;
            color:#22c55e;
            padding:6px 12px;
            border-radius:999px;
            font-weight:600;
            font-size:12px;
        }

        /* BUTTON */

        .btn-blue-primary{
            background:linear-gradient(135deg,#2563eb,#1d4ed8);
            color:white;
            border:none;
            border-radius:12px;
            padding:10px 18px;
            font-weight:600;
            box-shadow:0 10px 20px rgba(37,99,235,.15);
            transition:.2s ease;
        }

        .btn-blue-primary:hover{
            color:white;
            transform:translateY(-2px);
        }

        /* SCROLL */

        .scrollable-card-body{
            max-height:320px;
            overflow-y:auto;
        }

        .scrollable-card-body::-webkit-scrollbar{
            width:6px;
        }

        .scrollable-card-body::-webkit-scrollbar-thumb{
            background:#cbd5e1;
            border-radius:10px;
        }

        /* DATATABLE */

        .dataTable-input,
        .dataTable-selector{
            border-radius:10px!important;
            border:1px solid #cbd5e1!important;
        }

    </style>

</head>

<body class="sb-nav-fixed">

<!-- NAVBAR -->

<nav class="sb-topnav navbar navbar-expand navbar-dark">

    <a class="navbar-brand ps-3" href="index.php">
        <i class="fas fa-warehouse me-2 text-info"></i>
        Gideon Inventory
    </a>

</nav>

<div id="layoutSidenav">

    <!-- SIDEBAR -->

    <div id="layoutSidenav_nav">

        <nav class="sb-sidenav accordion sb-sidenav-dark">

            <div class="sb-sidenav-menu">

                <div class="nav">

                    <div class="sb-sidenav-menu-heading text-secondary">
                        MENU UTAMA
                    </div>

                    <a class="nav-link active" href="index.php">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        Dashboard
                    </a>

                    <a class="nav-link" href="masuk.php">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-arrow-down-left"></i>
                        </div>
                        Barang Masuk
                    </a>

                    <a class="nav-link" href="keluar.php">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-arrow-up-right"></i>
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

    <!-- CONTENT -->

    <div id="layoutSidenav_content">

        <main>

            <div class="container-fluid px-4">

                <!-- TITLE -->

                <div class="d-flex justify-content-between align-items-center mt-4 mb-4">

                    <div>

                        <h2 class="dashboard-title m-0">
                            Dashboard
                        </h2>

                        <small class="text-muted">
                            Sistem Informasi Inventory Gideon
                        </small>

                    </div>

                    <div class="bg-white px-4 py-2 rounded-4 shadow-sm border">

                        <small class="text-muted d-block">
                            HARI INI
                        </small>

                        <strong>
                            <i class="far fa-calendar-alt me-2 text-primary"></i>
                            <?= date('d M Y'); ?>
                        </strong>

                    </div>

                </div>

                <!-- BUTTON -->

                <div class="mb-4">

                    <button type="button"
                        class="btn btn-blue-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#myModal">

                        <i class="fas fa-plus me-1"></i>
                        Tambah Barang Baru

                    </button>

                    <button type="button"
                        class="btn btn-outline-danger ms-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalReset">

                        <i class="fas fa-trash-alt me-1"></i>
                        Reset Sistem

                    </button>

                </div>

                <!-- DASHBOARD CARD -->

                <div class="row g-3 mb-4">

                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="dashboard-card bg1">
                            <i class="fas fa-box"></i>
                            <h5>Total Item</h5>
                            <h2><?= $totalbarangcount; ?></h2>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="dashboard-card bg2">
                            <i class="fas fa-cubes"></i>
                            <h5>Total Stok</h5>
                            <h2><?= number_format($totalstok ?? 0,0,',','.'); ?></h2>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="dashboard-card bg3">
                            <i class="fas fa-download"></i>
                            <h5>Barang Masuk</h5>
                            <h2><?= number_format($totalmasuk ?? 0,0,',','.'); ?></h2>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="dashboard-card bg4">
                            <i class="fas fa-upload"></i>
                            <h5>Barang Keluar</h5>
                            <h2><?= number_format($totalkeluar ?? 0,0,',','.'); ?></h2>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="dashboard-card bg5">
                            <i class="fas fa-wallet"></i>
                            <h5>Total Asset</h5>
                            <h2>Rp <?= number_format($totalassetdashboard ?? 0,0,',','.'); ?></h2>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <div class="dashboard-card bg6">
                            <i class="fas fa-sack-dollar"></i>
                            <h5>Estimasi Untung</h5>
                            <h2>Rp <?= number_format($totaluntungdashboard ?? 0,0,',','.'); ?></h2>
                        </div>
                    </div>

                </div>

                <!-- TABEL -->

                <div class="modern-card mb-4">

                    <div class="modern-header">
                        <i class="fas fa-boxes-stacked me-2 text-secondary"></i>
                        Data Master Inventaris Barang
                    </div>

                    <div class="card-body">

                        <table id="datatablesSimple"
                            class="table table-striped table-bordered">

                            <thead>

                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Deskripsi</th>
                                    <th>Stok</th>
                                    <th>Harga Beli</th>
                                    <th>Harga Jual</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                $ambilsemuadatastok = mysqli_query($conn,"SELECT * FROM stok");

                                $i = 1;

                                while($data = mysqli_fetch_array($ambilsemuadatastok)){

                                    $namabarang = $data['namabarang'];
                                    $deskripsi = $data['deskripsi'];
                                    $stok = $data['stok'];
                                    $hargabeli = $data['hargabeli'];
                                    $hargajual = $data['hargajual'];

                                ?>

                                <tr>

                                    <td><?= $i++; ?></td>

                                    <td class="fw-semibold">
                                        <?= $namabarang; ?>
                                    </td>

                                    <td class="text-muted">
                                        <?= $deskripsi; ?>
                                    </td>

                                    <td>

                                        <?php if($stok <= 5): ?>

                                            <span class="badge-danger-custom">
                                                <?= $stok; ?>
                                            </span>

                                        <?php else: ?>

                                            <span class="badge-success-custom">
                                                <?= $stok; ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>
                                        Rp <?= number_format($hargabeli,0,',','.'); ?>
                                    </td>

                                    <td class="text-primary fw-semibold">
                                        Rp <?= number_format($hargajual,0,',','.'); ?>
                                    </td>

                                </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

<!-- MODAL TAMBAH BARANG -->

<div class="modal fade" id="myModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg"
            style="border-radius:20px; overflow:hidden;">

            <form method="post">

                <div class="modal-header text-white"
                    style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">

                    <h5 class="modal-title fw-bold">

                        <i class="fas fa-box-open me-2"></i>
                        Tambah Barang Baru

                    </h5>

                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body p-4">

                    <div class="mb-3">

                        <label class="form-label fw-semibold small">
                            Nama Barang
                        </label>

                        <input type="text"
                            name="namabarang"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold small">
                            Deskripsi Barang
                        </label>

                        <input type="text"
                            name="deskripsi"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold small">
                            Jumlah Stok
                        </label>

                        <input type="number"
                            name="stok"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold small">
                            Harga Beli
                        </label>

                        <input type="number"
                            name="hargabeli"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold small">
                            Harga Jual
                        </label>

                        <input type="number"
                            name="hargajual"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="modal-footer border-0">

                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit"
                        class="btn btn-primary"
                        name="addnewbarang">

                        Simpan Barang

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- MODAL RESET -->

<div class="modal fade" id="modalReset" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg"
            style="border-radius:20px; overflow:hidden;">

            <form method="post">

                <div class="modal-header bg-danger text-white">

                    <h5 class="modal-title fw-bold">

                        <i class="fas fa-triangle-exclamation me-2"></i>
                        Reset Sistem

                    </h5>

                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <p class="fw-semibold text-danger">
                        Semua data akan dihapus permanen.
                    </p>

                    <ul>
                        <li>Data stok barang</li>
                        <li>Riwayat barang masuk</li>
                        <li>Riwayat barang keluar</li>
                    </ul>

                    <small class="text-muted">
                        Tindakan ini tidak dapat dibatalkan.
                    </small>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit"
                        class="btn btn-danger"
                        name="resetsistem">

                        Ya, Reset Sistem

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