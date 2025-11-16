<h1>Daftar Produk</h1>

@foreach ($products as $p)
    <p>
        <a href="/product/{{ $p->id }}">
            {{ $p->name }} — Rp {{ $p->price }}
        </a>
    </p>
@endforeach
