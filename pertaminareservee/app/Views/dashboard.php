<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Pertamina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            width: auto;
        }
        .navbar {
            background-color: #FFFFFF;
            box-shadow: 0 3px 5px 0 rgba(0, 0, 0, 0.2);
        }
        @media only screen and (max-width: 768px) {
            .car-img, .ruang-img{
            display: none;
        }}
        .car-img {
            width: 270px;
            height: auto;
        }
        .ruang-img {
            width: 545px;
            height: auto;
            padding: 0;
        }
        .car-section {
            background-color: #06416C;
            padding: 10px 0;
            color: white;
        }
        .room-section {
            background-color: #F8F9FA;
            padding: 0px 0;
            color: #06416C;
        }
        .btn-custom {
            padding: 15px 30px;
            font-size: 1.2rem;
        }
        h2 {
            color: white;
        }
        .h2-font {
            color: #06416C;
        }
        /* Modal Style */
        .modal-header {
            color: #06416C;
        }
        .modal-body label {
            color: #06416C;
        }
        .ruangRapatModalLabel, .mobilModalLabel{
            font-weight: bold;
        }
        .dropdown{
            color: #06416C;
        }
        .custom-flash {
        position: fixed;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1050; /* Agar muncul di atas elemen lain */
        border-radius: 10px;
        padding: 15px 20px;
        background-color: #28a745; /* Warna hijau lembut */
        color: white;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        max-width: 400px;
        text-align: center;
        opacity: 1; /* Untuk memulai dengan opacity penuh */
        transition: opacity 1s ease-in-out; /* Animasi fade-out */
    }
    .alert strong {
        font-weight: bold;
    }
    </style>
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg px-2">
        <div class="container-fluid">
            <a class="navbar-brand">
                <img src="<?= base_url('images/logo.png') ?>" alt="Logo Pertamina" style="width: 170px; height: 42px;">
            </a>
            <div class="dropdown fs-6">
                <a class="dropdown-toggle d-inline-flex align-items-center" role="button" data-bs-toggle="dropdown">
                    <span><?= session()->get('nama') ?></span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Keluar</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
<!-- Notifikasi Flashdata -->
<div class="container">
    <?php if (session()->getFlashdata('success')) : ?>
        <div id="flashdata" class="alert alert-success alert-dismissible fade show custom-flash" role="alert">
            <strong>Sukses!</strong> <?= session()->getFlashdata('success'); ?>
        </div>
    <?php endif; ?>
</div>

    <!-- Reservasi Mobil Section -->
    <div class="container-fluid car-section text-center">
        <div class="row overflow-hidden align-items-center justify-content-center">
            <div class="col-md-3">
                <img src="<?= base_url('images/carkiri.png') ?>" alt="Car Left Image" class="car-img float-start" style="object-fit: cover">
            </div>
            <div class="col-md-6">
                <h2>Reservasi Mobil</h2>
                <p>Klik tombol dibawah jika anda ingin melakukan peminjaman mobil</p>
                <button type="button" class="btn btn-success btn-custom" data-bs-toggle="modal" data-bs-target="#mobilModal">Klik disini</button>
            </div>
            <div class="col-md-3">
                <img src="<?= base_url('images/carkanan.png') ?>" alt="Car Right Image" class="car-img float-end" style="object-fit: cover">
            </div>
        </div>
    </div>

    <!-- Reservasi Ruang Rapat Section -->
    <div class="container-fluid room-section text-center">
        <div class="row overflow-hidden align-items-center justify-content-center">
            <div class="col-md-6">
                <h2 class="h2-font">Reservasi Ruang Rapat</h2>
                <p>Klik tombol dibawah jika anda ingin melakukan peminjaman ruang rapat</p>
                <a href="#" class="btn btn-danger btn-custom" data-bs-toggle="modal" data-bs-target="#ruangModal">Klik disini</a>
            </div>
            <div class="col-md-6">
                <img src="<?= base_url('images/Ruangrapat.png') ?>" alt="Ruang image" class="ruang-img float-end" style="object-fit: cover">
            </div>
        </div>
    </div>

    <!-- Modal for Mobil -->
