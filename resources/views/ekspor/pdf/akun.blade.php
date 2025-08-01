<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ekspor Data Akun</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        .header { text-align: center; margin-bottom: 20px; }
        .download-info { margin-bottom: 15px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="download-info">
        Data diunduh pada: {{ now()->format('d/m/Y H:i:s') }}
    </div>
    
    <div class="header">
        <h2>DATA AKUN PENGGUNA SISTEM</h2>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Username</th>
                <th>Role</th>
                <th>Nama Kelompok</th>
                <th>Jabatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->nama }}</td>
                <td>{{ $user->tgl_lahir }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td>{{ $user->peternak && $user->peternak->kelompok ? $user->peternak->kelompok->nama_kelompok : '-' }}</td>
                <td>{{ $user->peternak ? ucfirst($user->peternak->jabatan) : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>