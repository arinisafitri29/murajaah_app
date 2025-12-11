<!DOCTYPE html>
<html>
<head>
    <title>Edit Catatan Murajaah</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <h1 class="mb-3">Edit Catatan Murajaah</h1>

    <a href="{{ route('records.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <form action="{{ route('records.update', $record->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $record->tanggal }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Surah</label>
            <input type="text" name="surah" class="form-control" value="{{ $record->surah }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Juz</label>
            <input type="number" name="juz" class="form-control" value="{{ $record->juz }}" required>
        </div>

        <div class="mb-3">
           <label class="form-label">Halaman</label>
           <input type="text" name="halaman" class="form-control" value="{{ $record->halaman }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Ayat Mulai</label>
            <input type="number" name="ayat_mulai" class="form-control" value="{{ $record->ayat_mulai }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Ayat Selesai</label>
            <input type="number" name="ayat_selesai" class="form-control" value="{{ $record->ayat_selesai }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="selesai" {{ $record->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="skip" {{ $record->status == 'skip' ? 'selected' : '' }}>Skip</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control">{{ $record->catatan }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>

    </form>

</body>
</html>
