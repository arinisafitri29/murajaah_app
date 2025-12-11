<!DOCTYPE html>
<html>
<head>
    <title>Catatan Murajaah</title>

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

    <h1 class="mb-3">Catatan Murajaah</h1>

    <a href="{{ route('records.create') }}" class="btn btn-add mb-3">
        + Tambah Catatan
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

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
            @forelse($records as $r)
            <tr>
                <td>{{ $r->tanggal }}</td>
                <td>{{ $r->juz }}</td>
                <td>{{ $r->halaman_mulai }} @if($r->halaman_selesai) - {{ $r->halaman_selesai }} @endif</td>
                <td>{{ $r->surah }}</td>
                <td>{{ $r->ayat_mulai }} @if($r->ayat_selesai) - {{ $r->ayat_selesai }} @endif</td>

                <td>
                    @if ($r->status == 'selesai')
                        <span class="badge badge-success">Selesai</span>
                    @else
                        <span class="badge badge-danger">Skip</span>
                    @endif
                </td>

                <td>{{ $r->catatan }}</td>

                <td>
                    <a href="{{ route('records.edit', $r->id) }}" class="btn btn-edit btn-sm">Edit</a>

                    <form action="{{ route('records.destroy', $r->id) }}" 
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Hapus catatan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada catatan</td>
            </tr>
            @endforelse
        </tbody>

    </table>

</body>
</html>
