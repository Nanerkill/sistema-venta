<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Usuarios
        $admin = User::firstOrCreate(
            ['email' => 'admin@ventas.com'],
            ['name' => 'Administrador', 'password' => Hash::make('12345678')]
        );
        User::firstOrCreate(
            ['email' => 'vendedor@ventas.com'],
            ['name' => 'Carlos Vendedor', 'password' => Hash::make('12345678')]
        );

        // Categorías
        $bebidas   = Category::firstOrCreate(['name' => 'Bebidas'], ['description' => 'Gaseosas, jugos y agua']);
        $snacks    = Category::firstOrCreate(['name' => 'Snacks'], ['description' => 'Galletas, papas y dulces']);
        $limpieza  = Category::firstOrCreate(['name' => 'Limpieza'], ['description' => 'Productos de aseo']);
        $abarrotes = Category::firstOrCreate(['name' => 'Abarrotes'], ['description' => 'Productos de primera necesidad']);

        // Clientes
        $clientes = [
            ['document' => '45678912', 'name' => 'María Torres',    'email' => 'maria@mail.com',  'phone' => '987654321', 'address' => 'Av. Arequipa 123'],
            ['document' => '71234567', 'name' => 'Jorge Ramírez',   'email' => 'jorge@mail.com',  'phone' => '912345678', 'address' => 'Jr. Lima 456'],
            ['document' => '20123456789', 'name' => 'Bodega El Sol SAC', 'email' => 'elsol@mail.com', 'phone' => '014567890', 'address' => 'Av. Brasil 789'],
            ['document' => '40998877', 'name' => 'Lucía Fernández', 'email' => 'lucia@mail.com',  'phone' => '955443322', 'address' => 'Calle Los Pinos 12'],
        ];
        foreach ($clientes as $c) {
            Client::firstOrCreate(['document' => $c['document']], $c);
        }

        // Productos
        $productos = [
            ['code' => 'BEB-001', 'name' => 'Agua mineral 625ml', 'category_id' => $bebidas->id,   'price' => 2.50,  'stock' => 100],
            ['code' => 'BEB-002', 'name' => 'Gaseosa cola 1.5L',  'category_id' => $bebidas->id,   'price' => 6.90,  'stock' => 60],
            ['code' => 'BEB-003', 'name' => 'Jugo de naranja 1L', 'category_id' => $bebidas->id,   'price' => 5.50,  'stock' => 40],
            ['code' => 'SNK-001', 'name' => 'Papas fritas 150g',  'category_id' => $snacks->id,    'price' => 4.20,  'stock' => 80],
            ['code' => 'SNK-002', 'name' => 'Galletas de vainilla', 'category_id' => $snacks->id,  'price' => 1.80,  'stock' => 120],
            ['code' => 'LIM-001', 'name' => 'Detergente 1kg',     'category_id' => $limpieza->id,  'price' => 12.90, 'stock' => 30],
            ['code' => 'LIM-002', 'name' => 'Lejía 1L',           'category_id' => $limpieza->id,  'price' => 3.90,  'stock' => 3],
            ['code' => 'ABA-001', 'name' => 'Arroz 5kg',          'category_id' => $abarrotes->id, 'price' => 24.50, 'stock' => 50],
            ['code' => 'ABA-002', 'name' => 'Aceite vegetal 1L',  'category_id' => $abarrotes->id, 'price' => 9.80,  'stock' => 45],
            ['code' => 'ABA-003', 'name' => 'Azúcar 1kg',         'category_id' => $abarrotes->id, 'price' => 4.50,  'stock' => 0, 'active' => false],
        ];
        foreach ($productos as $p) {
            Product::firstOrCreate(['code' => $p['code']], $p + ['description' => null, 'active' => true]);
        }

        // Ventas de ejemplo (solo si aún no hay ninguna)
        if (Sale::count() === 0) {
            $this->crearVenta($admin, Client::where('document', '45678912')->first(), [
                ['BEB-001', 4], ['SNK-001', 2],
            ]);
            $this->crearVenta($admin, Client::where('document', '20123456789')->first(), [
                ['ABA-001', 3], ['ABA-002', 5], ['LIM-001', 2],
            ]);
        }
    }

    private function crearVenta(User $user, Client $client, array $items): void
    {
        $sale = Sale::create([
            'client_id' => $client->id,
            'user_id'   => $user->id,
            'sale_date' => now()->subDays(rand(0, 5)),
            'total'     => 0,
            'status'    => 'completada',
        ]);

        $total = 0;
        foreach ($items as [$code, $qty]) {
            $product  = Product::where('code', $code)->first();
            $subtotal = $product->price * $qty;

            $sale->details()->create([
                'product_id' => $product->id,
                'quantity'   => $qty,
                'unit_price' => $product->price,
                'subtotal'   => $subtotal,
            ]);

            $product->decrement('stock', $qty);
            $total += $subtotal;
        }

        $sale->update(['total' => $total]);
    }
}