<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    private function queryLaporan($tanggalMulai = null, $tanggalAkhir = null)
    {
        return Order::query()
            ->whereHas('payment', function ($query) {
                $query->where('payment_status', 'success');
            })
            ->when($tanggalMulai, function ($query) use ($tanggalMulai) {
                $query->whereDate('order_date', '>=', $tanggalMulai);
            })
            ->when($tanggalAkhir, function ($query) use ($tanggalAkhir) {
                $query->whereDate('order_date', '<=', $tanggalAkhir);
            });
    }

    // Menghitung pendapatan berdasarkan metode pembayaran
    private function totalMetodePembayaran($query, $metode)
    {
        return (clone $query)
            ->whereHas('payment', function ($payment) use ($metode) {
                $payment->whereRaw(
                    'LOWER(TRIM(payment_method)) = ?',
                    [$metode]
                );
            })
            ->sum('total_price');
    }

    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;

        $query = $this->queryLaporan($tanggalMulai, $tanggalAkhir);

        // Total pendapatan
        $totalPendapatan = (clone $query)->sum('total_price');

        // Jumlah transaksi berhasil
        $jumlahTransaksi = (clone $query)->count();

        // Pendapatan berdasarkan metode pembayaran
        $totalCash = $this->totalMetodePembayaran($query, 'cash');

        $totalTransfer = $this->totalMetodePembayaran($query, 'transfer');

        // Riwayat transaksi
        $orders = (clone $query)
            ->with(['user', 'payment'])
            ->latest('order_date')
            ->paginate(10)
            ->withQueryString();

        // Total produk terjual
        $totalProdukTerjual = OrderDetail::whereHas(
            'order',
            function ($query) use ($tanggalMulai, $tanggalAkhir) {
                $query->whereHas('payment', function ($payment) {
                    $payment->where('payment_status', 'success');
                })
                ->when($tanggalMulai, function ($q) use ($tanggalMulai) {
                    $q->whereDate('order_date', '>=', $tanggalMulai);
                })
                ->when($tanggalAkhir, function ($q) use ($tanggalAkhir) {
                    $q->whereDate('order_date', '<=', $tanggalAkhir);
                });
            }
        )->sum('quantity');

        // Produk terlaris
        $produkTerlaris = OrderDetail::selectRaw(
                'product_id, SUM(quantity) as total_terjual'
            )
            ->whereHas('order', function ($query) use ($tanggalMulai, $tanggalAkhir) {
                $query->whereHas('payment', function ($payment) {
                    $payment->where('payment_status', 'success');
                })
                ->when($tanggalMulai, function ($q) use ($tanggalMulai) {
                    $q->whereDate('order_date', '>=', $tanggalMulai);
                })
                ->when($tanggalAkhir, function ($q) use ($tanggalAkhir) {
                    $q->whereDate('order_date', '<=', $tanggalAkhir);
                });
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_terjual')
            ->first();

        return view('admin.laporan.index', compact(
            'totalPendapatan',
            'jumlahTransaksi',
            'totalProdukTerjual',
            'produkTerlaris',
            'orders',
            'tanggalMulai',
            'tanggalAkhir',
            'totalCash',
            'totalTransfer'
        ));
    }

    // Detail transaksi
    public function show($id)
    {
        $order = Order::with([
            'user',
            'payment',
            'orderDetails.product',
            'orderDetails.productSize'
        ])
        ->whereHas('payment', function ($query) {
            $query->where('payment_status', 'success');
        })
        ->findOrFail($id);

        return view('admin.laporan.detail', compact('order'));
    }

    // Cetak laporan PDF
    public function cetakPdf(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;

        $query = $this->queryLaporan($tanggalMulai, $tanggalAkhir);

        $orders = (clone $query)
            ->with(['user', 'payment', 'orderDetails.product'])
            ->latest('order_date')
            ->get();

        $totalPendapatan = $orders->sum('total_price');
        $jumlahTransaksi = $orders->count();

        $totalCash = $this->totalMetodePembayaran($query, 'cash');
        $totalTransfer = $this->totalMetodePembayaran($query, 'transfer');

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'orders',
            'totalPendapatan',
            'jumlahTransaksi',
            'tanggalMulai',
            'tanggalAkhir',
            'totalCash',
            'totalTransfer'
        ));

        return $pdf->setPaper('a4', 'landscape')
            ->download('laporan-penjualan-ranatavan.pdf');
    }
}
