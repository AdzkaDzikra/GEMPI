<style>
    body { font-family: sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #999; padding: 6px; text-align: left; }
</style>

<h2>Rekapitulasi Prestasi Mahasiswa - GEMPI</h2>

<table>
    <tr><th>NIM</th><th>Nama</th><th>Lomba</th><th>Tingkat</th><th>Juara</th><th>Status</th></tr>
    @foreach ($items as $p)
        <tr>
            <td>{{ $nim[$p->user_id] ?? '-' }}</td>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->nama_lomba }}</td>
            <td>{{ $p->tingkat->nama }}</td>
            <td>{{ $p->juara }}</td>
            <td>{{ ucfirst($p->status) }}</td>
        </tr>
    @endforeach
</table>