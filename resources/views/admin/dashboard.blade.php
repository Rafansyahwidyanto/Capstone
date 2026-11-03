<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Gaspro Admin</a>
            <div class="d-flex">
                <span class="navbar-text me-3">
                    Halo, {{ Auth::guard('admin')->user()->nama }}
                </span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Selamat Datang di Panel Admin</h5>
                        <p>Ini adalah halaman utama dashboard pengelola Gaspro Ecommerce.</p>
                        <!-- Nanti kita tambahkan menu Kelola Produk, Kategori, Order di sini -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>