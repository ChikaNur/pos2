<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas Baru' }} - Admin</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            background: #f4f4f4;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            text-decoration: none;
            color: #fff;
            border-radius: 4px;
            font-size: 16px;
            border: none;
            cursor: pointer;
            background: #007bff;
            width: 100%;
            text-align: center;
        }

        .btn-secondary {
            background: #6c757d;
            margin-top: 10px;
        }

        .text-danger {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }

        .img-preview {
            margin-top: 10px;
            max-width: 100%;
            height: auto;
            border-radius: 4px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>{{ isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas Baru' }}</h1>

        <form action="{{ isset($kelas) ? route('admin.kelas.update', $kelas->id) : route('admin.kelas.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if (isset($kelas))
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="judul">Judul Kelas</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $kelas->judul ?? '') }}"
                    required>
                @error('judul')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $kelas->deskripsi ?? '') }}</textarea>
                @error('deskripsi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" value="{{ old('harga', $kelas->harga ?? '') }}"
                    required min="0">
                @error('harga')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Sampul</label>
                @if (isset($kelas) && $kelas->gambar)
                    <div style="margin-bottom: 10px;">
                        <img src="{{ asset('storage/' . $kelas->gambar) }}" alt="Preview" class="img-preview"
                            style="max-height: 200px;">
                    </div>
                @endif
                <input type="file" id="gambar" name="gambar" accept="image/*">
                @error('gambar')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>
