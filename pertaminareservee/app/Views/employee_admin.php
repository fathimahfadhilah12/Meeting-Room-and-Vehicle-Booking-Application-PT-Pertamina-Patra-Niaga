<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employees Data - Pertamina</title>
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
            <h3 class="fw-bold mb-4">EMPLOYEE DATA</h3>

                <!-- Add New Employee Button -->
                <button class="btn py-0 btn-custom mb-3 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#employeeModal" id="addNewEmployeeBtn">
                    <i class="fs-4 bi-plus me-1"></i> <!-- Tambahkan margin untuk memberi jarak antara ikon dan teks -->
                    <span class="font-button">Tambah</span>
                </button>

                <!-- Employee Data Table -->
                <div class="card shadow mb-3">
                    <div class="content-section">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>No Pekerja</th>
                                    <th>Departemen</th>
                                    <th>No Telepon</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($employees)) : ?>
                                    <?php $no = 1; foreach ($employees as $employee) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= esc($employee['nama']); ?></td>
                                            <td><?= esc($employee['noPekerja']); ?></td>
                                            <td><?= esc($employee['departemen']); ?></td>
                                            <td><?= esc($employee['noTelepon']); ?></td>
                                            <td><?= esc($employee['email']); ?></td>
                                            <td>
                                                <!-- Edit Button with Icon -->
                                                <button class="btn btn-warning btn-sm align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#employeeModal" onclick="editEmployee(<?= $employee['id']; ?>, '<?= $employee['nama']; ?>', '<?= $employee['noPekerja']; ?>', '<?= $employee['departemen']; ?>', '<?= $employee['noTelepon']; ?>', '<?= $employee['email']; ?>')">
                                                <i class="bi bi-pencil-square me-1"></i>
                                                </button>

                                                <!-- Delete Button with Icon -->
                                                <a href="<?=site_url('employee_admin/delete/'.$employee['id'])?>" class="btn btn-danger btn-sm align-items-center justify-content-center" onclick="return confirm('Are you sure you want to delete this employee?');">
                                                    <i class="bi bi-trash me-1"></i> <!-- Icon Delete dengan margin di kanan -->
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No employee data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form for Adding/Editing Employee -->
    <div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="employeeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="employeeForm" action="<?=site_url('employee_admin/create')?>" method="post">
                <?= csrf_field(); ?>
                    <input type="hidden" name="id" id="employeeId">
                    <div class="modal-header">
                        <h5 class="modal-title" id="employeeModalLabel">Add Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="noPekerja" class="form-label">No Pekerja</label>
                            <input type="text" class="form-control" id="noPekerja" name="noPekerja" required>
                        </div>
                        <div class="mb-3">
                            <label for="departemen" class="form-label">Departemen</label>
                            <input type="text" class="form-control" id="departemen" name="departemen" required>
                        </div>
                        <div class="mb-3">
                            <label for="noTelepon" class="form-label">No Telepon</label>
                            <input type="text" class="form-control" id="noTelepon" name="noTelepon" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function editEmployee(id, nama, noPekerja, departemen, noTelepon, email) {
            document.getElementById('employeeId').value = id;
            document.getElementById('nama').value = nama;
            document.getElementById('noPekerja').value = noPekerja;
            document.getElementById('departemen').value = departemen;
            document.getElementById('noTelepon').value = noTelepon;
            document.getElementById('email').value = email;
            document.getElementById('employeeForm').action = '<?= site_url('employee_admin/update/') ?>' + id;
        }

        function clearForm() {
            document.getElementById('employeeId').value = '';
            document.getElementById('nama').value = '';
            document.getElementById('noPekerja').value = '';
            document.getElementById('departemen').value = '';
            document.getElementById('noTelepon').value = '';
            document.getElementById('email').value = '';
            document.getElementById('employeeForm').action = '<?= site_url('employee_admin/create') ?>';
        }

        document.getElementById('employeeModal').addEventListener('hidden.bs.modal', clearForm);
        document.getElementById('addNewEmployeeBtn').addEventListener('click', clearForm);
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
