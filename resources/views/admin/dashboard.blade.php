<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - TrendiKu</title>
</head>
<body>
  <header>
    <h1>Dashboard Admin</h1>
    <nav>
      <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
      <a href="{{ route('products.index') }}">Produk</a> |
      <a href="{{ route('orders.index') }}">Pesanan</a> |
      <a href="{{ route('admin.reports') }}">Laporan</a>
    </nav>
  </header>

  <main>
    <h2>Ringkasan</h2>
    <p>Total Penjualan: Rp {{ number_format($totalSales ?? 0, 0, ',', '.') }}</p>
    <p>Jumlah Pesanan: {{ $ordersCount ?? 0 }}</p>

    <h3>Pesanan Terbaru</h3>
    <ul>
      @foreach($recentOrders ?? [] as $order)
        <li>{{ $order->order_number }} - {{ $order->status }} - Rp {{ number_format($order->total_amount, 0, ',', '.') }}</li>
      @endforeach
    </ul>
  </main>
</body>
</html>
