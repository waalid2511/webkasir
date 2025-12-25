@extends('layouts.app')


@section('title', 'Daftar Barang')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Daftar Barang</h4>
                    <a href="{{ route('products.create') }}" class="btn btn-md btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Barang
                    </a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" style="width: 150px">GAMBAR</th>
                                <th scope="col">NAMA BARANG</th>
                                <th scope="col">HARGA</th>
                                <th scope="col">STOK</th>
                                <th scope="col" style="width: 250px">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td class="text-center">
                                    @if($product->imageExists())
                                        <img src="{{ $product->image_url }}" 
                                            class="rounded" style="width: 120px; height: 120px; object-fit: cover;"
                                            alt="{{ $product->title }}">
                                    @else
                                        <div class="rounded d-flex align-items-center justify-content-center bg-light" 
                                             style="width: 120px; height: 120px; border: 1px solid #ddd;">
                                            <small class="text-muted">No Image</small>
                                        </div>
                                    @endif
                                    </td>
                                    <td>{{ $product->title }}</td>
                                    <td>{{ "Rp " . number_format($product->price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $product->stock }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('products.show', $product->id) }}" 
                                               class="btn btn-sm btn-dark" title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('products.edit', $product->id) }}" 
                                               class="btn btn-sm btn-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');" 
                                                  action="{{ route('products.destroy', $product->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <div class="alert alert-info">
                                            Data barang belum ada.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
