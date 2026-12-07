<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\ProductSize;
use App\Models\StockHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Snap;

class TransaksiController extends Controller
{
    /**
     * Riwayat transaksi kasir.
     */
    public function index(Request $request)
    {
        $query = Order::with([
            'payment',
            'orderDetails.product',
            'orderDetails.productSize',
        ])->latest();

        $metode = strtolower((string) $request->input('metode', 'semua'));

        if (in_array($metode, ['cash', 'qris'], true)) {
            $query->whereHas('payment', function ($q) use ($metode) {
                $q->where('payment_method', $metode);
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('id', 'like', "%{$cari}%")
                    ->orWhere('invoice_number', 'like', "%{$cari}%");
            });
        }

        return view('kasir.riwayat', [
            'riwayat' => $query->get(),
            'metodeAktif' => in_array($metode, ['cash', 'qris'], true)
                ? $metode
                : 'semua',
        ]);
    }

    /**
     * Menampilkan struk transaksi.
     */
    public function receipt(Order $order)
    {
        $order->load([
            'payment',
            'orderDetails.product',
            'orderDetails.productSize',
            'user',
        ]);

        // Struk hanya bisa dibuka jika transaksi sudah lunas.
        if (
            $order->status !== 'paid' ||
            $order->payment?->payment_status !== 'success'
        ) {
            return redirect()
                ->route('kasir.riwayat')
                ->with('error', 'Struk belum tersedia karena pembayaran belum lunas.');
        }

        return view('kasir.struk', compact('order'));
    }

