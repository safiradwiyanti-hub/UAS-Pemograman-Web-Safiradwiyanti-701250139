<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data transaksi dari session (jika kosong, beri data awal sebagai contoh)
        $transaksi = session('transaksi', [
            ['id' => 1, 'judul' => 'Uang Saku Bulanan', 'jenis' => 'pemasukan', 'kategori' => 'Gaji/Saku', 'nominal' => 2000000, 'tanggal' => date('Y-m-d')],
            ['id' => 2, 'judul' => 'Makan Siang & Kopi', 'jenis' => 'pengeluaran', 'kategori' => 'Makanan', 'nominal' => 50000, 'tanggal' => date('Y-m-d')],
        ]);

        // Simpan data awal ke session jika belum ada
        if (!session()->has('transaksi')) {
            session(['transaksi' => $transaksi]);
        }

        $totalPemasukan = 0;
        $totalPengeluaran = 0;

        // PERULANGAN (foreach): Menghitung total pemasukan & pengeluaran
        foreach ($transaksi as$item) {
            if ($item['jenis'] == 'pemasukan') {
                $totalPemasukan +=$item['nominal'];
            } else {
                $totalPengeluaran +=$item['nominal'];
            }
        }

        $saldo = $totalPemasukan -$totalPengeluaran;

        // LOGIKA 1 (if-elseif-else): Evaluasi Kesehatan Keuangan
        if ($totalPemasukan == 0) {$statusKeuangan = "Belum Ada Pemasukan";
            $warnaStatus = "secondary";
            $saran = "Silakan catat pemasukan pertama Anda di menu Transaksi.";
        } elseif ($saldo >= ($totalPemasukan * 0.3)) {$statusKeuangan = "Sangat Sehat (Hemat)";
            $warnaStatus = "success";
            $saran = "Pertahankan! Tabungan Anda di atas 30% dari total pemasukan.";
        } elseif ($saldo > 0) {$statusKeuangan = "Cukup Aman (Waspada)";
            $warnaStatus = "warning";
            $saran = "Pengeluaran mulai mendekati batas pemasukan. Kurangi jajan!";
        } else {
            $statusKeuangan = "Defisit / Kritis";
            $warnaStatus = "danger";
            $saran = "Peringatan! Pengeluaran melebihi pemasukan Anda.";
        }

        return view('dashboard', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'statusKeuangan',
            'warnaStatus',
            'saran'
        ));
    }
}