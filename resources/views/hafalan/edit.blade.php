<!DOCTYPE html>
<html>
<head>
    <title>Edit Catatan Hafalan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <h1 class="mb-3">Edit Catatan Hafalan</h1>

    <a href="{{ route('hafalan.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <form action="{{ route('hafalan.update', $hafalan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $hafalan->tanggal }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Surah</label>
            <input type="text" name="surah" class="form-control" value="{{ $hafalan->surah }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Juz</label>
            <input type="number" name="juz" class="form-control" value="{{ $hafalan->juz }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Halaman Mulai</label>
            <input type="number" name="halaman_mulai" class="form-control" value="{{ $hafalan->halaman_mulai }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Halaman Selesai</label>
            <input type="number" name="halaman_selesai" class="form-control" value="{{ $hafalan->halaman_selesai }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Ayat Mulai</label>
            <input type="number" name="ayat_mulai" class="form-control" value="{{ $hafalan->ayat_mulai }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Ayat Selesai</label>
            <input type="number" name="ayat_selesai" class="form-control" value="{{ $hafalan->ayat_selesai }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="selesai" {{ $hafalan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="skip" {{ $hafalan->status == 'skip' ? 'selected' : '' }}>Skip</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control">{{ $hafalan->catatan }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>

    </form>

</body>
</html>
