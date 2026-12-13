<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['client', 'user'])
            ->latest('sale_date')
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $clients  = Client::orderBy('name')->get();
        $products = Product::where('active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('sales.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id'          => 'required|exists:clients,id',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|distinct|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ], [
            'items.required'              => 'Agrega al menos un producto a la venta.',
            'items.*.product_id.distinct' => 'Hay productos repetidos en la venta.',
        ]);

        try {
            $sale = DB::transaction(function () use ($data) {
                $sale = Sale::create([
                    'client_id' => $data['client_id'],
                    'user_id'   => User::first()->id,
                    'sale_date' => now(),
                    'total'     => 0,
                    'status'    => 'completada',
                ]);

                $total = 0;

                foreach ($data['items'] as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                    if ($product->stock < $item['quantity']) {
                        throw new \RuntimeException(
                            "Stock insuficiente para \"{$product->name}\" (disponible: {$product->stock})."
                        );
                    }

                    $subtotal = $product->price * $item['quantity'];

                    $sale->details()->create([
                        'product_id' => $product->id,
                        'quantity'   => $item['quantity'],
                        'unit_price' => $product->price,
                        'subtotal'   => $subtotal,
                    ]);

                    $product->decrement('stock', $item['quantity']);
                    $total += $subtotal;
                }

                $sale->update(['total' => $total]);

                return $sale;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['items' => $e->getMessage()]);
        }

        return redirect()->route('sales.show', $sale)->with('success', 'Venta registrada correctamente.');
    }

    public function show(Sale $sale)
    {
        $sale->load(['client', 'user', 'details.product']);
        return view('sales.show', compact('sale'));
    }

    // Anular venta: cambia el estado y devuelve el stock
    public function destroy(Sale $sale)
    {
        if ($sale->status === 'anulada') {
            return back()->with('error', 'Esta venta ya está anulada.');
        }

        DB::transaction(function () use ($sale) {
            foreach ($sale->details as $detail) {
                $detail->product->increment('stock', $detail->quantity);
            }
            $sale->update(['status' => 'anulada']);
        });

        return redirect()->route('sales.index')->with('success', 'Venta anulada y stock restituido.');
    }
}