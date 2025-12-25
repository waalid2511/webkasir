@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h6 class="text-muted mb-2">Total Transaksi</h6>
                        <h3 class="mb-0">{{ number_format($summary['total_transactions'], 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h6 class="text-muted mb-2">Total Pendapatan</h6>
                        <h3 class="mb-0 text-success">{{ "Rp " . number_format($summary['total_revenue'], 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h6 class="text-muted mb-2">Transaksi Hari Ini</h6>
                        <h3 class="mb-0">{{ number_format($summary['today_transactions'], 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h6 class="text-muted mb-2">Pendapatan Hari Ini</h6>
                        <h3 class="mb-0 text-success">{{ "Rp " . number_format($summary['today_revenue'], 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filter Form -->
        <div class="card border-0 shadow-sm rounded mb-4">
            <div class="card-body">
                <h5 class="mb-3">Status Laporan</h5>
                <form action="{{ route('reports.index') }}" method="GET">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" 
                                   value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" 
                                   value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Transaction List -->
        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <h4 class="mb-4">Laporan Transaksi</h4>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">NO. TRANSAKSI</th>
                                <th scope="col">USER</th>
                                <th scope="col">TANGGAL</th>
                                <th scope="col">ITEM</th>
                                <th scope="col">TOTAL</th>
                                <th scope="col">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->transaction_number }}</td>
                                    <td>{{ $transaction->user->name }}</td>
                                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $transaction->transactionItems->count() }} item</td>
                                    <td>{{ "Rp " . number_format($transaction->total_amount, 0, ',', '.') }}</td>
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
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="alert alert-info">
                                            Tidak ada data transaksi.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

