<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - Manajemen Tugas Kuliah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f9;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #25243a;
            position: fixed;
            padding: 25px 15px;
        }
        .sidebar h4 {
            color: white;
            margin-bottom: 35px;
        }
        .sidebar a {
            display: block;
            color: #d5d4df;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .sidebar a:hover, .sidebar .active {
            background: #e83e8c;
            color: white;
        }
        .main {
            margin-left: 250px;
            padding: 35px;
        }
        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }
        .btn-pink {
            background: #e83e8c;
            color: white;
        }
        .btn-pink:hover {
            background: #cf2875;
            color: white;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }
            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4><i class="bi bi-journal-check"></i> MyTask</h4>
    <a href="{{ url('/') }}"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="{{ route('tugas.index') }}" class="active"><i class="bi bi-list-task"></i> Daftar Tugas</a>
    <a href="{{ route('tugas.create') }}"><i class="bi bi-plus-circle"></i> Tambah Tugas</a>
</div>

<div class="main">
    <h3 class="mb-2">Edit Tugas Kuliah</h3>
    <p class="text-muted mb-4">Perbarui informasi tugas kuliah.</p>

    <div class="content-card">
        <form action="{{ route('tugas.update', $tugas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Tugas</label>
                <input type="text" name="nama_tugas" class="form-control"
                       value="{{ old('nama_tugas', $tugas->nama_tugas) }}" required>
                @error('nama_tugas')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mata Kuliah</label>
                <input type="text" name="mata_kuliah" class="form-control"
                       value="{{ old('mata_kuliah', $tugas->mata_kuliah) }}" required>
                @error('mata_kuliah')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Deadline</label>
                <input type="date" name="deadline" class="form-control"
                       value="{{ old('deadline', $tugas->deadline) }}" required>
                @error('deadline')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Status Tugas</label>
                <select name="status" class="form-select" required>
                    <option value="Belum Dikerjakan" {{ old('status', $tugas->status) == 'Belum Dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                    <option value="Sedang Dikerjakan" {{ old('status', $tugas->status) == 'Sedang Dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="Selesai" {{ old('status', $tugas->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <a href="{{ route('tugas.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <button type="submit" class="btn btn-pink">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

</body>
</html>
