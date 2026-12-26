<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda utama.
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Menampilkan halaman katalog layanan percetakan.
     */
    public function layanan()
    {
        $produk = \App\Models\Product::orderBy('nama_produk', 'asc')->get();
        return view('layanan', compact('produk'));
    }

    /**
     * Menampilkan halaman formulir pemesanan cetak.
     */
    public function mulaiPesan()
    {
        $produk = \App\Models\Product::orderBy('nama_produk', 'asc')->get();
        return view('simulasi-order', compact('produk'));
    }

    public function simulasiOrder()
    {
        return $this->mulaiPesan();
    }

    /**
     * Menampilkan halaman keunggulan Media Perkasa.
     */
    public function keunggulan()
    {
        return view('keunggulan');
    }

    /**
     * Menampilkan halaman info & lokasi workshop.
     */
    public function infoLokasi()
    {
        return view('info-lokasi');
    }
}

