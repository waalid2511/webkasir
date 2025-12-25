@extends('layouts.app')


@section('title', 'Detail Barang')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <img src="{{ $product->image_url }}" 
                     class="rounded w-100" style="height: 400px; object-fit: cover;"
                     alt="{{ $product->title }}"
                     onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'400\'%3E%3Crect width=\'400\' height=\'400\' fill=\'%23ddd\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\'%3ENo Image%3C/text%3E%3C/svg%3E';">
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <h3 class="mb-3">{{ $product->title }}</h3>
                <hr/>
                <div class="mb-3">
                    <h5 class="text-primary">{{ "Rp " . number_format($product->price, 0, ',', '.') }}</h5>
                </div>
                <div class="mb-3">
                    <p class="mb-1"><strong>Stok:</strong> 
                        <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $product->stock }}
                        </span>
                    </p>
                </div>
                <hr/>
                <div class="mb-3">
                    <h6 class="fw-bold">Deskripsi:</h6>
                    <div>{!! $product->description !!}</div>
                </div>
                <hr/>
                <div class="d-flex gap-2">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
