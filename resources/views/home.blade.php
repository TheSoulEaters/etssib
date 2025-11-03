<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>TrendiKu - Beranda</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
  <header>
    <h1>🛍️ TrendiKu</h1>
    <nav>
      <a href="{{ route('home') }}">Home</a> |
      <a href="{{ route('cart.index') }}">Keranjang</a>
    </nav>
  </header>

  <main>
    <h2>Produk Terbaru</h2>
    <div class="grid">
      @forelse($products as $product)
        <div class="card">
          <a href="{{ route('product.show', $product->slug) }}">
            <h3>{{ $product->name }}</h3>
            <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>
          </a>
          <form action="{{ route('cart.add', $product->id) }}" method="POST">
            @csrf
            <button type="submit">Tambah ke Keranjang</button>
          </form>
        </div>
      @empty
        <p>Belum ada produk.</p>
      @endforelse
    </div>
  </main>

  <footer>© {{ date('Y') }} TrendiKu</footer>
</body>
</html>
