<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal Murajaah</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <h1 class="mb-3">Tambah Jadwal Murajaah</h1>

    <a href="{{ route('schedules.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <form action="{{ route('schedules.store') }}" method="POST">
        @csrf

        <!-- Tanggal -->
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <!-- Waktu -->
        <div class="mb-3">
            <label class="form-label">Waktu</label>
            <input type="time" name="waktu" class="form-control" required>
        </div>

        <!-- Durasi -->
        <div class="mb-3">
            <label class="form-label">Durasi (menit)</label>
            <input type="number" name="durasi" class="form-control" required>
        </div>

        <!-- Keterangan -->
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <input type="text" name="keterangan" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>

    </form>

</body>
</html>
