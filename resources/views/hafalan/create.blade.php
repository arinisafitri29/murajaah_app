<!DOCTYPE html>
<html>
<head>
    <title>Tambah Catatan Hafalan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <h1 class="mb-3">Tambah Catatan Hafalan</h1>

    <a href="{{ route('hafalan.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <form action="{{ route('hafalan.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Juz</label>
            <input type="number" name="juz" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Halaman Mulai</label>
            <input type="number" name="halaman_mulai" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Halaman Selesai</label>
            <input type="number" name="halaman_selesai" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Surah</label>
            <input type="text" name="surah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ayat Mulai</label>
            <input type="number" name="ayat_mulai" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Ayat Selesai</label>
            <input type="number" name="ayat_selesai" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="selesai">Selesai</option>
                <option value="skip">Skip</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control"></textarea>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>

</body>
</html>
