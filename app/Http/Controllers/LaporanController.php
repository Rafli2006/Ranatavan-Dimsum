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

    // Menghitung pendapatan Cash (tunai) dari seluruh data yang sesuai filter
    private function totalPendapatanCash($query)
    {
        return (float) (clone $query)
            ->whereHas('payment', function ($payment) {
                $payment->whereRaw('LOWER(TRIM(payment_method)) IN (?, ?)', ['cash', 'tunai']);
            })
            ->sum('total_price');
    }

    // Menghitung pendapatan QRIS dari seluruh data yang sesuai filter
    private function totalPendapatanQris($query)
    {
        return (float) (clone $query)
            ->whereHas('payment', function ($payment) {
                $payment->where(function ($sub) {
                    $sub->whereRaw(
                        'LOWER(TRIM(payment_method)) IN (?, ?, ?, ?, ?, ?, ?)',
                        ['qris', 'qr_code', 'gopay', 'shopeepay', 'dana', 'ovo', 'midtrans']
                    )->orWhereRaw('LOWER(payment_method) LIKE ?', ['%qris%']);
                });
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

        // Total pendapatan keseluruhan (lintas halaman pagination)
        $totalPendapatan = (float) (clone $query)->sum('total_price');

        // Jumlah transaksi berhasil
        $jumlahTransaksi = (int) (clone $query)->count();

        // Pendapatan Cash & QRIS keseluruhan (lintas halaman pagination)
        $totalCash = $this->totalPendapatanCash($query);
        $totalQris = $this->totalPendapatanQris($query);
        $totalTransfer = $totalQris;

        // Riwayat transaksi per halaman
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
            'totalQris',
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

        $totalPendapatan = (float) $orders->sum('total_price');
        $jumlahTransaksi = (int) $orders->count();

        $totalCash = $this->totalPendapatanCash($query);
        $totalQris = $this->totalPendapatanQris($query);
        $totalTransfer = $totalQris;

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'orders',
            'totalPendapatan',
            'jumlahTransaksi',
            'tanggalMulai',
            'tanggalAkhir',
            'totalCash',
            'totalQris',
            'totalTransfer'
        ));

        return $pdf->setPaper('a4', 'landscape')
            ->download('laporan-penjualan-ranatavan.pdf');
    }
}