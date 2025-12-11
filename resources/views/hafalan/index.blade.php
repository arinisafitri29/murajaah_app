<!DOCTYPE html>
<html>
<head>
    <title>Catatan Hafalan</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        /* Background Halaman */
        body {
            background-color: #92cdacff !important;
        }

        /* Judul */
        h1 {
            color: #154936ff;
            font-weight: bold;
        }

        /* Tabel */
        table.table {
            background-color: #C8EEDC;
        }

        thead tr {
            background-color: #A6E3C4 !important;
        }

        tbody tr td {
            background-color: #C8EEDC !important;
        }

        /* Border tabel */
        table, th, td {
            border-color: #8AC8AE !important;
        }

        /* Tombol Tambah */
        .btn-add {
            background-color: #28ad6bff;
            color: #fff;
            border: none;
        }
        .btn-add:hover {
            background-color: #7fd9ad;
        }

        /* Tombol Edit */
        .btn-edit {
            background-color: #FFFF00;
            color: #664d00;
            border: none;
        }

        /* Tombol Hapus */
        .btn-delete {
            background-color: #c61d11ff;
            color: white;
            border: none;
        }

        /* Badge status */
        .badge-success {
            background-color: #28a745 !important;
        }
        .badge-danger {
            background-color: #d9534f !important;
        }
    </style>

</head>
<body class="p-4">

    {{-- Judul halaman --}}
    <h1 class="mb-3">Catatan Hafalan</h1>

    {{-- Tombol tambah catatan hafalan --}}
    <a href="{{ route('hafalan.create') }}" class="btn btn-add mb-3">
        + Tambah Catatan Hafalan
    </a>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabel data hafalan --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Juz</th>
                <th>Halaman</th>
                <th>Surah</th>
                <th>Ayat</th>
                <th>Status</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($hafalan as $h)
            <tr>
                <td>{{ $h->tanggal }}</td>
                <td>{{ $h->juz }}</td>
                <td>
                    {{ $h->halaman_mulai }}
                    @if($h->halaman_selesai)
                        - {{ $h->halaman_selesai }}
                    @endif
                </td>
                <td>{{ $h->surah }}</td>
                <td>
                    {{ $h->ayat_mulai }}
                    @if($h->ayat_selesai)
                        - {{ $h->ayat_selesai }}
                    @endif
                </td>

                <td>
                    @if ($h->status == 'selesai')
                        <span class="badge badge-success">Selesai</span>
                    @else
                        <span class="badge badge-danger">Skip</span>
                    @endif
                </td>

                <td>{{ $h->catatan }}</td>

                <td>
                    <a href="{{ route('hafalan.edit', $h->id) }}" class="btn btn-edit btn-sm">Edit</a>

                    <form action="{{ route('hafalan.destroy', $h->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Hapus catatan hafalan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada catatan hafalan</td>
            </tr>
            @endforelse
        </tbody>

    </table>

</body>
</html>
