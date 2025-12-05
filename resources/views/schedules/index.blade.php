<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Murajaah</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #92cdacff !important;
        }
        h1 {
            color: #114534ff;
            font-weight: bold;
        }
        table.table {
            background-color: #C8EEDC;
        }
        thead tr {
            background-color: #A6E3C4 !important;
        }
        tbody tr td {
            background-color: #C8EEDC !important;
        }
        table, th, td {
            border-color: #8AC8AE !important;
        }
        .btn-add {
            background-color: #28ad6bff;
            color: #fff;
            border: none;
        }
        .btn-add:hover {
            background-color: #7fd9ad;
        }
        .btn-edit {
            background-color: #FFFF00;
            color: #664d00;
            border: none;
        }
        .btn-delete {
            background-color: #c61d11ff;
            color: white;
            border: none;
        }
    </style>
</head>
<body class="p-4">

    <h1 class="mb-3">Daftar Jadwal Murajaah</h1>

    <a href="{{ route('schedules.create') }}" class="btn btn-add mb-3">
        + Tambah Jadwal
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Durasi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->waktu }}</td>
                <td>{{ $item->durasi }} menit</td>
                <td>{{ $item->keterangan }}</td>
                <td>
                    <a href="{{ route('schedules.edit', $item->id) }}" class="btn btn-edit btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('schedules.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus jadwal ini?')" class="btn btn-delete btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</body>
</html>
