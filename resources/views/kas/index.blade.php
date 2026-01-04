<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Kelola Kas</h4>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
            Kembali ke Dashboard
        </a>
    </div>

    <!-- FILTER -->
    <form method="GET" action="{{ route('kas.index') }}" class="mb-4">
        <div class="row g-2 align-items-end">

            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ request('tanggal') }}"
                       class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    <option value="">-- Semua Bulan --</option>
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}"
                            {{ request('bulan') == $i ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$i,1)) }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                    <option value="">-- Semua Tahun --</option>
                    @for ($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}"
                            {{ request('tahun') == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary w-100">
                    Terapkan Filter
                </button>
                <a href="{{ route('kas.index') }}" class="btn btn-secondary w-100">
                    Reset
                </a>
            </div>

        </div>
    </form>

    <div class="mb-3">
        <a href="{{ route('kas.create') }}" class="btn btn-success">
            + Tambah Kas
        </a>
    </div>

    <!-- TABEL -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0 text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kas as $k)
                    <tr>
                        <td>{{ $k->tanggal }}</td>
                        <td>
                            <span class="badge {{ $k->jenis == 'masuk' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($k->jenis) }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($k->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $k->keterangan }}</td>
                        <td class="d-flex justify-content-center gap-2">
                            <a href="{{ route('kas.edit', $k->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusModal" data-id="{{ $k->id }}">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Data kas tidak ditemukan</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="hapusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <p class="mb-0">Yakin ingin menghapus data kas ini?</p>
            </div>

            <div class="modal-footer justify-content-center">
                <form id="formHapus" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger px-4">
                        Ya, Hapus
                    </button>
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const hapusModal = document.getElementById('hapusModal');

    hapusModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');

        const form = document.getElementById('formHapus');
        form.action = `/kas/${id}`;
    });
});
</script>


</body>
</html>
