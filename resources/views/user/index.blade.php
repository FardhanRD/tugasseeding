<h1>Daftar User</h1>

@foreach ($users as $u)
    <p>{{ $u->name }} — {{ $u->email }}</p>
@endforeach
