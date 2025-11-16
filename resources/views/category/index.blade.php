<h1>Daftar Kategori</h1>

@foreach ($categories as $c)
    <p>{{ $c->name }}</p>
@endforeach
