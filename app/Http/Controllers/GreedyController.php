<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GreedyController extends Controller
{
    public function index()
    {
        return view('greedy.index');
    }

    public function hitung(Request $request)
    {
        $request->validate([
            'nominal' => 'required|integer|min:100'
        ]);

        $nominal = $request->nominal;

        $pecahan = [100000, 50000, 20000, 10000, 5000, 2000, 1000, 500, 200, 100];

        $hasil = [];
        $langkah = [];
        $sisa = $nominal;
        $totalPecahan = 0;

        foreach ($pecahan as $uang) {
            if ($sisa >= $uang) {
                $jumlah = intdiv($sisa, $uang);
                $sisa = $sisa % $uang;

                $hasil[] = [
                    'pecahan' => $uang,
                    'jumlah' => $jumlah
                ];

                $totalPecahan += $jumlah;

                $langkah[] = "Ambil Rp " . number_format($uang, 0, ',', '.') .
                    " sebanyak " . $jumlah .
                    " kali, sisa uang Rp " . number_format($sisa, 0, ',', '.');
            }
        }

        return view('greedy.index', compact(
            'nominal',
            'hasil',
            'langkah',
            'totalPecahan',
            'sisa'
        ));
    }
}