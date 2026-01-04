<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- Header -->
    <div class="mb-3">
        <h4 class="fw-semibold text-primary">Edit Anggota</h4>
        <small class="text-muted">Perbarui data anggota</small>
    </div>

    <!-- Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $anggota->name }}"
                           required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ $anggota->email }}"
                           required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password Baru (opsional)</label>
                    <input type="password"
                           name="password"
                           class="form-control">
                    <div class="form-text">
                        Kosongkan jika tidak ingin mengubah password
                    </div>
                </div>

                <!-- Button -->
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('anggota.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
