<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Menampilkan halaman dasbor admin dengan statistik dinamis dan filter pencarian pesanan.
     */
    public function dashboard(Request $request): View
    {
        // 1. Hitung Statistik Dasbor Secara Dinamis
        $totalPesanan = Order::count();
        $menunggu = Order::whereIn('status', ['menunggu_pembayaran', 'menunggu_validasi_bayar'])->count();
        $sedangDiproses = Order::where('status', 'diproses')->count();
        $nilaiTransaksi = Order::whereIn('status', ['diproses', 'selesai', 'siap_diambil'])->sum('total_harga');

        // 2. Query Daftar Pesanan dengan Filter & Pencarian
        $query = Order::with('product')->latest();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nomor_resi', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->input('status') !== 'semua') {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->get();

        return view('admin.dashboard', compact(
            'orders',
            'totalPesanan',
            'menunggu',
            'sedangDiproses',
            'nilaiTransaksi'
        ));
    }

    /**
     * Alias metode index untuk dasbor admin.
     */
    public function index(Request $request): View
    {
        return $this->dashboard($request);
    }
}
