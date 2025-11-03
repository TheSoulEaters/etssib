<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Checkout - TrendiKu</title>
</head>
<body>
  <header>
    <a href="{{ route('cart.index') }}">← Kembali ke Keranjang</a>
  </header>

  <main>
    <h1>Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST">
      @csrf
      <label>Alamat Pengiriman:</label><br>
      <textarea name="address" required rows="4" cols="40"></textarea><br><br>

      <label>Metode Pembayaran:</label><br>
      <select name="payment_method">
        <option value="transfer">Transfer Bank</option>
        <option value="cod">Cash on Delivery</option>
      </select><br><br>

      <button type="submit">Proses Pesanan</button>
    </form>
  </main>
</body>
</html>
