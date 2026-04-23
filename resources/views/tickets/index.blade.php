<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Tiket</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 40px; color: #333; }
        h2 { color: #2c3e50; }
        .btn { padding: 8px 15px; border-radius: 4px; text-decoration: none; font-size: 14px; cursor: pointer; border: none; }
        .btn-add { background-color: #27ae60; color: white; margin-bottom: 20px; display: inline-block; }
        .btn-edit { background-color: #2980b9; color: white; }
        .btn-delete { background-color: #e74c3c; color: white; }
        .alert { padding: 15px; background-color: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #34495e; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .status-open { color: #e67e22; font-weight: bold; text-transform: uppercase; font-size: 12px; }
        .status-closed { color: #7f8c8d; font-weight: bold; text-transform: uppercase; font-size: 12px; }
    </style>
</head>
<body>
    <h2>Daftar Tiket</h2>
    <a href="{{ route('tickets.create') }}" class="btn btn-add">+ Tambah Tiket</a>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Subjek</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr>
                <td>#{{ $ticket->id }}</td>
                <td><strong>{{ $ticket->subject }}</strong></td>
                <td>{{ Str::limit($ticket->description, 50) }}</td>
                <td>
                    <span class="{{ $ticket->status == 'open' ? 'status-open' : 'status-closed' }}">
                        {{ $ticket->status }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>