<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Pertamina</title>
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

        /* Hide logo on extra small screens */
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
            padding: 15px;
            color: #000;
        }

        .calendar-section {
            padding: 15px;
            font-size: small;
        }

        table {
            width: 100%;
            font-size: small;
        }

        table th,
        table td {
            padding: 10px;
            text-align: left;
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
                <h3 class="fw-bold mb-4">DASHBOARD</h3>

                <!-- Tombol Filter -->
                <div class="d-flex justify-content-start mb-3">
                    <select id="filterPeriode" class="form-select w-auto">
                        <option value="day" <?= $periode == 'day' ? 'selected' : '' ?>>Harian</option>
                        <option value="week" <?= $periode == 'week' ? 'selected' : '' ?>>Mingguan</option>
                        <option value="month" <?= $periode == 'month' ? 'selected' : '' ?>>Bulanan</option>
                    </select>
                </div>

                <!-- Grid system for content -->
                <div class="row">
                    <div class="col-lg-6 col-md-12 mb-3">

                        <!-- Peminjaman Kendaraan section -->
                        <div class="card shadow mb-3">
                            <div class="content-section">
                                <h6>Peminjaman Kendaraan</h6>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Kendaraan</th> <!-- ubah kendaraan sesuai dengan yang disetujui  -->
                                            <th>Tujuan</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($dataMobil)) : ?>
                                            <?php $no = 1;
                                            foreach ($dataMobil as $mobil) : ?>
                                                <tr>
                                                    <td><?= $no++; ?></td>
                                                    <td><?= esc($mobil['nama']); ?></td>
                                                    <td><?= esc($mobil['kendaraan_disetujui']); ?></td>
                                                    <td><?= esc($mobil['tujuan']); ?></td>
                                                    <td><?= esc(date('d/m/Y', strtotime($mobil['tanggal_awal']))); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else : ?>
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada data peminjaman kendaraan</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Peminjaman Ruang Rapat section -->
                        <div class="card shadow mb-3">
                            <div class="content-section">
                                <h6>Peminjaman Ruang Rapat</h6>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Ruangan</th>
                                            <th>Nama Kegiatan</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($dataRuang)) : ?>
                                            <?php $no = 1;
                                            foreach ($dataRuang as $ruang) : ?>
                                                <tr>
                                                    <td><?= $no++; ?></td>
                                                    <td><?= esc($ruang['nama']); ?></td>
                                                    <td><?= esc($ruang['ruangan_disetujui']); ?></td>
                                                    <td><?= esc($ruang['nama_kegiatan']); ?></td>
                                                    <td><?= esc(date('d/m/Y', strtotime($ruang['tanggal_awal']))); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else : ?>
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada data peminjaman ruang rapat</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Calendar section -->
                    <div class="col-lg-6 col-md-12 mb-3 calendar-section bg-light text-dark rounded" id='calendar'></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    headerToolbar: {
        left: 'dayGridMonth,timeGridWeek,timeGridDay',
        center: 'title'
    },
    displayEventEnd: true, // Menampilkan waktu akhir pada tampilan event
    events: [
        // Events dari data mobil
        <?php foreach ($dataMobil as $mobil) : ?>
        {
            title: 'Mobil: <?= esc($mobil['nama']) ?>',
            start: '<?= date('Y-m-d', strtotime($mobil['tanggal_awal'])) ?>',
            end: '<?= date('Y-m-d', strtotime($mobil['tanggal_akhir'] . ' +1 day')) ?>', // FullCalendar menganggap end exclusive
            color: '#007bff' // Warna biru untuk peminjaman mobil
        },
        <?php endforeach; ?>

        // Events dari data ruang
        <?php foreach ($dataRuang as $ruang) : ?>
        {
            title: 'Ruang: <?= esc($ruang['nama_kegiatan']) ?>',
            start: '<?= date('Y-m-d', strtotime($ruang['tanggal_awal'])) ?>',
            end: '<?= date('Y-m-d', strtotime($ruang['tanggal_akhir'] . ' +1 day')) ?>',
            color: '#28a745' // Warna hijau untuk peminjaman ruang rapat
        },
        <?php endforeach; ?>
    ]
});
            calendar.render();
        });

        document.getElementById('filterPeriode').addEventListener('change', function() {
            const periode = this.value;
            window.location.href = `<?= site_url('admin-dashboard') ?>/${periode}`;
        });
    </script>
</body>

</html>
