<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal Murajaah</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <h1 class="mb-3">Edit Jadwal Murajaah</h1>

    <a href="{{ route('schedules.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Tanggal -->
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control"
                   value="{{ $schedule->tanggal }}" required>
        </div>

        <!-- Waktu -->
        <div class="mb-3">
            <label class="form-label">Waktu</label>
            <input type="time" name="waktu" class="form-control"
                   value="{{ $schedule->waktu }}" required>
        </div>

        <!-- Durasi -->
        <div class="mb-3">
            <label class="form-label">Durasi (menit)</label>
            <input type="number" name="durasi" class="form-control"
                   value="{{ $schedule->durasi }}" required>
        </div>

        <!-- Keterangan -->
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <input type="text" name="keterangan" class="form-control"
                   value="{{ $schedule->keterangan }}">
        </div>

        <button class="btn btn-primary">Update</button>

    </form>

</body>
</html>
