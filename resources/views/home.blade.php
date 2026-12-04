
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Karyawan - PT. Rangga</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6f8;
            font-family: Arial, sans-serif;
        }

        .page-wrapper {
            max-width: 1100px;
            margin: 25px auto;
            background-color: #f8f9fa;
            min-height: 500px;
        }

        .navbar {
            background-color: #212529;
        }

        .navbar-brand {
            font-size: 14px;
            color: white;
        }

        .content {
            padding: 35px 8%;
        }

        .card {
            border: 1px solid #dee2e6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }

        .card-header {
            background-color: white;
            font-weight: 500;
        }

        .table thead th {
            background-color: #212529;
            color: white;
            font-size: 14px;
        }

        .table tbody td {
            font-size: 13px;
            vertical-align: middle;
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <!-- Navbar -->
    <nav class="navbar navbar-dark px-4">
        <div class="container">
            <span class="navbar-brand mb-0">PT. Rangga</span>
        </div>
    </nav>

    <!-- Content -->
    <div class="content">

        <!-- Notifikasi berhasil -->
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <!-- Daftar Karyawan -->
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <span>Daftar Karyawan</span>

                <a href="/pegawai/create" class="btn btn-primary btn-sm">
                    Tambah
                </a>
            </div>

            <div class="card-body p-2">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">

                        <thead>
                            <tr>
                                <th width="18%">ID</th>
                                <th width="30%">Nama</th>
                                <th width="30%">Posisi</th>
                                <th width="22%">Gaji</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td>{{ $employee->id }}</td>

                                    <td>{{ $employee->nama }}</td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $employee->posisi }}
                                        </span>
                                    </td>

                                    <td>
                                        Rp {{ number_format($employee->gaji, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        No data available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>
