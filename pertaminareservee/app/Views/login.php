<?= session()->getFlashdata('error') ? '<p style="color:red;">'.session()->getFlashdata('error').'</p>' : '' ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pertamina Reserve Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      html, body {
    height: 100%;
    margin: 0;
}

.container-fluid {
    background-color: #f2f2f2;
}

img {
    border-radius: 4px 0 0 4px;
}

form input {
    border-radius: 25px;
    padding: 15px;
}

form button {
    border-radius: 25px;
    padding: 15px;
}
.logologin {
    width: 30%;
}

    </style>
</head>
<body>
    <div class="container-fluid d-flex justify-content-center align-items-center vh-100">
        <div class="row overflow-hidden" style="width: 100%; height: 95%;">
            <div class="col-md-6 d-none d-md-block rounded-4">
                <img src="<?= base_url('images/pertaminaaa.png') ?>" alt="Pertamina" class="img-fluid w-100 h-100 p-2 rounded-4">
            </div>
            <div class="col-md-6 p-5 d-flex flex-column align-items-center">
                <img src="<?= base_url('images/pertaminalogo.png') ?>" alt="Logo" class="logologin mb-2">
                <h2 class="mb-3 text-primary fw-bold font-opensans">Pertamina Reserve</h2>
                <p class="text-muted fw-light">Please enter your account details</p>
                <form class="w-100" action="<?= site_url('login/auth') ?>" method="post">
                    <div class="mb-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-4">
                        <input type="text" name="noPekerja" class="form-control" placeholder="Nomor Pekerja" required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
