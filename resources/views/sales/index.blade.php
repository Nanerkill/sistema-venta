@extends('layouts.app')
@section('title', 'Ventas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Ventas</h2>
    <a href="{{ route('sales.create') }}" class="btn btn-primary">Nueva venta</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th>Total</th><th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td>{{ $sale->id }}</td>
                        <td>{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->client->name }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td>S/ {{ number_format($sale->total, 2) }}</td>
                        <td>
                            <span class="badge {{ $sale->status === 'completada' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($sale->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-info">Ver</a>
                            @if ($sale->status === 'completada')
                                <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Anular esta venta? Se devolverá el stock.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Anular</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No hay ventas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $sales->links() }}</div>
@endsection