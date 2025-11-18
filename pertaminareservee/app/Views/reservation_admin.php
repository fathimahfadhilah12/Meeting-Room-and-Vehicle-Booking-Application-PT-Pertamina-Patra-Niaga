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
            
        <!-- Flashdata Success/Error -->
        <?php if (session()->getFlashdata('success')): ?>
            <div id="flashdata" class="alert alert-success alert-dismissible fade show custom-flash">
                <?= session()->getFlashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div id="flashdata" class="alert alert-danger alert-dismissible fade show custom-flash">
                <?= session()->getFlashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

            <!-- Main content area -->
            <div class="col py-4 px-4">
            <h3 class="fw-bold mb-4">RESERVATION</h3>

            <!-- Filter Dropdown -->
            <div class="d-flex justify-content-start mb-3">
                <form action="<?= site_url('reservation_admin') ?>" method="get" class="d-inline-block">
                    <select name="kategori" class="form-select w-auto" onchange="this.form.submit()">
                        <option value="semua" <?= $kategori === 'semua' ? 'selected' : '' ?>>Semua</option>
                        <option value="kendaraan" <?= $kategori === 'kendaraan' ? 'selected' : '' ?>>Kendaraan</option>
                        <option value="ruangan" <?= $kategori === 'ruangan' ? 'selected' : '' ?>>Ruangan</option>
                    </select>
                </form>
            </div>

                <!-- reservation Data Table -->
                <div class="card shadow mb-3">
                    <div class="content-section">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jumlah kapasitas</th>
                                    <th>Waktu awal</th>
                                    <th>Waktu akhir</th>
                                    <th>Kategori</th>
                                    <th>Actions</th>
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
                                        <td><?= isset($reservation['jumlah_kendaraan']) ? esc($reservation['jumlah_kendaraan']) : esc($reservation['jumlah_kapasitas']); ?></td>
                                        <td><?= esc($reservation['tanggal_awal']); ?></td>
                                        <td><?= esc($reservation['tanggal_akhir']); ?></td>
                                        <td><?= isset($reservation['kategori']) ? ($reservation['kategori'] === 'mobil' ? 'Kendaraan' : 'Ruangan') : 'Tidak Diketahui'; ?></td>
                                        <td>
                                        <!-- Approve Button with Icon -->  
                                        <button class="approve btn btn-sm align-items-center justify-content-center" data-bs-toggle="modal" onclick="editReservation(<?= $reservation['id']; ?>, '<?= $reservation['kategori']; ?>')">  
                                        <i class="bi bi-check-lg me-1"></i>  
                                        </button>  
                                        
                                        <!-- Reject Button with Icon -->
                                        <button class="reject btn btn-sm align-items-center justify-content-center" data-bs-toggle="modal" onclick="rejectReservation(<?= $reservation['id']; ?>, '<?= $reservation['kategori']; ?>')">
                                            <i class="bi bi-x-lg me-1"></i>
                                        </button>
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
    </div>
<!-- Modal for Reject Confirmation -->
<div class="modal fade" id="modalReject" tabindex="-1" aria-labelledby="modalRejectLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRejectLabel">Tolak Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('reservation_admin/rejectReservation') ?>" method="post">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="reservationIdReject">
                    <input type="hidden" name="kategori" id="reservationKategoriReject">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email_ruangan" name="email" value="<?= esc($reservation['email']) ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="reject_reason" class="form-label">Alasan Penolakan</label>
                        <textarea class="form-control" id="reject_reason" name="reject_reason" rows="3" placeholder="Masukkan alasan penolakan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Kendaraan -->
