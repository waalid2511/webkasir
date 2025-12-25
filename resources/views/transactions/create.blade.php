@extends('layouts.app')

@section('title', 'Buat Transaksi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <h4 class="mb-4">Buat Transaksi Baru</h4>
                
                <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
                    @csrf
                    
                    <div id="items-container">
                        <div class="card mb-3 item-row">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-5">
                                        <label class="form-label fw-bold">Pilih Barang</label>
                                        <select name="items[0][product_id]" class="form-select product-select" required>
                                            <option value="">-- Pilih Barang --</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" 
                                                        data-price="{{ $product->price }}" 
                                                        data-stock="{{ $product->stock }}">
                                                    {{ $product->title }} - Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Jumlah</label>
                                        <input type="number" name="items[0][quantity]" 
                                               class="form-control quantity-input" 
                                               min="1" value="1" required>
                                        <small class="text-muted stock-info"></small>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Subtotal</label>
                                        <input type="text" class="form-control subtotal-display" readonly value="Rp 0">
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger btn-sm remove-item" style="display: none;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <button type="button" class="btn btn-success btn-sm" id="add-item">
                            <i class="bi bi-plus-circle"></i> Tambah Barang
                        </button>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <h5 class="mb-3">Total Transaksi</h5>
                                    <h3 class="text-primary" id="total-amount">Rp 0</h3>
                                </div>
                            </div>

                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <label class="form-label fw-bold">Uang Bayar</label>
                                    <input type="number" id="paid-amount" class="form-control" min="0" value="0">
                                </div>
                            </div>

                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="mb-3">Kembalian</h5>
                                    <h3 class="text-success" id="change-amount">Rp 0</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Proses Transaksi
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let itemIndex = 1;

    // Add new item row
    document.getElementById('add-item').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const newRow = container.querySelector('.item-row').cloneNode(true);
        
        newRow.querySelectorAll('input, select').forEach(input => {
            if (input.name) input.name = input.name.replace(/\[0\]/, `[${itemIndex}]`);
            if (input.classList.contains('product-select')) input.value = '';
            if (input.classList.contains('quantity-input')) input.value = 1;
            if (input.classList.contains('subtotal-display')) input.value = 'Rp 0';
        });
        
        newRow.querySelector('.stock-info').textContent = '';
        newRow.querySelector('.remove-item').style.display = 'block';
        container.appendChild(newRow);
        itemIndex++;
        attachItemEvents(newRow);
    });

    // Remove item row
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            const itemRows = document.querySelectorAll('.item-row');
            if (itemRows.length > 1) {
                e.target.closest('.item-row').remove();
                calculateTotal();
            }
        }
    });

    // Attach events to item row
    function attachItemEvents(row) {
        const productSelect = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.quantity-input');
        const subtotalDisplay = row.querySelector('.subtotal-display');
        const stockInfo = row.querySelector('.stock-info');
        
        function updateSubtotal() {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            if (selectedOption.value) {
                const price = parseFloat(selectedOption.dataset.price);
                const stock = parseInt(selectedOption.dataset.stock);
                const quantity = parseInt(quantityInput.value) || 0;
                
                if (quantity > stock) {
                    quantityInput.setCustomValidity('Jumlah melebihi stok yang tersedia');
                    stockInfo.textContent = `Stok tersedia: ${stock}`;
                    stockInfo.className = 'text-danger';
                } else {
                    quantityInput.setCustomValidity('');
                    stockInfo.textContent = `Stok tersedia: ${stock}`;
                    stockInfo.className = 'text-muted';
                }
                
                const subtotal = price * quantity;
                subtotalDisplay.value = 'Rp ' + subtotal.toLocaleString('id-ID');
            } else {
                subtotalDisplay.value = 'Rp 0';
                stockInfo.textContent = '';
            }
            calculateTotal();
        }
        
        productSelect.addEventListener('change', updateSubtotal);
        quantityInput.addEventListener('input', updateSubtotal);
    }

    // Calculate total and kembalian
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.subtotal-display').forEach(display => {
            const value = display.value.replace(/[^\d]/g, '');
            total += parseFloat(value) || 0;
        });
        document.getElementById('total-amount').textContent = 'Rp ' + total.toLocaleString('id-ID');

        // Hitung kembalian
        const paidAmount = parseFloat(document.getElementById('paid-amount').value) || 0;
        const change = paidAmount - total;
        document.getElementById('change-amount').textContent = 'Rp ' + (change > 0 ? change.toLocaleString('id-ID') : 0);
    }

    // Update kembalian saat uang dibayar berubah
    document.getElementById('paid-amount').addEventListener('input', calculateTotal);

    // Attach events to initial row
    document.querySelectorAll('.item-row').forEach(row => attachItemEvents(row));
</script>
@endsection
