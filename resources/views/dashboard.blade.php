<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kas</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<!-- Navigasi -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">

        <span class="navbar-brand fw-semibold">
            Kas Organisasi
        </span>

        @if(auth()->user()->role === 'admin')
            <div class="navbar-nav ms-4 me-auto">
                <a class="nav-link" href="{{ route('kas.index') }}">
                    Kelola Kas
                </a>
                <a class="nav-link" href="{{ route('anggota.index') }}">
                    Kelola Anggota
                </a>
            </div>
        @endif

        <div class="d-flex align-items-center gap-3">
            <span class="text-white small">
                {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>
        </div>

    </div>
</nav>

<div class="container my-4">

    <!-- untuk filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input
                            type="date"
                            name="tanggal_awal"
                            value="{{ request('tanggal_awal') }}"
                            class="form-control"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                            class="form-control"
                        >
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" class="form-select">
                            <option value="">Semua</option>
                            @for($i = 1; $i <= 12; $i++)
                                <option
                                    value="{{ $i }}"
                                    {{ request('bulan') == $i ? 'selected' : '' }}
                                >
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Tahun</label>
                        <select name="tahun" class="form-select">
                            <option value="">Semua</option>
                            @for($y = date('Y'); $y >= 2020; $y--)
                                <option
                                    value="{{ $y }}"
                                    {{ request('tahun') == $y ? 'selected' : '' }}
                                >
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">
                            Terapkan
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- untuk saldo -->
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body">
                    <small>Total Kas Masuk</small>
                    <h4 class="mb-0">
                        Rp {{ number_format($totalMasuk ?? 0) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-danger shadow-sm">
                <div class="card-body">
                    <small>Total Kas Keluar</small>
                    <h4 class="mb-0">
                        Rp {{ number_format($totalKeluar ?? 0) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-primary shadow-sm">
                <div class="card-body">
                    <small>Saldo Akhir</small>
                    <h4 class="mb-0">
                        Rp {{ number_format($saldo ?? 0) }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    <!-- untuk riwayat -->
    <div class="card shadow-sm">
        <div class="card-header bg-white fw-semibold">
            Riwayat Transaksi
        </div>

        <div class="card-body p-0">
            <table class="table table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $r)
                        <tr>
                            <td>{{ $r->tanggal }}</td>
                            <td>
                                <span class="badge {{ $r->jenis === 'masuk' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($r->jenis) }}
                                </span>
                            </td>
                            <td>
                                Rp {{ number_format($r->jumlah) }}
                            </td>
                            <td>
                                {{ $r->keterangan }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
