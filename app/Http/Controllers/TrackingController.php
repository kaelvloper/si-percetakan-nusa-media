<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Menampilkan halaman pencarian resi pesanan publik.
     */
    public function index(Request $request): View
    {
        $nomorResi = trim($request->query('nomor_resi', ''));
        $order = null;
        $searched = false;

        if (!empty($nomorResi)) {
            $searched = true;
            $order = Order::with('product')
                ->where('nomor_resi', $nomorResi)
                ->first();
        }

        return view('cek-resi', compact('order', 'searched', 'nomorResi'));
    }

    /**
     * Memproses formulir pencarian resi pesanan.
     */
    public function search(Request $request): View
    {
        $request->validate([
            'nomor_resi' => ['required', 'string', 'max:50'],
        ], [
            'nomor_resi.required' => 'Silakan masukkan nomor resi pesanan Anda.',
            'nomor_resi.max'      => 'Nomor resi maksimal 50 karakter.',
        ]);

        $nomorResi = trim($request->input('nomor_resi'));
        $searched = true;

        $order = Order::with('product')
            ->where('nomor_resi', $nomorResi)
            ->first();

        return view('cek-resi', compact('order', 'searched', 'nomorResi'));
    }
}
