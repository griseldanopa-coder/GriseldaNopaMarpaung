<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data Sensor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <div class="container">
        <h2 class="mb-4 text-center">Input Data Sensor</h2>

        {{-- Form Tambah Data --}}
        <form action="{{ route('sensor.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="mb-2">
                    <label>Lokasi Sensor:</label>
                    <select name="lokasi">
                        <option value="Dayeuhkolot">Dayeuhkolot</option>
                        <option value="Baleendah">Baleendah</option>
                        <option value="Majalaya">Majalaya</option>
                    </select>

            </div>
            <div class="mb-2">
                    <label>Ketinggian Air</label>
                    <input type="text" name="tinggi" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Curah Hujan</label>
                <input type="text" name="curah" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Kelembapan Tanah</label>
                <input type="text" name="lembab" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
        </form>

{{-- Tabel Data --}}
        <h4>Data Sensor</h4>
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Lokasi</th>
                    <th>Ketinggian Air</th>
                    <th>Curah Hujan</th>
                    <th>Kelembapan Tanah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $i => $sensor)
                <tr>
                    <td>{{ $sensor['lokasi'] }}</td>
                    <td>{{ $sensor['tinggi'] }}</td>
                    <td>{{ $sensor['curah'] }}</td>
                    <td>{{ $sensor['lembab'] }}</td>
                </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>

        
        