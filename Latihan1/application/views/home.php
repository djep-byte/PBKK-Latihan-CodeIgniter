
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Manajemen Produk</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body p-5">
                <h1>Selamat Datang!</h1>
                <p class="text-muted">
                    Website Manajemen Produk menggunakan CodeIgniter.
                </p>
                <hr>
                <p>Latihan 1 Pemrograman Berbasis Kerangka Kerja</p>
                <a href="<?= site_url('home/about'); ?>" class="btn btn-primary">
                    Tentang Website
                </a>
            </div>
        </div>
    </div>

</body>
</html>