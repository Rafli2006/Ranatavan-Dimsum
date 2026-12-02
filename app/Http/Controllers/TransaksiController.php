<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    private function resolvePaymentColumn(): ?string
    {
        foreach (['metode_pembayaran', 'payment_method', 'metode'] as $col) {
            if (Schema::hasColumn('orders', $col)) {
                return $col;
            }
        }
        return null;
    }

    private function resolveTotalColumn(): ?string
    {
        foreach (['total_harga', 'total', 'grand_total', 'subtotal'] as $col) {
            if (Schema::hasColumn('orders', $col)) {
                return $col;
            }
        }
        return null;
    }

    private function resolvePaidColumn(): ?string
    {
        foreach (['uang_bayar', 'uang_diterima', 'paid_amount', 'bayar'] as $col) {
            if (Schema::hasColumn('orders', $col)) {
                return $col;
            }
        }
        return null;
    }

    private function resolveChangeColumn(): ?string
    {
        foreach (['kembalian', 'change_amount'] as $col) {
            if (Schema::hasColumn('orders', $col)) {
                return $col;
            }
        }
        return null;
    }

    private function resolveCodeColumn(): ?string
    {
        foreach (['kode_transaksi', 'order_code', 'kode_order', 'invoice_number'] as $col) {
            if (Schema::hasColumn('orders', $col)) {
                return $col;
            }
        }
        return null;
    }

    private function resolveDateValueForColumn(string $col): string
    {
        try {
            $dbName = DB::connection()->getDatabaseName();
            $colInfo = DB::selectOne(
                "SELECT DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'orders' AND COLUMN_NAME = ?",
                [$dbName, $col]
            );

            if ($colInfo && isset($colInfo->DATA_TYPE)) {
                $dataType = strtolower((string) $colInfo->DATA_TYPE);
                if ($dataType === 'date') {
                    return now()->toDateString();
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika gagal membaca metadata INFORMATION_SCHEMA
        }

        return now()->toDateTimeString();
    }

    private function resolveValidStatusValue(): ?string
    {
        if (!Schema::hasColumn('orders', 'status')) {
            return null;
        }

        try {
            $dbName = DB::connection()->getDatabaseName();
            $colInfo = DB::selectOne(
                "SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'status'",
                [$dbName]
            );

            if ($colInfo && isset($colInfo->COLUMN_TYPE)) {
                $columnType = (string) $colInfo->COLUMN_TYPE;

                if (str_starts_with(strtolower($columnType), 'enum(')) {
                    preg_match_all("/'((?:[^'\\\\]|\\\\.)*)'/", $columnType, $matches);
                    $allowed = $matches[1] ?? [];

                    foreach (['selesai', 'completed', 'paid', 'lunas', 'berhasil', 'success', 'confirmed'] as $kandidat) {
                        foreach ($allowed as $opt) {
                            if (strtolower($opt) === $kandidat) {
                                return $opt;
                            }
                        }
                    }

                    return $allowed[0] ?? null;
                }

                if (preg_match('/varchar\((\d+)\)/i', $columnType, $m)) {
                    $maxLen = (int) $m[1];
                    if ($maxLen < 7) {
                        return $maxLen >= 4 ? substr('selesai', 0, $maxLen) : null;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika gagal membaca metadata INFORMATION_SCHEMA
        }

        return 'selesai';
    }

    public function index(Request $request)
    {
        $query = Order::query()->latest();
        $paymentCol = $this->resolvePaymentColumn();

        $rawMetode = $request->input('metode', 'semua');
        if (is_array($rawMetode)) {
            $rawMetode = end($rawMetode) ?: 'semua';
        }
        $metodeFilter = strtolower(trim((string) $rawMetode));

        if (in_array($metodeFilter, ['cash', 'qris'], true) && $paymentCol) {
            $query->whereRaw("LOWER(COALESCE({$paymentCol}, '')) = ?", [$metodeFilter]);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $codeCol = $this->resolveCodeColumn();
            $query->where(function ($q) use ($cari, $codeCol) {
                $q->where('id', 'like', "%{$cari}%");
                if ($codeCol) {
                    $q->orWhere($codeCol, 'like', "%{$cari}%");
                }
            });
        }

        $riwayat = $query->get();

        return view('kasir.riwayat', [
            'riwayat' => $riwayat,
            'metodeAktif' => in_array($metodeFilter, ['cash', 'qris'], true) ? $metodeFilter : 'semua',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:cash,qris'],
            'total_belanja' => ['required', 'numeric', 'min:1'],
            'uang_diterima' => ['nullable', 'numeric', 'min:0'],
            'kembalian' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        $data = [];
        $userId = Auth::id() ?? $request->user()?->id;

        foreach (['user_id', 'kasir_id', 'cashier_id', 'created_by'] as $userCol) {
            if ($userId !== null && Schema::hasColumn('orders', $userCol)) {
                $data[$userCol] = $userId;
            }
        }

        foreach (['order_date', 'tanggal_transaksi', 'transaction_date'] as $dateCol) {
            if (Schema::hasColumn('orders', $dateCol)) {
                $data[$dateCol] = $this->resolveDateValueForColumn($dateCol);
            }
        }

        $codeCol = $this->resolveCodeColumn();
        $paymentCol = $this->resolvePaymentColumn();
        $totalCol = $this->resolveTotalColumn();
        $paidCol = $this->resolvePaidColumn();
        $changeCol = $this->resolveChangeColumn();

        $totalBelanja = (float) $validated['total_belanja'];
        $uangDiterima = $validated['metode_pembayaran'] === 'qris'
            ? $totalBelanja
            : (float) ($validated['uang_diterima'] ?? $totalBelanja);
        $kembalian = $validated['metode_pembayaran'] === 'qris'
            ? 0
            : (float) ($validated['kembalian'] ?? max(0, $uangDiterima - $totalBelanja));

        if ($codeCol) {
            $data[$codeCol] = 'TRX-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(3));
        }
        if ($paymentCol) {
            $data[$paymentCol] = $validated['metode_pembayaran'];
        }
        if ($totalCol) {
            $data[$totalCol] = $totalBelanja;
        }
        if ($paidCol) {
            $data[$paidCol] = $uangDiterima;
        }
        if ($changeCol) {
            $data[$changeCol] = $kembalian;
        }
        if (Schema::hasColumn('orders', 'subtotal') && !isset($data['subtotal'])) {
            $data['subtotal'] = $totalBelanja;
        }
        if (Schema::hasColumn('orders', 'discount') && !isset($data['discount'])) {
            $data['discount'] = 0;
        }
        if (Schema::hasColumn('orders', 'items_json')) {
            $data['items_json'] = json_encode($validated['items']);
        }

        $validStatus = $this->resolveValidStatusValue();
        if ($validStatus !== null) {
            $data['status'] = $validStatus;
        }

        $order = Order::create($data);

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'kode' => $codeCol ? ($order->{$codeCol} ?? null) : null,
            'redirect_url' => route('kasir.riwayat'),
        ], 201);
    }
}