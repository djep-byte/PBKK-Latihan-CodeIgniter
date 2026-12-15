
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>

    <link href="<?= base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <h1 class="h3 mb-4 text-gray-800">Data Produk</h1>

        <div class="card shadow mb-4">

            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Daftar Produk
                </h6>
            </div>

            <div class="card-body">

                <a href="<?= site_url('home'); ?>" class="btn btn-secondary mb-3">
                    Kembali ke Dashboard
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($produk as $p): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= html_escape($p->nama_produk); ?></td>
                                    <td>Rp <?= number_format($p->harga, 0, ',', '.'); ?></td>
                                    <td><?= $p->stok; ?></td>
                                    <td><?= html_escape($p->deskripsi); ?></td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($produk)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Belum ada data produk.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
