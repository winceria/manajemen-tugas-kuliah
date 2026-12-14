<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas Kuliah</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.4/dist/css/adminlte.min.css">

    <style>
        body {
            background: #f8f5fa;
        }

        .app-sidebar, .sidebar-brand {
            background: #242333 !important;
        }

        .app-header {
            background: linear-gradient(90deg, #e52b87, #f06ab5) !important;
        }

        .app-header .nav-link,
        .app-header .navbar-text {
            color: white !important;
        }

        .sidebar-menu .nav-link.active {
            background: #e52b87 !important;
            color: white !important;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .btn-pink {
            background: #e52b87;
            color: white;
        }

        .btn-pink:hover {
            background: #c91e72;
            color: white;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand">
        <div class="container-fluid">
            <a class="nav-link" data-lte-toggle="sidebar" href="#">
                <i class="bi bi-list"></i>
            </a>
            <span class="navbar-text fw-semibold">
                Manajemen Tugas Kuliah
            </span>
        </div>
    </nav>

    <aside class="app-sidebar shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="/" class="brand-link">
                <span class="brand-text">Manajemen Tugas</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-item">
                        <a href="/" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('tugas.index') }}" class="nav-link active">
                            <i class="nav-icon bi bi-journal-text"></i>
                            <p>Daftar Tugas</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('tugas.create') }}" class="nav-link">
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

    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Daftar Tugas</h3>
                <p class="text-secondary">
                    Kelola semua tugas kuliah kamu.
                </p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card shadow-sm">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Data Tugas Kuliah</h3>

                        <a href="{{ route('tugas.create') }}"
                           class="btn btn-pink btn-sm">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Tugas
                        </a>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-striped align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Tugas</th>
                                    <th>Mata Kuliah</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($tugas as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama_tugas }}</td>
                                        <td>{{ $item->mata_kuliah }}</td>
                                        <td>{{ $item->deadline }}</td>
                                        <td>{{ $item->status }}</td>
                                        <td>
                                            <a href="{{ route('tugas.edit', $item->id) }}"
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('tugas.destroy', $item->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Belum ada tugas kuliah.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <footer class="app-footer">
        <strong>Manajemen Tugas Kuliah</strong>
        <div class="float-end">Laravel 13</div>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.4/dist/js/adminlte.min.js"></script>

</body>
</html>
