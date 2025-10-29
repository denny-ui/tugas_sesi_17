@extends('layouts.app')

@section('content')
<h2>Daftar Produk</h2>
<a href="#" class="btn btn-primary mb-3">Tambah Produk</a>
<table class="table table-striped">
  <thead class="table-success">
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Deskripsi</th>
      <th>Stok</th>
      <th>Harga</th>
      <th>Gambar</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($products as $p)
    <tr>
      <td>{{ $p->id }}</td>
      <td>{{ $p->nama }}</td>
      <td>{{ $p->deskripsi }}</td>
      <td>{{ $p->stok }}</td>
      <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
      <td>
        @if ($p->gambar)
          <img src="{{ asset('storage/'.$p->gambar) }}" width="60">
        @endif
      </td>
      <td>
        <a href="#" class="btn btn-warning btn-sm">Edit</a>
        <a href="#" class="btn btn-danger btn-sm">Hapus</a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
