
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Karyawan - PT. Rangga</title>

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
            padding: 35px 15px;
        }

        .form-card {
            max-width: 520px;
            margin: auto;
            border: 1px solid #dee2e6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }

        .card-header {
            background-color: white;
            font-weight: 500;
        }

        .form-label {
            font-size: 13px;
            margin-bottom: 5px;
        }

        .form-control,
        .form-select,
        .input-group-text {
            font-size: 13px;
        }

        .form-text {
            font-size: 11px;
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

        <div class="card form-card">

            <div class="card-header py-3">
                Tambah Karyawan Baru
            </div>

            <div class="card-body p-3">

                <form action="/pegawai" method="POST">
                    @csrf

                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>

                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Ex: Budi Santoso"
                            value="{{ old('nama') }}"
                            required
                        >
                    </div>

                    <!-- Posisi -->
                    <div class="mb-3">
                        <label class="form-label">Posisi / Jabatan</label>

                        <select name="posisi" class="form-select" required>
                            <option value="">Pilih Posisi</option>
                            <option value="Project Manager">Project Manager</option>
                            <option value="Programmer">Programmer</option>
                            <option value="UI/UX Designer">UI/UX Designer</option>
                            <option value="System Analyst">System Analyst</option>
                            <option value="Staff Administrasi">Staff Administrasi</option>
                            <option value="Marketing">Marketing</option>
                        </select>
                    </div>

                    <!-- Gaji -->
                    <div class="mb-3">
                        <label class="form-label">Gaji (IDR)</label>

                        <div class="input-group">
                            <span class="input-group-text">Rp</span>

                            <input
                                type="number"
                                name="gaji"
                                class="form-control"
                                placeholder="Ex: 5000000"
                                min="0"
                                required
                            >
                        </div>

                        <div class="form-text">
                            Masukkan angka saja tanpa titik atau koma.
                        </div>
                    </div>

                    <!-- Error Validasi -->
                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2 mt-3">

                        <a href="/pegawai" class="btn btn-secondary btn-sm">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-primary btn-sm">
                            Simpan Data
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

</body>
</html>