<div class="modal fade" id="mobilModal" tabindex="-1" aria-labelledby="mobilModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mobilModalLabel">Peminjaman Mobil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= site_url('peminjaman/mobil') ?>" method="post">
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
                        <input type="email" class="form-control" id="email" name="email" value="<?= session()->get('email') ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_kendaraan" class="form-label">Jumlah Kapasitas</label>
                        <input type="number" class="form-control" id="jumlah_kendaraan" name="jumlah_kendaraan" required>
                    </div>
                    <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" required>
                    </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="waktu_awal" class="form-label">Waktu Awal</label>
                            <input type="time" class="form-control" id="waktu_awal" name="waktu_awal" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="waktu_akhir" class="form-label">Waktu Akhir</label>
                            <input type="time" class="form-control" id="waktu_akhir" name="waktu_akhir" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="lokasi_jemput" class="form-label">Lokasi Jemput</label>
                        <input type="text" class="form-control" id="lokasi_jemput" name="lokasi_jemput" required>
                    </div>
                    <div class="mb-3">
                        <label for="tujuan" class="form-label">Tujuan</label>
                        <input type="text" class="form-control" id="tujuan" name="tujuan" required>
                    </div>
                    <div class="mb-3">
                        <label for="alasan" class="form-label">Alasan Peminjaman</label>
                        <textarea class="form-control" id="alasan" name="alasan" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Ajukan</button>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Modal for Ruang Rapat -->
<div class="modal fade" id="ruangModal" tabindex="-1" aria-labelledby="ruangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ruangModalLabel">Peminjaman Ruang Rapat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= site_url('peminjaman/ruang') ?>" method="post">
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
                        <input type="email" class="form-control" id="email" name="email" value="<?= session()->get('email') ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_kapasitas" class="form-label">Jumlah Kapasitas</label>
                        <input type="number" class="form-control" id="jumlah_kapasitas" name="jumlah_kapasitas" required>
                    </div>
                    <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" required>
                    </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="waktu_awal" class="form-label">Waktu Awal</label>
                            <input type="time" class="form-control" id="waktu_awal" name="waktu_awal" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="waktu_akhir" class="form-label">Waktu Akhir</label>
                            <input type="time" class="form-control" id="waktu_akhir" name="waktu_akhir" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
                        <input type="text" class="form-control" id="nama_kegiatan" name="nama_kegiatan" required>
                    </div>
                    <div class="mb-3">
                    <ul class="list-group list-group-horizontal">
                        <li class="list-group-item">Fasilitas yang tersedia</li>
                        <li class="list-group-item">A Meja</li>
                        <li class="list-group-item">A Kursi</li>
                        <li class="list-group-item">A Whiteboard</li>
                        <li class="list-group-item">A ATK</li>
                    </ul>
                    </div>
                    <div class="mb-3">
                        <label for="fasilitas_tambahan" class="form-label">Fasilitas Tambahan</label><br>
                        <input type="checkbox" name="fasilitas_tambahan[]" value="Mic"> Mic <br>
                        <input type="checkbox" name="fasilitas_tambahan[]" value="Sound"> Sound <br>
                        <input type="checkbox" name="fasilitas_tambahan[]" value="Screen"> Screen <br>
                        <input type="checkbox" name="fasilitas_tambahan[]" value="Infocus"> Infocus <br>
                        <input type="checkbox" name="fasilitas_tambahan[]" value="Internet"> Internet <br>
                        <input type="checkbox" name="fasilitas_tambahan[]" value="Konsumsi"> Konsumsi <br>
                    </div>
                    <button type="submit" class="btn btn-primary">Ajukan</button>
                </form>
            </div>
        </div>
    </div>
</div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- JavaScript untuk menghilangkan flashdata setelah beberapa detik -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const flashdata = document.getElementById('flashdata');
        
        // Menghilangkan flashdata setelah 5 detik
        setTimeout(function () {
            flashdata.style.opacity = '0'; // Animasi fade-out
            setTimeout(function () {
                flashdata.remove(); // Hapus elemen setelah fade-out selesai
            }, 1000); // Waktu transisi fade-out sama dengan 1 detik
        }, 5000); // Flashdata tampil selama 5 detik
    });
</script>
</body>
</html>