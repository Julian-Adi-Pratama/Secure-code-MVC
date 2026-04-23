<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tiket</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input[type="text"], textarea { 
            width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit;
        }
        .btn-group { display: flex; gap: 15px; align-items: center; }
        button { background-color: #27ae60; color: white; padding: 10px 25px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #219150; }
        .btn-back { text-decoration: none; color: #7f8c8d; font-size: 14px; }
        .btn-back:hover { color: #333; }
        .error-box { background-color: #fff5f5; color: #c0392b; padding: 15px; border-left: 4px solid #e74c3c; border-radius: 4px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Tambah Tiket Baru</h2>

        @if ($errors->any())
            <div class="error-box">
                <ul style="margin:0; padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf
            <label>Subjek</label>
            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Error Login">

            <label>Deskripsi Masalah</label>
            <textarea name="description" rows="5" placeholder="Jelaskan detail kendala Anda...">{{ old('description') }}</textarea>

            <div class="btn-group">
                <button type="submit">Simpan Tiket</button>
                <a href="{{ route('tickets.index') }}" class="btn-back">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>