    /**
     * Menyimpan transaksi Cash atau QRIS.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:cash,qris'],
            'total_belanja' => ['required', 'numeric', 'min:1'],
            'uang_diterima' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_size_id' => [
                'required',
                'integer',
                'exists:product_sizes,id',
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $metode = $validated['metode_pembayaran'];
        $uangDiterima = (float) ($validated['uang_diterima'] ?? 0);

        $itemsBySize = collect($validated['items'])
            ->groupBy('product_size_id')
            ->map(fn ($rows, $id) => [
                'product_size_id' => (int) $id,
                'quantity' => (int) $rows->sum('quantity'),
            ])
            ->values()
            ->all();

        try {
            $result = DB::transaction(function () use (
                $itemsBySize,
                $metode,
                $uangDiterima
            ) {
                $items = [];
                $total = 0;

                foreach ($itemsBySize as $cartItem) {
                    $size = ProductSize::with('product')
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->findOrFail($cartItem['product_size_id']);

                    if (!$size->product) {
                        throw new \RuntimeException('Produk tidak ditemukan.');
                    }

                    if ($size->product->status !== 'tersedia') {
                        throw new \RuntimeException(
                            "Produk {$size->product->name} tidak tersedia."
                        );
                    }

                    $quantity = (int) $cartItem['quantity'];

                    if ($size->stock < $quantity) {
                        throw new \RuntimeException(
                            "Stok {$size->product->name} - {$size->name} tidak mencukupi."
                        );
                    }

                    $price = (int) round((float) $size->price);
                    $subtotal = $price * $quantity;

                    $items[] = [
                        'size' => $size,
                        'product_id' => $size->product_id,
                        'product_name' => $size->product->name,
                        'size_name' => $size->name,
                        'quantity' => $quantity,
                        'price' => $price,
                        'subtotal' => $subtotal,
                    ];

                    $total += $subtotal;
                }

                if ($total < 1) {
                    throw new \RuntimeException('Total transaksi tidak valid.');
                }

                if ($metode === 'cash' && $uangDiterima < $total) {
                    throw new \RuntimeException(
                        'Uang yang diterima kurang dari total belanja.'
                    );
                }

                $invoice = 'TRX-' . now()->format('YmdHis')
                    . '-' . strtoupper(Str::random(5));

                $order = Order::create([
                    'invoice_number' => $invoice,
                    'user_id' => Auth::id(),
                    'total_price' => $total,
                    'amount_paid' => $metode === 'cash' ? $uangDiterima : 0,
                    'change_amount' => $metode === 'cash'
                        ? $uangDiterima - $total
                        : 0,
                    'status' => $metode === 'cash' ? 'paid' : 'pending',
                    'order_date' => now(),
                ]);

                foreach ($items as $item) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'product_size_id' => $item['size']->id,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => $metode,
                    'transaction_id' => $invoice,
                    'snap_token' => null,
                    'payment_status' => $metode === 'cash'
                        ? 'success'
                        : 'pending',
                    'paid_at' => $metode === 'cash' ? now() : null,
                ]);

                $this->decreaseStock(
                    $order,
                    $items,
                    $metode === 'cash' ? 'penjualan' : 'keluar'
                );

                return [
                    'order' => $order,
                    'payment' => $payment,
                    'items' => $items,
                    'total' => $total,
                    'invoice' => $invoice,
                ];
            });

            // ======================================
            // PEMBAYARAN CASH
            // ======================================

            if ($metode === 'cash') {
                $receiptUrl = route(
                    'kasir.transaksi.struk',
                    $result['order']->id
                );

                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi Cash berhasil disimpan.',
                    'order_id' => $result['order']->id,
                    'kode' => $result['invoice'],
                    'total' => $result['total'],
                    'kembalian' => $uangDiterima - $result['total'],
                    'receipt_url' => $receiptUrl,
                    'redirect_url' => $receiptUrl,
                ], 201);
            }

            // ======================================
            // PEMBAYARAN QRIS MIDTRANS
            // ======================================

            try {
                $snapItems = [];

                foreach ($result['items'] as $item) {
                    $snapItems[] = [
                        'id' => (string) $item['size']->id,
                        'price' => (int) $item['price'],
                        'quantity' => (int) $item['quantity'],
                        'name' => mb_substr(
                            $item['product_name'] . ' - ' . $item['size_name'],
                            0,
                            50
                        ),
                    ];
                }

                $snapParams = [
                    'transaction_details' => [
                        'order_id' => $result['invoice'],
                        'gross_amount' => (int) $result['total'],
                    ],
                    'item_details' => $snapItems,
                    'customer_details' => [
                        'first_name' => Auth::user()->name ?? 'Pelanggan',
                    ],
                ];

                $snapToken = Snap::getSnapToken($snapParams);

                $result['payment']->update([
                    'snap_token' => $snapToken,
                ]);

            } catch (\Throwable $e) {
                DB::transaction(function () use ($result, $e) {
                    $order = Order::with('orderDetails')
                        ->lockForUpdate()
                        ->find($result['order']->id);

                    if ($order && $order->status === 'pending') {
                        $this->restoreReservedStock(
                            $order,
                            'Pengembalian stok karena pembuatan token gagal'
                        );

                        $order->update(['status' => 'failed']);

                        $order->payment()->update([
                            'payment_status' => 'failed',
                        ]);
                    }

                    Log::error('Midtrans Snap error', [
                        'order' => $result['invoice'],
                        'error' => $e->getMessage(),
                    ]);
                });

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat pembayaran QRIS.',
                ], 502);
            }

            return response()->json([
                'success' => true,
                'message' => 'Silakan lanjutkan pembayaran QRIS.',
                'order_id' => $result['order']->id,
                'kode' => $result['invoice'],
                'snap_token' => $snapToken,
                'total' => $result['total'],
                'receipt_url' => route(
                    'kasir.transaksi.struk',
                    $result['order']->id
                ),
                'redirect_url' => route('kasir.riwayat'),
            ], 201);

        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);

        } catch (\Throwable $e) {
            Log::error('Transaksi gagal', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal diproses.',
            ], 500);
        }
    }

    /**
     * Mengurangi stok produk.
     */
    private function decreaseStock(
        Order $order,
        array $items,
        string $type
    ): void {
        foreach ($items as $item) {
            $size = ProductSize::lockForUpdate()
                ->findOrFail($item['size']->id);

            $before = (int) $size->stock;
            $quantity = (int) $item['quantity'];

            if ($before < $quantity) {
                throw new \RuntimeException(
                    "Stok {$size->name} tidak mencukupi."
                );
            }

            $after = $before - $quantity;

            $size->update(['stock' => $after]);

            StockHistory::create([
                'product_id' => $item['product_id'],
                'product_size_id' => $size->id,
                'user_id' => $order->user_id,
                'type' => $type,
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'description' => 'Transaksi ' . $order->invoice_number,
            ]);
        }
    }

