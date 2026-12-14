<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tugas Kuliah</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.4/dist/css/adminlte.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <span class="navbar-text fw-semibold">
                Aplikasi Manajemen Tugas Kuliah
            </span>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="/" class="brand-link">
                <span class="brand-text fw-light">
                    Manajemen Tugas
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview" role="menu">

                    <li class="nav-item">
                        <a href="/" class="nav-link active">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-journal-text"></i>
                            <p>Daftar Tugas</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-plus-circle"></i>
                            <p>Tambah Tugas</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Kategori</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">Dashboard</h3>
                <p class="text-secondary">
                    Selamat datang di Aplikasi Manajemen Tugas Kuliah.
                </p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- Ringkasan -->
                <div class="row">

                    <div class="col-lg-4 col-12">
                        <div class="small-box text-bg-primary">
                            <div class="inner">
                                <h3>0</h3>
                                <p>Total Tugas</p>
                            </div>
                            <i class="small-box-icon bi bi-journal-text"></i>
                        </div>
                    </div>

                    <div class="col-lg-4 col-12">
                        <div class="small-box text-bg-warning">
                            <div class="inner">
                                <h3>0</h3>
                                <p>Belum Dikerjakan</p>
                            </div>
                            <i class="small-box-icon bi bi-clock"></i>
                        </div>
                    </div>

                    <div class="col-lg-4 col-12">
                        <div class="small-box text-bg-success">
                            <div class="inner">
                                <h3>0</h3>
                                <p>Tugas Selesai</p>
                            </div>
                            <i class="small-box-icon bi bi-check-circle"></i>
                        </div>
                    </div>

                </div>

                <!-- Tabel Tugas -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            Daftar Tugas Terbaru
                        </h3>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Tugas</th>
                                    <th>Mata Kuliah</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Belum ada tugas.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="app-footer">
        <strong>Manajemen Tugas Kuliah</strong>
        <div class="float-end d-none d-sm-inline">
            Laravel 13
        </div>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.4/dist/js/adminlte.min.js"></script>

</body>
</html>
