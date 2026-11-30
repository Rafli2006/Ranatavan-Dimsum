<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSize;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        // Daftar produk dan ukuran aktif
        $products = Product::with([
            'category',
            'variant',
            'sizes' => function ($query) {
                $query->where('is_active', true);
            }
        ])
        ->whereHas('sizes', function ($query) {
            $query->where('is_active', true);
        })
        ->latest()
        ->get();

        // Ringkasan persediaan
        $totalStock = ProductSize::where('is_active', true)
            ->sum('stock');

        $lowStock = ProductSize::where('is_active', true)
            ->where('stock', '<=', 5)
            ->count();

        // Query riwayat stok
        $historyQuery = StockHistory::with([
            'product',
            'productSize',
            'user'
        ])->latest('created_at');

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $historyQuery->where(function ($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $historyQuery->whereDate(
                'created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $historyQuery->whereDate(
                'created_at',
                '<=',
                $request->tanggal_akhir
            );
        }

        // Total seluruh riwayat sesuai filter
        $historyTotal = (clone $historyQuery)->count();

        // Pagination riwayat
        $histories = $historyQuery
            ->paginate(10)
            ->withQueryString();

        return view('admin.stocks.index', compact(
            'products',
            'totalStock',
            'lowStock',
            'histories',
            'historyTotal'
        ));
    }

    public function updateStock(Request $request)
    {
        $validated = $request->validate([
            'product_size_id' => 'required|exists:product_sizes,id',
            'type' => 'required|in:masuk,keluar',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {

            $size = ProductSize::where('id', $validated['product_size_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $stockBefore = $size->stock;
            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === 'masuk') {
                $stockAfter = $stockBefore + $quantity;
            } else {
                if ($quantity > $stockBefore) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok tidak mencukupi untuk dikurangi.'
                    ]);
                }

                $stockAfter = $stockBefore - $quantity;
            }

            $size->update([
                'stock' => $stockAfter,
            ]);

            $product = Product::findOrFail($size->product_id);

            $totalStock = $product->sizes()->sum('stock');

            $product->update([
                'stock' => $totalStock,
                'status' => $totalStock > 0
                    ? 'tersedia'
                    : 'tidak tersedia',
            ]);

            StockHistory::create([
                'product_id' => $product->id,
                'product_size_id' => $size->id,
                'user_id' => auth()->id(),
                'type' => $validated['type'],
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => $validated['description'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.stok.index')
            ->with('success', 'Stok berhasil diperbarui.');
    }
}
