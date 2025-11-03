<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Produk - TrendiKu</title>
</head>
<body>
  <h1>Daftar Produk</h1>
  <a href="{{ route('products.create') }}">Tambah Produk</a>

  <table border="1" cellpadding="5">
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>
    @foreach($products as $product)
    <tr>
      <td>{{ $product->id }}</td>
      <td>{{ $product->name }}</td>
      <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
      <td>{{ $product->stock }}</td>
      <td>
        <a href="{{ route('products.edit', $product->id) }}">Edit</a>
        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <button type="submit">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </table>
</body>
</html>
