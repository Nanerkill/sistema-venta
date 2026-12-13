@extends('layouts.app')
@section('title', 'Venta #' . $sale->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Venta #{{ $sale->id }}</h2>
    <span class="badge fs-6 {{ $sale->status === 'completada' ? 'bg-success' : 'bg-danger' }}">
        {{ ucfirst($sale->status) }}
    </span>
</div>

<div class="card card-body mb-3">
    <div class="row">
        <div class="col-md-4"><strong>Cliente:</strong> {{ $sale->client->name }}</div>
        <div class="col-md-4"><strong>Documento:</strong> {{ $sale->client->document }}</div>
        <div class="col-md-4"><strong>Fecha:</strong> {{ $sale->sale_date->format('d/m/Y H:i') }}</div>
        <div class="col-md-4 mt-2"><strong>Vendedor:</strong> {{ $sale->user->name }}</div>
    </div>
</div>

<div class="card mb-3">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Código</th><th>Producto</th><th>Cantidad</th><th>Precio unit.</th><th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->details as $detail)
                    <tr>
                        <td>{{ $detail->product->code }}</td>
                        <td>{{ $detail->product->name }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>S/ {{ number_format($detail->unit_price, 2) }}</td>
                        <td>S/ {{ number_format($detail->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total:</th>
                    <th>S/ {{ number_format($sale->total, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<a href="{{ route('sales.index') }}" class="btn btn-secondary">Volver</a>
@if ($sale->status === 'completada')
    <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-inline"
          onsubmit="return confirm('¿Anular esta venta? Se devolverá el stock.')">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Anular venta</button>
    </form>
@endif
@endsection