    /**
     * Mengembalikan stok transaksi QRIS gagal.
     */
    private function restoreReservedStock(
        Order $order,
        string $description
    ): void {
        foreach ($order->orderDetails as $detail) {
            $size = ProductSize::lockForUpdate()
                ->findOrFail($detail->product_size_id);

            $before = (int) $size->stock;
            $quantity = (int) $detail->quantity;
            $after = $before + $quantity;

            $size->update(['stock' => $after]);

            StockHistory::create([
                'product_id' => $detail->product_id,
                'product_size_id' => $size->id,
                'user_id' => $order->user_id,
                'type' => 'masuk',
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'description' => $description . ' - ' . $order->invoice_number,
            ]);
        }
    }

    /**
     * Notifikasi pembayaran Midtrans.
     */
    public function notification(Request $request): JsonResponse
    {
        $payload = $request->all();

        try {
            $orderId = $payload['order_id'] ?? null;
            $statusCode = $payload['status_code'] ?? null;
            $grossAmount = $payload['gross_amount'] ?? null;
            $signature = $payload['signature_key'] ?? null;

            if (
                !$orderId ||
                !$statusCode ||
                $grossAmount === null ||
                !$signature
            ) {
                return response()->json([
                    'message' => 'Notifikasi tidak lengkap.',
                ], 400);
            }

            $signatureSecretKey = config('services.midtrans.signature_key');

            if (!$signatureSecretKey) {
                Log::error(
                    'Midtrans Signature Secret Key belum dikonfigurasi.'
                );

                return response()->json([
                    'message' => 'Konfigurasi Signature Secret Key belum tersedia.',
                ], 500);
            }

            $expected = hash(
                'sha512',
                $orderId . $statusCode . $grossAmount . $signatureSecretKey
            );

            if (!hash_equals($expected, $signature)) {
                Log::warning('Midtrans signature tidak valid.', [
                    'order_id' => $orderId,
                ]);

                return response()->json([
                    'message' => 'Signature tidak valid.',
                ], 403);
            }

            DB::transaction(function () use (
                $payload,
                $orderId,
                $grossAmount,
                $statusCode
            ) {
                $order = Order::with('orderDetails')
                    ->where('invoice_number', $orderId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $payment = Payment::where('order_id', $order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    (int) round((float) $grossAmount) !==
                    (int) round((float) $order->total_price)
                ) {
                    throw new \RuntimeException(
                        'Nominal pembayaran tidak sesuai.'
                    );
                }

                $status = $payload['transaction_status'] ?? '';
                $fraud = $payload['fraud_status'] ?? null;

                $success = (string) $statusCode === '200'
                    && (
                        $status === 'settlement'
                        || (
                            $status === 'capture'
                            && $fraud === 'accept'
                        )
                    );

                if ($success) {
                    if ($order->status === 'pending') {
                        $order->update([
                            'status' => 'paid',
                            'amount_paid' => $order->total_price,
                            'change_amount' => 0,
                        ]);

                        $payment->update([
                            'payment_status' => 'success',
                            'transaction_id' => $payload['transaction_id']
                                ?? $payment->transaction_id,
                            'paid_at' => now(),
                        ]);
                    }

                    return;
                }

                if (in_array($status, ['deny', 'cancel', 'expire'], true)) {
                    if ($order->status === 'pending') {
                        $this->restoreReservedStock(
                            $order,
                            'Pengembalian stok QRIS ' . $status
                        );

                        $newStatus = $status === 'expire'
                            ? 'expired'
                            : 'failed';

                        $order->update([
                            'status' => $newStatus,
                        ]);

                        $payment->update([
                            'payment_status' => $newStatus,
                        ]);
                    }

                    return;
                }

                if ($status === 'pending' && $order->status === 'pending') {
                    $payment->update([
                        'payment_status' => 'pending',
                    ]);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Notifikasi berhasil diproses.',
            ]);

        } catch (\Throwable $e) {
            Log::error('Midtrans notification error', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);

            return response()->json([
                'message' => 'Notifikasi gagal diproses.',
            ], 500);
        }
    }
}
