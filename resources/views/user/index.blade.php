<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f6ff;
            font-family: 'Poppins', sans-serif;
        }
        .container {
            margin-top: 60px;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            background-color: #ffffff;
        }
        .card-header {
            background: linear-gradient(135deg, #007bff, #0056d6);
            color: white;
            font-weight: 600;
            font-size: 1.4rem;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }
        table th {
            background-color: #e6f0ff !important;
            color: #003366;
        }
        table tbody tr:hover {
            background-color: #f1f8ff;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056d6;
        }
        .btn-warning {
            color: white;
            background-color: #ffc107;
            border: none;
        }
        .btn-warning:hover {
            background-color: #e0a800;
        }
        .btn-danger {
            background-color: #dc3545;
            border: none;
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header text-center py-3">
            List Mata Kuliah
        </div>
        <div class="card-body">
            <div class="text-center mb-3">
                <a href="{{ route('matakuliah.create') }}" class="btn btn-primary px-4 py-2 shadow-sm">
                    Tambah Mata Kuliah
                </a>
            </div>
            <table class="table table-hover table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th width="25%">ID</th>
                        <th>Nama Mata Kuliah</th>
                        <th width="10%">SKS</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mataKuliah as $mk)
                    <tr>
                        <td>{{ $mk->id }}</td>
                        <td>{{ $mk->nama_mk }}</td>
                        <td>{{ $mk->sks }}</td>
                        <td>
                            <a href="{{ route('matakuliah.edit', $mk->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                            <form action="{{ route('matakuliah.destroy', $mk->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
