<h1>{{ $product->name }}</h1>

<p>Harga: Rp {{ $product->price }}</p>
<p>Deskripsi: {{ $product->description }}</p>
<p>Stok: {{ $product->stock }}</p>
<p>Kategori ID: {{ $product->category_id }}</p>

<a href="/product">Kembali</a>
