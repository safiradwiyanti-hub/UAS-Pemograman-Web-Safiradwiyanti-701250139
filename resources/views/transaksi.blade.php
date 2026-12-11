@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                Input Transaksi Baru
            </div>
            <div class="card-body">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Judul Transaksi</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Beli Buku Kuliah" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Transaksi</label>
                        <select name="jenis" class="form-select" required>
                            <option value="pengeluaran">Pengeluaran (-)</option>
                            <option value="pemasukan">Pemasukan (+)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Makanan">Makanan & Minuman</option>
                            <option value="Transportasi">Transportasi</option>
                            <option value="Pendidikan">Pendidikan / Kuliah</option>
                            <option value="Tagihan">Tagihan / Kuota</option>
                            <option value="Hiburan">Hiburan / Nongkrong</option>
                            <option value="Gaji/Saku">Gaji / Uang Saku</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nominal (Rp)</label>
                        <input type="number" name="nominal" class="form-control" min="1000" placeholder="Contoh: 25000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Transaksi</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">
                Daftar Semua Transaksi
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>Kategori & Prioritas</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $item)
                        <tr>
                            <td>{{ $item['tanggal'] }}</td>
                            <td>{{ $item['judul'] }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $item['kategori'] }}</span><br>
                                <small class="text-muted">{{ $item['prioritas'] ?? 'Umum' }}</small>
                            </td>
                            <td class="fw-bold {{ $item['jenis'] == 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                            </td>
                            <td>
                                <form action="{{ route('transaksi.destroy', $item['id']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection