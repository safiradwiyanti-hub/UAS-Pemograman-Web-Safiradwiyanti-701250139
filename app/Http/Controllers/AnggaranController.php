<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    public function index()
    {
        $anggaran = session('anggaran', []);
        return view('anggaran', compact('anggaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string',
            'batas_maksimal' => 'required|numeric|min:10000',
            'terpakai' => 'required|numeric|min:0',
        ]);

        $batas = (int)$request->batas_maksimal;
        $terpakai = (int)$request->terpakai;
        $persentase = ($terpakai / $batas) * 100;

        // LOGIKA (if-elseif-else): Cek status pemakaian anggaran
        if ($persentase > 100) {
            $status = 'Over Budget (Melebihi Batas)';$badge = 'danger';
        } elseif ($persentase >= 80) {
            $status = 'Hampir Habis (>= 80\%)';$badge = 'warning';
        } else {
            $status = 'Aman Terkendali';$badge = 'success';
        }

        // LOGIKA (switch-case): Rekomendasi tindakan per kategori
        switch ($request->kategori) {
            case 'Makanan':
                $tips = 'Coba masak sendiri atau bawa bekal ke kampus.';
                break;
            case 'Hiburan':
                $tips = 'Cari hiburan gratis atau manfaatkan promo mahasiswa.';
                break;
            case 'Transportasi':
                $tips = 'Gunakan transportasi umum atau atur rute perjalanan.';
                break;
            default:
                $tips = 'Catat setiap struk belanja agar tetap terkontrol.';
                break;
        }

        $anggaran = session('anggaran', []);$anggaran[] = [
            'kategori' => $request->kategori,
            'batas' => $batas,
            'terpakai' => $terpakai,
            'sisa' => $batas -$terpakai,
            'persentase' => round($persentase, 1), 'status' =>$status,
            'badge' => $badge,
            'tips' => $tips,
        ];

        session(['anggaran' => $anggaran]);

        return redirect()->route('anggaran.index')->with('success', 'Target anggaran berhasil dianalisis!');
    }
}
