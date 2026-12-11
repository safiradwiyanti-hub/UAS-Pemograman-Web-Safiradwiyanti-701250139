<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = session('transaksi', []);
        return view('transaksi', compact('transaksi'));
    }

    public function store(Request $request)
    {
        // Validasi input dasar
        $request->validate([
            'judul' => 'required|string|max:100',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'nominal' => 'required|numeric|min:1000',
            'tanggal' => 'required|date',
        ]);

        $transaksi = session('transaksi', []);

        // LOGIKA 2 (switch-case): Menentukan keterangan prioritas berdasarkan kategori
        switch ($request->kategori) {
            case 'Makanan':
            case 'Transportasi':
                $prioritas = 'Kebutuhan Pokok';
                break;
            case 'Pendidikan':
            case 'Tagihan':
                $prioritas = 'Kewajiban Wajib';
                break;
            case 'Hiburan':
                $prioritas = 'Keinginan (Bisa Dihemat)';
                break;
            default:
                $prioritas = 'Pemasukan / Lainnya';
                break;
        }

        // LOGIKA 3 (if-else): Cek peringatan jika nominal transaksi sangat besar
        $pesan = "Transaksi berhasil ditambahkan!";
        if ($request->jenis == 'pengeluaran' && $request->nominal >= 500000) {$pesan = "Transaksi berhasil dicatat. Perhatian: Ini adalah pengeluaran besar (>= Rp 500.000)!";
        }

        // Tambahkan data baru ke array session
        $transaksi[] = [
            'id' => time(),
            'judul' => $request->judul,
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'prioritas' => $prioritas,
            'nominal' => (int) $request->nominal,
            'tanggal' => $request->tanggal,
        ];

        session(['transaksi' => $transaksi]);

        return redirect()->route('transaksi.index')->with('success', $pesan);
    }

    public function destroy($id)
    {
        $transaksi = session('transaksi', []);$dataBaru = [];

        // PERULANGAN (foreach) untuk memfilter data yang tidak dihapus
        foreach ($transaksi as$item) {
            if ($item['id'] !=$id) {
                $dataBaru[] =$item;
            }
        }

        session(['transaksi' => $dataBaru]);
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}