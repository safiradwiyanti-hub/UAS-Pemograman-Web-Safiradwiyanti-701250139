@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="fw-bold">Ringkasan Keuangan Pribadi</h3>
        <p class="text-muted">Pantau arus kas pemasukan dan pengeluaran Anda secara real-time.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-success border-4">
            <div class="card-body">
                <small class="text-muted">Total Pemasukan</small>
                <h4 class="fw-bold text-success mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-danger border-4">
            <div class="card-body">
                <small class="text-muted">Total Pengeluaran</small>
                <h4 class="fw-bold text-danger mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-primary border-4">
            <div class="card-body">
                <small class="text-muted">Sisa Saldo Saat Ini</small>
                <h4 class="fw-bold text-primary mt-1">Rp {{ number_format($saldo, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-{{ $warnaStatus }} shadow-sm mb-4">
    <h5 class="alert-heading fw-bold">Status Keuangan: {{ $statusKeuangan }}</h5>
    <p class="mb-0">{{ $saran }}</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span>Riwayat Transaksi Terakhir</span>
        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-primary">+ Tambah Transaksi</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['tanggal'] }}</td>
                    <td>{{ $item['judul'] }}</td>
                    <td><span class="badge bg-secondary">{{ $item['kategori'] }}</span></td>
                    <td>
                        @if($item['jenis'] == 'pemasukan')
                            <span class="badge bg-success">Pemasukan</span>
                        @else
                            <span class="badge bg-danger">Pengeluaran</span>
                        @endif
                    </td>
                    <td class="fw-bold {{ $item['jenis'] == 'pemasukan' ? 'text-success' : 'text-danger' }}">
                        {{ $item['jenis'] == 'pemasukan' ? '+' : '-' }} Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection