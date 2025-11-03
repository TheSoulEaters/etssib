<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Penjualan - TrendiKu</title>
</head>
<body>
  <h1>Laporan Penjualan 30 Hari Terakhir</h1>

  <table border="1" cellpadding="5">
    <tr>
      <th>Tanggal</th>
      <th>Total Penjualan</th>
    </tr>
    @foreach($summary as $s)
    <tr>
      <td>{{ $s->day }}</td>
      <td>Rp {{ number_format($s->total, 0, ',', '.') }}</td>
    </tr>
    @endforeach
  </table>
</body>
</html>
