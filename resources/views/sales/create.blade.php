@extends('layouts.app')
@section('title', 'Nueva venta')

@section('content')
@php
    $productData = $products->mapWithKeys(function ($p) {
        return [$p->id => ['name' => $p->name, 'price' => (float) $p->price, 'stock' => (int) $p->stock]];
    });
@endphp

<h2 class="mb-3">Nueva venta</h2>

<form action="{{ route('sales.store') }}" method="POST">
    @csrf

    <div class="card card-body mb-3">
        <label for="client_id" class="form-label">Cliente</label>
        <select name="client_id" id="client_id" class="form-select @error('client_id') is-invalid @enderror">
            <option value="">-- Selecciona un cliente --</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                    {{ $client->name }} ({{ $client->document }})
                </option>
            @endforeach
        </select>
        @error('client_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="card card-body mb-3">
        <h5>Agregar producto</h5>
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Producto</label>
                <select id="product-select" class="form-select">
                    <option value="">-- Selecciona un producto --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} - S/ {{ number_format($product->price, 2) }} (stock: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Cantidad</label>
                <input type="number" id="qty-input" class="form-control" min="1" value="1">
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-success w-100" onclick="addItem()">Agregar</button>
            </div>
        </div>
        <div id="item-error" class="text-danger mt-2"></div>
    </div>

    <div class="card mb-3">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th>
                    </tr>
                </thead>
                <tbody id="cart-body"></tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total:</th>
                        <th id="cart-total">S/ 0.00</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary">Registrar venta</button>
</form>

<script>
    const products = @json($productData);
    let cart = Object.values(@json(old('items', []))).map(i => ({
        id: parseInt(i.product_id),
        qty: parseInt(i.quantity)
    }));

    function esc(text) {
        const d = document.createElement('div');
        d.textContent = text;
        return d.innerHTML;
    }

    function addItem() {
        const error = document.getElementById('item-error');
        const id = parseInt(document.getElementById('product-select').value);
        const qty = parseInt(document.getElementById('qty-input').value);
        error.textContent = '';

        if (!id) { error.textContent = 'Selecciona un producto.'; return; }
        if (!qty || qty < 1) { error.textContent = 'La cantidad debe ser al menos 1.'; return; }

        const existing = cart.find(i => i.id === id);
        const newQty = (existing ? existing.qty : 0) + qty;

        if (newQty > products[id].stock) {
            error.textContent = 'Stock insuficiente. Disponible: ' + products[id].stock;
            return;
        }

        if (existing) { existing.qty = newQty; } else { cart.push({ id: id, qty: qty }); }

        document.getElementById('qty-input').value = 1;
        document.getElementById('product-select').value = '';
        render();
    }

    function removeItem(index) {
        cart.splice(index, 1);
        render();
    }

    function render() {
        const tbody = document.getElementById('cart-body');
        tbody.innerHTML = '';
        let total = 0;

        cart.forEach((item, i) => {
            const p = products[item.id];
            if (!p) return;
            const subtotal = p.price * item.qty;
            total += subtotal;

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + esc(p.name) +
                    '<input type="hidden" name="items[' + i + '][product_id]" value="' + item.id + '">' +
                    '<input type="hidden" name="items[' + i + '][quantity]" value="' + item.qty + '">' +
                '</td>' +
                '<td>S/ ' + p.price.toFixed(2) + '</td>' +
                '<td>' + item.qty + '</td>' +
                '<td>S/ ' + subtotal.toFixed(2) + '</td>' +
                '<td class="text-end"><button type="button" class="btn btn-sm btn-danger" onclick="removeItem(' + i + ')">Quitar</button></td>';
            tbody.appendChild(tr);
        });

        if (cart.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Aún no has agregado productos.</td></tr>';
        }

        document.getElementById('cart-total').textContent = 'S/ ' + total.toFixed(2);
    }

    render();
</script>
@endsection