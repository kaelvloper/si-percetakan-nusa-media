<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan halaman rincian lengkap pesanan untuk dikelola oleh Admin.
     */
    public function show(int $id): View
    {
        $order = Order::with(['product', 'user'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Memverifikasi pembayaran manual (ACC Pembayaran atau Tolak Pembayaran).
     */
    public function verifikasiPembayaran(Request $request, int $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'aksi' => 'required|in:acc,tolak',
        ]);

        if ($request->input('aksi') === 'acc') {
            $order->update([
                'status' => 'diproses',
            ]);

            return redirect()->route('admin.orders.show', $order->id)
                ->with('success', "Pembayaran untuk pesanan #{$order->nomor_resi} berhasil di-ACC! Status pesanan kini 'diproses'.");
        }

        $order->update([
            'status' => 'menunggu_pembayaran',
        ]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', "Pembayaran untuk pesanan #{$order->nomor_resi} ditolak. Status pesanan dikembalikan ke 'menunggu_pembayaran'.");
    }

    /**
     * Menandai lunas dan memverifikasi pembayaran pesanan Tamu (Guest) yang dikonfirmasi via WhatsApp.
     */
    public function accWa(int $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $statusBaru = in_array($order->status, ['menunggu_pembayaran', 'menunggu']) ? 'diproses' : $order->status;

        $order->update([
            'bukti_transfer' => 'terverifikasi_wa',
            'status'         => $statusBaru,
        ]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', "Pembayaran pesanan #{$order->nomor_resi} berhasil diverifikasi via WhatsApp (Lunas). Status pesanan kini '{$statusBaru}'.");
    }

    /**
     * Mengunggah draf desain dari tim desainer workshop untuk ditinjau oleh pelanggan di portal member.
     */
    public function uploadDrafDesain(Request $request, int $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'draf_desain' => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ], [
            'draf_desain.required' => 'Silakan pilih berkas draf desain yang akan diunggah.',
            'draf_desain.file'     => 'Berkas draf desain harus berupa file yang valid.',
            'draf_desain.mimes'    => 'Format draf desain harus JPG, JPEG, PNG, atau PDF.',
            'draf_desain.max'      => 'Ukuran draf desain maksimal 20MB.',
        ]);

        $path = $request->file('draf_desain')->store('draf_desain', 'public');

        // Jika pesanan belum diproses/selesai, alihkan ke status menunggu_acc_desain
        $statusBaru = in_array($order->status, ['diproses', 'proses_cetak', 'siap_diambil', 'selesai'])
            ? $order->status
            : 'menunggu_acc_desain';

        $order->update([
            'draf_desain' => $path,
            'status'      => $statusBaru,
        ]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Draf desain berhasil diunggah! Pelanggan kini dapat meninjau dan melakukan ACC desain di halaman invoice mereka.');
    }

    /**
     * Memperbarui status pengerjaan pesanan secara bertahap.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|in:menunggu_pembayaran,menunggu_validasi_bayar,menunggu_acc_desain,diproses,siap_diambil,selesai,dibatalkan',
        ], [
            'status.required' => 'Pilih status pesanan yang valid.',
            'status.in'       => 'Pilihan status pesanan tidak sesuai ketentuan sistem.',
        ]);

        $statusLama = $order->status;
        $statusBaru = $request->input('status');

        $order->update([
            'status' => $statusBaru,
        ]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', "Status pesanan #{$order->nomor_resi} berhasil diubah dari '{$statusLama}' menjadi '{$statusBaru}'.");
    }
}
