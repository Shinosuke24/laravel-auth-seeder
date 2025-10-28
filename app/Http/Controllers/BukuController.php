<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::orderBy('id', 'desc');

        // SOAL 3: Filter penulis
        if ($request->penulis && $request->penulis != 'all') {
            $query->where('penulis', $request->penulis);
        }

        // SOAL 5: Pencarian judul
        if ($request->cari) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        $data_buku = $query->get();

        // SOAL 2: 5 buku terbaru
        $buku_terbaru = Buku::orderBy('id', 'desc')->take(5)->get();

        // SOAL 4: Statistik
        $jumlah = $data_buku->count();
        $total_harga = $data_buku->sum('harga');
        $harga_max = $data_buku->max('harga');
        $harga_min = $data_buku->min('harga');

        // Daftar penulis untuk dropdown
        $penulis_list = Buku::select('penulis')->distinct()->pluck('penulis');

        return view('buku.index', compact(
            'data_buku',
            'buku_terbaru',
            'jumlah',
            'total_harga',
            'harga_max',
            'harga_min',
            'penulis_list'
        ));
    }
}
