<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    /**
     * Menampilkan halaman dasbor member dengan riwayat pesanan milik pengguna yang sedang login.
     */
    public function dashboard(): View
    {
        $user = Auth::user();

        $orders = Order::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('member.dashboard', compact('user', 'orders'));
    }

    /**
     * Menampilkan halaman rincian faktur/invoice pesanan member.
     */
    public function orderDetail(int $id): View
    {
        $order = Order::with('product')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('member.order-detail', compact('order'));
    }

    /**
     * Menangani pengunggahan bukti pembayaran / struk transfer manual.
     */
    public function uploadBuktiBayar(Request $request, int $id): RedirectResponse
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ], [
            'bukti_transfer.required' => 'Silakan pilih berkas bukti transfer terlebih dahulu.',
            'bukti_transfer.file'     => 'Bukti transfer harus berupa file berkas yang valid.',
            'bukti_transfer.mimes'    => 'Format bukti transfer harus JPG, PNG, atau PDF.',
            'bukti_transfer.max'      => 'Ukuran bukti transfer maksimal 10MB.',
        ]);

        $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        $order->update([
            'bukti_transfer' => $path,
            'status'         => 'menunggu_validasi_bayar',
        ]);

        return redirect()->route('member.order.detail', $order->id)
            ->with('success', 'Bukti transfer berhasil diunggah! Kasir CV Media Perkasa akan segera memverifikasi mutasi bank Anda.');
    }

    /**
     * Menangani persetujuan draf desain (ACC) oleh pelanggan.
     */
    public function accDesain(Request $request, int $id): RedirectResponse
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (empty($order->draf_desain)) {
            return redirect()->route('member.order.detail', $order->id)
                ->with('error', 'Belum ada draf desain yang diunggah oleh admin untuk disetujui.');
        }

        $order->update([
            'status' => 'diproses',
        ]);

        return redirect()->route('member.order.detail', $order->id)
            ->with('success', 'Draf desain telah Anda setujui (ACC)! Pesanan Anda kini masuk ke antrean cetak workshop.');
    }

    /**
     * Menampilkan halaman pengaturan profil pelanggan member.
     */
    public function profile(): View
    {
        $user = Auth::user();

        return view('member.profile', compact('user'));
    }

    /**
     * Memperbarui data diri, kontak, alamat pengiriman, atau kata sandi akun member.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Tangani Pembaruan Kata Sandi jika form keamanan dikirimkan
        if ($request->input('action_type') === 'password' || $request->filled('new_password')) {
            $request->validate([
                'current_password'          => ['required', 'string'],
                'new_password'              => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'current_password.required' => 'Kata sandi saat ini wajib diisi.',
                'new_password.required'     => 'Kata sandi baru wajib diisi.',
                'new_password.min'          => 'Kata sandi baru minimal 8 karakter.',
                'new_password.confirmed'    => 'Konfirmasi kata sandi baru tidak cocok.',
            ]);

            if (!Hash::check($request->input('current_password'), $user->password)) {
                return back()->withErrors([
                    'current_password' => 'Kata sandi saat ini yang Anda masukkan salah.',
                ]);
            }

            $user->update([
                'password' => Hash::make($request->input('new_password')),
            ]);

            return redirect()->route('member.profile')
                ->with('success', 'Kata sandi akun Anda berhasil diperbarui.');
        }

        // 2. Tangani Pembaruan Data Diri, Foto Profil, & Alamat Pengiriman
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'no_wa'  => ['nullable', 'string', 'max:25'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max'      => 'Nama lengkap maksimal 255 karakter.',
            'no_wa.max'     => 'Nomor WhatsApp maksimal 25 karakter.',
            'alamat.max'    => 'Alamat maksimal 1000 karakter.',
            'avatar.image'  => 'Berkas foto profil harus berupa gambar.',
            'avatar.mimes'  => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max'    => 'Ukuran foto profil maksimal 2MB.',
        ]);

        $updateData = [
            'name'   => $validated['name'],
            'no_wa'  => $validated['no_wa'],
            'alamat' => $validated['alamat'],
        ];

        // Jika ada unggahan foto profil baru
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $updateData['avatar'] = $avatarPath;
        }

        $user->update($updateData);

        return redirect()->route('member.profile')
            ->with('success', 'Data profil dan foto profil Anda berhasil diperbarui.');
    }

    /**
     * Menghapus foto profil kustom member dan mengembalikannya ke avatar default inisial.
     */
    public function deleteAvatar(): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->update(['avatar' => null]);

        return redirect()->route('member.profile')
            ->with('success', 'Foto profil berhasil dihapus.');
    }
}
