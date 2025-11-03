<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pesanan - TrendiKu</title>
</head>
<body>
  <h1>Daftar Pesanan</h1>

  <table border="1" cellpadding="5">
    <tr>
      <th>No Pesanan</th>
      <th>Pelanggan</th>
      <th>Total</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
    @foreach($orders as $order)
    <tr>
      <td>{{ $order->order_number }}</td>
      <td>{{ $order->user->name ?? 'Guest' }}</td>
      <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
      <td>{{ $order->status }}</td>
      <td><a href="{{ route('orders.show', $order->id) }}">Lihat</a></td>
    </tr>
    @endforeach
  </table>
</body>
</html>
