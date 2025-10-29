@extends('layouts.app')

@section('content')
<h3>Edit Produk</h3>
<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                    {{ $cat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama" value="{{ $product->nama }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $product->deskripsi }}</textarea>
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" value="{{ $product->stok }}" class="form-control" min="0">
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" value="{{ $product->harga }}" class="form-control" min="0">
    </div>
    <div class="mb-3">
        <label>Gambar</label><br>
        @if($product->gambar)
            <img src="{{ asset('storage/'.$product->gambar) }}" width="100" class="mb-2"><br>
        @endif
        <input type="file" name="gambar" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
