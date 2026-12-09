@forelse ($readings as $r)
<tr>
    <td>{{ $r->recorded_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}</td>
    <td><strong>{{ $r->kolam->nama }}</strong></td>
    <td>{{ $r->ph }}</td>
    <td>{{ $r->suhu }}°C</td>
    <td>{{ number_format($r->cahaya, 0, ',', '.') }} lux</td>
    <td>{{ $r->kekeruhan }} NTU</td>
    <td>{{ number_format($r->tds, 0, ',', '.') }} ppm</td>
    <td>{{ $r->biomassa }} kg/m³</td>
</tr>
@empty
<tr><td colspan="8">Tidak ada data untuk filter ini.</td></tr>
@endforelse
