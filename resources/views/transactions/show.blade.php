@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded mb-3">
            <div class="card-body">
                <h4 class="mb-4">Detail Transaksi</h4>
                
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">No. Transaksi</th>
                                <td>: {{ $transaction->transaction_number }}</td>
                            </tr>
                            <tr>
                                <th>User</th>
                                <td>: {{ $transaction->user->name }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>: {{ $transaction->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($transaction->status == 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($transaction->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <h5 class="mb-3">Item Transaksi</h5>
                
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>NO</th>
                                <th>NAMA BARANG</th>
                                <th>HARGA</th>
                                <th>JUMLAH</th>
                                <th>SUBTOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->transactionItems as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->product->title }}</td>
                                    <td>{{ "Rp " . number_format($item->price, 0, ',', '.') }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ "Rp " . number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="table-secondary">
                                <td colspan="4" class="text-end fw-bold">TOTAL</td>
                                <td class="fw-bold">{{ "Rp " . number_format($transaction->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