<div class="modal fade" id="modalKendaraan" tabindex="-1" aria-labelledby="modalKendaraanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKendaraanLabel">Peminjaman Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('reservation_admin/approve') ?>" method="post">
            <div class="modal-body">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="reservationIdKendaraan">
            <input type="hidden" name="kategori" id="reservationKategoriKendaraan">
                <!-- Form fields khusus kendaraan -->
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?= session()->get('nama') ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="no_telepon" class="form-label">No. Telepon</label>
                        <input type="text" class="form-control" id="no_telepon" name="no_telepon" value="<?= session()->get('noTelepon') ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= esc($reservation['email']) ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_kendaraan" class="form-label">Jumlah Kapasitas</label>
                        <input type="number" class="form-control" id="jumlah_kendaraan" name="jumlah_kendaraan" value="<?= session()->get('jumlah_kendaraan') ?>" readonly>
                    </div>
                    <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" value="<?= session()->get('tanggal_awal') ?>" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" value="<?= session()->get('tanggal_akhir') ?>" readonly>
                    </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="waktu_awal" class="form-label">Waktu Awal</label>
                            <input type="time" class="form-control" id="waktu_awal" name="waktu_awal" value="<?= session()->get('waktu_awal') ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="waktu_akhir" class="form-label">Waktu Akhir</label>
                            <input type="time" class="form-control" id="waktu_akhir" name="waktu_akhir" value="<?= session()->get('waktu_awal') ?>" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="lokasi_jemput" class="form-label">Lokasi Jemput</label>
                        <input type="text" class="form-control" id="lokasi_jemput" name="lokasi_jemput" value="<?= session()->get('lokasi_jemput') ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="tujuan" class="form-label">Tujuan</label>
                        <input type="text" class="form-control" id="tujuan" name="tujuan" value="<?= session()->get('tujuan') ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="alasan" class="form-label">Alasan Peminjaman</label>
                        <textarea class="form-control" id="alasan" name="alasan" rows="3" value="<?= session()->get('alasan') ?>" readonly></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="alasan" class="form-label">Jenis Kendaraan</label>
                        <input type="text" class="form-control" id="kendaraan_disetujui" name="kendaraan_disetujui" required>
                    </div>
                    <div class="mb-3">
                        <label for="alasan" class="form-label">Driver / No.Telepon</label>
                        <input type="text" class="form-control" id="driver" name="driver" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Approve</button>
                        </form>                    
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal for Ruangan -->
<div class="modal fade" id="modalRuangan" tabindex="-1" aria-labelledby="modalRuanganLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRuanganLabel">Peminjaman Ruangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('reservation_admin/approve') ?>" method="post">
            <div class="modal-body">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="reservationIdRuangan">
                <input type="hidden" name="kategori" id="reservationKategoriRuangan">
                <!-- Form fields khusus ruangan -->
                <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama_ruangan" name="nama" value="<?= session()->get('nama') ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="no_telepon" class="form-label">No. Telepon</label>
                        <input type="text" class="form-control" id="no_telepon_ruangan" name="no_telepon" value="<?= session()->get('noTelepon') ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email_ruangan" name="email" value="<?= esc($reservation['email']) ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_kapasitas" class="form-label">Jumlah Kapasitas</label>
                        <input type="number" class="form-control" id="jumlah_kapasitas_ruangan" name="jumlah_kapasitas" value="<?= session()->get('jumlah_kapasitas') ?>" readonly>
                    </div>
                    <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control" id="tanggal_awal_ruangan" name="tanggal_awal" value="<?= session()->get('tanggal_awal') ?>" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="tanggal_akhir_ruangan" name="tanggal_akhir" value="<?= session()->get('tanggal_akhir') ?>" readonly>
                    </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="waktu_awal" class="form-label">Waktu Awal</label>
                            <input type="time" class="form-control" id="waktu_awal_ruangan" name="waktu_awal" value="<?= session()->get('waktu_awal') ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="waktu_akhir" class="form-label">Waktu Akhir</label>
                            <input type="time" class="form-control" id="waktu_akhir_ruangan" name="waktu_akhir" value="<?= session()->get('waktu_akhir') ?>" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
                        <input type="text" class="form-control" id="nama_kegiatan_ruangan" name="nama_kegiatan" value="<?= session()->get('nama_kegiatan') ?>" readonly>
                    </div>
                    <div class="mb-3">
                    <ul class="list-group list-group-horizontal">
                        <li class="list-group-item">Fasilitas yang tersedia</li>
                        <li class="list-group-item">Meja</li>
                        <li class="list-group-item">Kursi</li>
                        <li class="list-group-item">Whiteboard</li>
                        <li class="list-group-item">ATK</li>
                    </ul>
                    </div>
                    <div class="mb-3">
                        <label for="fasilitas_tambahan" class="form-label">Fasilitas tambahan</label>
                        <input type="text" class="form-control" id="fasilitas_tambahan_ruangan" name="fasilitas_tambahan" value="<?= implode(', ', session()->get('fasilitas_tambahan') ?? []) ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="ruangan_disetujui" class="form-label">Jenis Ruangan</label>
                        <input type="text" class="form-control" id="ruangan_disetujui_ruangan" name="ruangan_disetujui" required>
                    </div>

            </div>
            <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Approve</button>
                                </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function editReservation(id, kategori) {
        // Dapatkan data peminjaman menggunakan AJAX
        fetch(`<?= site_url('reservation_admin/getReservationData') ?>/${id}/${kategori}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert(data.error);
                    return;
                }

                // Isi modal sesuai dengan kategori
                if (kategori === 'mobil') {
                    document.getElementById('nama').value = data.nama;
                    document.getElementById('no_telepon').value = data.no_telepon;
                    document.getElementById('email').value = data.email;
                    document.getElementById('jumlah_kendaraan').value = data.jumlah_kendaraan;
                    document.getElementById('tanggal_awal').value = data.tanggal_awal;
                    document.getElementById('tanggal_akhir').value = data.tanggal_akhir;
                    document.getElementById('waktu_awal').value = data.waktu_awal;
                    document.getElementById('waktu_akhir').value = data.waktu_akhir;
                    document.getElementById('lokasi_jemput').value = data.lokasi_jemput;
                    document.getElementById('tujuan').value = data.tujuan;
                    document.getElementById('alasan').value = data.alasan;

                    // Set input ID dan kategori untuk submit
                    document.getElementById('reservationIdKendaraan').value = id;
                    document.getElementById('reservationKategoriKendaraan').value = kategori;

                    const modalMobil = new bootstrap.Modal(document.getElementById('modalKendaraan'));
                    modalMobil.show();
                } else if (kategori === 'ruangan') {
                    document.getElementById('nama_ruangan').value = data.nama;
                    document.getElementById('no_telepon_ruangan').value = data.no_telepon;
                    document.getElementById('email_ruangan').value = data.email;
                    document.getElementById('jumlah_kapasitas_ruangan').value = data.jumlah_kapasitas;
                    document.getElementById('tanggal_awal_ruangan').value = data.tanggal_awal;
                    document.getElementById('tanggal_akhir_ruangan').value = data.tanggal_akhir;
                    document.getElementById('waktu_awal_ruangan').value = data.waktu_awal;
                    document.getElementById('waktu_akhir_ruangan').value = data.waktu_akhir;
                    document.getElementById('nama_kegiatan_ruangan').value = data.nama_kegiatan;
                    document.getElementById('fasilitas_tambahan_ruangan').value = data.fasilitas_tambahan;

                    // Set input ID dan kategori untuk submit
                    document.getElementById('reservationIdRuangan').value = id;
                    document.getElementById('reservationKategoriRuangan').value = kategori;

                    const modalRuangan = new bootstrap.Modal(document.getElementById('modalRuangan'));
                    modalRuangan.show();
                }
            })
            .catch(error => console.error('Error:', error));
    }
    function rejectReservation(id, kategori) {
    // Set ID dan kategori ke form dalam modal
    document.getElementById('reservationIdReject').value = id;
    document.getElementById('reservationKategoriReject').value = kategori;

    // Tampilkan modal reject
    const modalReject = new bootstrap.Modal(document.getElementById('modalReject'));
    modalReject.show();
}

</script>
<script>
        document.addEventListener('DOMContentLoaded', function () {
            const flashdata = document.getElementById('flashdata');
            
            // Jika elemen flashdata ada, maka otomatis hilang setelah 5 detik
            if (flashdata) {
                setTimeout(function () {
                    flashdata.style.opacity = '0'; // Animasi fade-out
                    setTimeout(function () {
                        flashdata.remove(); // Hapus elemen setelah fade-out selesai
                    }, 1000); // Waktu transisi fade-out sama dengan 1 detik
                }, 2000); // Flashdata tampil selama 5 detik
            }
        });
    </script> 
</body>
</html>
