<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>{{ $product->name }} - TrendiKu</title>
</head>
<body>
  <header>
    <a href="{{ route('home') }}">← Kembali</a>
  </header>

  <main>
    <h1>{{ $product->name }}</h1>
    <p>Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    <p>Stok: {{ $product->stock }}</p>
    <p>{{ $product->description }}</p>

    <form action="{{ route('cart.add', $product->id) }}" method="POST">
      @csrf
      <button type="submit">Tambah ke Keranjang</button>
    </form>
  </main>
</body>
</html>
