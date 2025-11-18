<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservation - Pertamina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #06416C;
            color: white;
        }

        .logo {
            width: 170px;
        }

        @media (max-width: 576px) {
            .logo {
                display: none;
            }
        }

        .nav-link {
            color: #06416C;
        }

        .content-section {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 10px;
            color: #000;
        }

        table {
            width: 100%;
            font-size:small;
        }

        table thead th {
            color: #06416C !important;
            padding: 10px;
            text-align: left;
        }

        table td {
            padding: 10px;
            text-align: left;
        }

        .modal-header,
        .modal-body {
            color: #06416C;
        }

        .btn-custom {
            background-color: white;
            color: #06416C;
        }
        .approve {
            background-color: #06416C;
            color:white;
        }
        .reject {
            background-color: red;
            color:white;
        }
        .font-button{
            font-size:small;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 5px;
        }
        .custom-flash {
            position: fixed;
            left: 60%;
            top:5%;
            transform: translate(-50%, -50%);
            z-index: 1050;
            border-radius: 5px;
            padding: 5px 10px;
            background-color: #fff;
            color: #06416C;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            text-align: center;
            transition: opacity 1s ease-in-out;
        }
        .alert strong {
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container-fluid">
        <div class="row flex-nowrap">
            <!-- Sidebar area -->
            <div class="sidebar col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-light">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 min-vh-100">
                    <a href="/" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto">
                        <img src="<?= base_url('images/pertaminalogo.png') ?>" alt="Logo Pertamina" class="logo">
                    </a>
                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                        <li><a href="<?= site_url('dashboard-admin') ?>" class="nav-link px-1 align-middle"><i class="fs-4 bi-speedometer2"></i> <span class="ms-1 d-none d-sm-inline">Dashboard</span></a></li>
                        <li><a href="<?= site_url('employee_admin') ?>" class="nav-link px-1 align-middle"><i class="fs-4 bi-clipboard-data"></i> <span class="ms-1 d-none d-sm-inline">Employee Data</span></a></li>
                        <li><a href="<?= site_url('reservation_admin') ?>" class="nav-link px-1 align-middle"><i class="fs-4 bi-card-checklist"></i> <span class="ms-1 d-none d-sm-inline">Reservation</span></a></li>
                        <li><a href="<?= site_url('history_admin') ?>" class="nav-link px-1 align-middle"><i class="fs-4 bi-clock-history"></i> <span class="ms-1 d-none d-sm-inline">History</span></a></li>
                    </ul>
                    <hr>
                    <div class="pb-4">
                        <a href="<?= site_url('logout') ?>" class="nav-link align-middle"><i class="fs-4 bi-box-arrow-left"></i> <span class="ms-1 d-none d-sm-inline">Logout</span></a>
                    </div>
                </div>
            </div>
            <!-- Main content area -->
            <div class="col py-4 px-4">
            <h3 class="fw-bold mb-4">HISTORY</h3>

            <!-- Filter Dropdown -->
            <div class="d-flex justify-content-start mb-3">
            <form action="<?= site_url('history_admin') ?>" method="get" class="d-inline-block">
            <select name="kategori" class="form-select w-auto" onchange="this.form.submit()">
                <option value="semua" <?= $kategori === 'semua' ? 'selected' : '' ?>>Semua</option>
                <option value="kendaraan" <?= $kategori === 'kendaraan' ? 'selected' : '' ?>>Kendaraan</option>
                <option value="ruangan" <?= $kategori === 'ruangan' ? 'selected' : '' ?>>Ruangan</option>
            </select>
            </form>
            </div>

            <div class="card shadow mb-3">
                    <div class="content-section">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Tanggal Peminjaman</th>
                                    <th>Kendaraan / Ruangan</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $no = 1;
                            $reservations = array_merge($dataMobil, $dataRuang);
                            if (!empty($reservations)) :
                                foreach ($reservations as $reservation) :
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= esc($reservation['nama']); ?></td>
                                        <td><?= isset($reservation['kendaraan_disetujui']) ? esc($reservation['kendaraan_disetujui']) : (isset($reservation['ruangan_disetujui']) ? esc($reservation['ruangan_disetujui']) : 'Tidak Diketahui'); ?></td>
                                        <td><?= esc($reservation['tanggal_awal']); ?></td>
                                        <td><?= isset($reservation['kategori']) ? ($reservation['kategori'] === 'mobil' ? 'Kendaraan' : 'Ruangan') : 'Tidak Diketahui'; ?></td>
                                        <td><?= esc($reservation['status']); ?></td>
                                        </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No Reservation data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
            </div>
            </div>  
</div>      
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

