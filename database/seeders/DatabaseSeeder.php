<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use App\Models\AiAnomaly;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demoInvoices = Sale::where('invoice_number', 'like', 'INV-20%')
            ->orWhere('invoice_number', 'like', 'INV-DEMO-%')
            ->pluck('id');
        SaleItem::whereIn('sale_id', $demoInvoices)->delete();
        AiAnomaly::where('reference_type', 'sale')->whereIn('reference_id', $demoInvoices)->delete();
        Sale::whereIn('id', $demoInvoices)->delete();
        PurchaseOrderItem::whereIn('purchase_order_id', PurchaseOrder::whereIn('po_number', ['PO-20261015-0001', 'PO-20261101-0002', 'PO-DEMO-001'])->select('id'))->delete();
        PurchaseOrder::whereIn('po_number', ['PO-20261015-0001', 'PO-20261101-0002', 'PO-DEMO-001'])->delete();
        StockMovement::where('reference_number', 'like', 'INIT-STOCK%')
            ->orWhere('reference_number', 'like', 'INV-20%')
            ->orWhereIn('reference_number', ['PO-20261015-0001', 'PO-20261101-0002', 'PO-DEMO-001'])
            ->delete();
        AiAnomaly::whereIn('title', [
            'Diskon Di Luar Batas Wajar (> 30%)',
            'Selisih Stok Opname Signifikan',
            'Contoh: Periksa stok menipis',
        ])->delete();
        Product::whereIn('code', array_map(fn ($i) => sprintf('PRD-%03d', $i), range(4, 12)))->delete();
        Category::whereIn('code', ['CAT-003', 'CAT-004', 'CAT-005'])->delete();
        Supplier::whereIn('code', ['SUP-002', 'SUP-003'])->delete();
        Customer::whereIn('code', ['CUST-003', 'CUST-004'])->delete();

        // 1. Users with 3 Roles (Admin, Gudang, Kasir)
        $admin = User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Vinanda Admin',
            'email' => 'admin@smartstock.local',
            'password' => Hash::make('Admin!2026'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        $gudang = User::firstOrCreate(['username' => 'gudang'], [
            'name' => 'Cahya Staf Gudang',
            'email' => 'gudang@smartstock.local',
            'password' => Hash::make('Gudang!2026'),
            'role' => 'gudang',
            'phone' => '082345678901',
        ]);

        $kasir = User::firstOrCreate(['username' => 'kasir'], [
            'name' => 'Fitriyas Kasir',
            'email' => 'kasir@smartstock.local',
            'password' => Hash::make('Kasir!2026'),
            'role' => 'kasir',
            'phone' => '083456789012',
        ]);

        // 2. Categories
        $categories = [
            ['code' => 'CAT-001', 'name' => 'Sembako & Pangan', 'description' => 'Beras, minyak, gula, tepung'],
            ['code' => 'CAT-002', 'name' => 'Makanan Ringan', 'description' => 'Snack, biskuit, camilan'],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['code']] = Category::firstOrCreate(['code' => $cat['code']], $cat);
        }

        // 3. Suppliers
        $suppliers = [
            [
                'code' => 'SUP-001',
                'name' => 'PT Indofood Distribusi',
                'contact_person' => 'Bambang Sudarsono',
                'phone' => '081122334455',
                'email' => 'sales@indofood-dist.co.id',
                'address' => 'Jl. Industri Rungkut No. 12, Surabaya',
            ],
        ];

        $supModels = [];
        foreach ($suppliers as $sup) {
            $supModels[$sup['code']] = Supplier::firstOrCreate(['code' => $sup['code']], $sup);
        }

        // 4. Customers
        $customers = [
            [
                'code' => 'CUST-001',
                'name' => 'Pelanggan Umum',
                'phone' => '-',
                'email' => null,
                'address' => 'Non-member',
            ],
            [
                'code' => 'CUST-002',
                'name' => 'Warung Bu Siti',
                'phone' => '085233114422',
                'email' => 'warungsiti@gmail.com',
                'address' => 'Jl. Raya Telang No. 15, Kamal, Bangkalan',
            ],
        ];

        $custModels = [];
        foreach ($customers as $cust) {
            $custModels[$cust['code']] = Customer::firstOrCreate(['code' => $cust['code']], $cust);
        }

        // 5. Products (Include several that are low on stock to show minimum stock alerts)
        $productsData = [
            [
                'category_code' => 'CAT-001',
                'code' => 'PRD-001',
                'name' => 'Minyak Goreng Sania 2L',
                'unit' => 'Pouch',
                'cost_price' => 31000,
                'selling_price' => 36500,
                'stock' => 4, // Below min_stock (alert!)
                'min_stock' => 10,
                'description' => 'Minyak kelapa sawit murni kemasan 2 liter',
            ],
            [
                'category_code' => 'CAT-001',
                'code' => 'PRD-002',
                'name' => 'Beras Pandan Wangi 5Kg',
                'unit' => 'Sak',
                'cost_price' => 68000,
                'selling_price' => 76000,
                'stock' => 18,
                'min_stock' => 8,
                'description' => 'Beras kualitas super wangi alami',
            ],
            [
                'category_code' => 'CAT-001',
                'code' => 'PRD-003',
                'name' => 'Gula Pasir Gulaku 1Kg',
                'unit' => 'Kg',
                'cost_price' => 15000,
                'selling_price' => 18000,
                'stock' => 3, // Below min_stock (alert!)
                'min_stock' => 12,
                'description' => 'Gula tebu putih bersih higienis',
            ],
        ];

        $productModels = [];
        foreach ($productsData as $data) {
            $category = $catModels[$data['category_code']];
            unset($data['category_code']);
            $data['category_id'] = $category->id;
            $p = Product::firstOrCreate(['code' => $data['code']], $data);
            $productModels[] = $p;

            // Initial stock movement
            StockMovement::firstOrCreate([
                'reference_number' => 'INIT-STOCK-' . $p->code,
            ], [
                'product_id' => $p->id,
                'user_id' => $gudang->id,
                'type' => 'in',
                'quantity' => $p->stock + 10,
                'previous_stock' => 0,
                'current_stock' => $p->stock + 10,
                'reference_number' => 'INIT-STOCK-' . $p->code,
                'notes' => 'Stok awal sistem',
                'created_at' => Carbon::now()->subDays(45),
            ]);
        }

        // Small, deterministic examples only; subsequent seed runs reuse them.
        $now = Carbon::now();
        foreach ([
            ['invoice' => 'INV-DEMO-001', 'product' => 0, 'quantity' => 2, 'payment' => 'cash'],
            ['invoice' => 'INV-DEMO-002', 'product' => 1, 'quantity' => 1, 'payment' => 'transfer'],
            ['invoice' => 'INV-DEMO-003', 'product' => 2, 'quantity' => 2, 'payment' => 'qris'],
        ] as $index => $example) {
            $product = $productModels[$example['product']];
            $subtotal = $product->selling_price * $example['quantity'];
            $sale = Sale::firstOrCreate(['invoice_number' => $example['invoice']], [
                'customer_id' => $custModels['CUST-002']->id,
                'user_id' => $kasir->id,
                'sale_date' => $now->copy()->subDays(2 - $index),
                'subtotal' => $subtotal,
                'discount' => 0,
                'tax' => 0,
                'total' => $subtotal,
                'paid_amount' => $subtotal,
                'change_amount' => 0,
                'payment_method' => $example['payment'],
                'notes' => 'Transaksi contoh — data demo',
            ]);
            SaleItem::firstOrCreate(['sale_id' => $sale->id, 'product_id' => $product->id], [
                'quantity' => $example['quantity'],
                'unit_price' => $product->selling_price,
                'cost_price' => $product->cost_price,
                'subtotal' => $subtotal,
            ]);
            StockMovement::firstOrCreate(['reference_number' => $sale->invoice_number], [
                'product_id' => $product->id,
                'user_id' => $kasir->id,
                'type' => 'sale',
                'quantity' => -$example['quantity'],
                'previous_stock' => $product->stock,
                'current_stock' => $product->stock - $example['quantity'],
                'notes' => 'Transaksi contoh — data demo',
            ]);
        }

        // 7. One purchase order and one anomaly are enough to demonstrate the workflows.
        $po = PurchaseOrder::firstOrCreate(['po_number' => 'PO-DEMO-001'], [
            'supplier_id' => $supModels['SUP-001']->id,
            'user_id' => $gudang->id,
            'order_date' => $now->copy()->subDay(),
            'status' => 'pending',
            'total_amount' => $productModels[0]->cost_price * 5,
            'notes' => 'Purchase order contoh — data demo',
        ]);
        PurchaseOrderItem::firstOrCreate(['purchase_order_id' => $po->id, 'product_id' => $productModels[0]->id], [
            'quantity' => 5,
            'unit_cost' => $productModels[0]->cost_price,
            'subtotal' => $productModels[0]->cost_price * 5,
        ]);

        AiAnomaly::firstOrCreate(['title' => 'Contoh: Periksa stok menipis'], [
            'type' => 'discount_anomaly',
            'severity' => 'medium',
            'reference_id' => $productModels[0]->id,
            'reference_type' => 'product',
            'description' => 'Data demo untuk contoh layar tinjauan anomali.',
            'anomaly_score' => 0.65,
            'status' => 'pending',
        ]);
    }
}
