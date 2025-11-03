<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang Belanja - TrendiKu</title>
</head>
<body>
  <header>
    <a href="{{ route('home') }}">Home</a> |
    <a href="{{ route('checkout.index') }}">Checkout</a>
  </header>

  <main>
    <h1>Keranjang Anda</h1>

    @if(session('success'))
      <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(empty($cart))
      <p>Keranjang kosong 😅</p>
    @else
      <table border="1" cellspacing="0" cellpadding="5">
        <tr>
          <th>Produk</th>
          <th>Qty</th>
          <th>Harga</th>
          <th>Subtotal</th>
          <th>Aksi</th>
        </tr>
        @php $total = 0; @endphp
        @foreach($cart as $id => $item)
          <tr>
            <td>{{ $item['name'] }}</td>
            <td>{{ $item['qty'] }}</td>
            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
            <td>Rp {{ number_format($item['qty'] * $item['price'], 0, ',', '.') }}</td>
            <td>
              <form action="{{ route('cart.remove', $id) }}" method="POST">
                @csrf
                <button type="submit">Hapus</button>
              </form>
            </td>
          </tr>
          @php $total += $item['qty'] * $item['price']; @endphp
        @endforeach
        <tr>
          <td colspan="3"><strong>Total</strong></td>
          <td colspan="2"><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
        </tr>
      </table>
    @endif
  </main>
</body>
</html>
