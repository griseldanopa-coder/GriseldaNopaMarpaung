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
                        <td class="text-center"></td>
                        <td>{{ $sensor['lokasi'] }}</td>
                        <td>{{ $sensor['tinggi'] }}</td>
                        <td>{{ $sensor['curah'] }}</td>
                        <td>{{ $sensor['lembab'] }}</td>
                        <td class="text-center"></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
 <a href="{{ url('/sensor') }}">Input Data Lagi</a>
</body>
</html>
