<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="mb-3">
        <h4 class="fw-semibold text-primary">Edit Kas</h4>
        <small class="text-muted">Perbarui data kas</small>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('kas.update', $kas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ $kas->tanggal }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kas</label>
                    <select name="jenis" class="form-select" required>
                        <option value="masuk" {{ $kas->jenis == 'masuk' ? 'selected' : '' }}>
                            Kas Masuk
                        </option>
                        <option value="keluar" {{ $kas->jenis == 'keluar' ? 'selected' : '' }}>
                            Kas Keluar
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number"
                           name="jumlah"
                           class="form-control"
                           value="{{ $kas->jumlah }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"
                              required>{{ $kas->keterangan }}</textarea>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('kas.index') }}"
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
