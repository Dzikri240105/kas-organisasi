<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Anggota</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold text-primary mb-0">
            Kelola Anggota
        </h4>

        <a href="{{ route('register') }}" class="btn btn-success">
            + Tambah Anggota
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Card Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead class="table-primary">
                    <tr class="text-center">
                        <th width="60">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>

                <tbody class="align-middle">
                    @foreach($anggota as $a)
                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td class="text-center">
                                {{ $a->name }}
                            </td>

                            <td class="text-center">
                                {{ $a->email }}
                            </td>

                            <td class="text-center">
                                 <a href="{{ route('anggota.edit', $a->id) }}"class="btn btn-warning btn-sm">
                                Edit
                                </a>

                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusModal" data-id="{{ $a->id }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

    <!-- Footer Button -->
    <div class="mt-3">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="hapusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    Konfirmasi Hapus
                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                ></button>
            </div>

            <div class="modal-body text-center">
                <p class="mb-0">
                    Yakin ingin menghapus anggota ini?
                </p>
            </div>

            <div class="modal-footer justify-content-center">
                <form id="formHapus" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger px-4">
                        Ya, Hapus
                    </button>

                    <button
                        type="button"
                        class="btn btn-secondary px-4"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const hapusModal = document.getElementById('hapusModal');

        hapusModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');

            const form = document.getElementById('formHapus');
            form.action = `/anggota/${id}`;
        });
    });
</script>

</body>
</html>
