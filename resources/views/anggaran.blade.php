@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">
                Simulasi & Cek Anggaran
            </div>
            <div class="card-body">
                <form action="{{ route('anggaran.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kategori Anggaran</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Makanan">Makanan</option>
                            <option value="Transportasi">Transportasi</option>
                            <option value="Hiburan">Hiburan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Batas Maksimal Budget (Rp)</label>
                        <input type="number" name="batas_maksimal" class="form-control" placeholder="Contoh: 500000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sudah Terpakai (Rp)</label>
                        <input type="number" name="terpakai" class="form-control" placeholder="Contoh: 420000" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Analisis Anggaran</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">
                Hasil Evaluasi Anggaran Bulanan
            </div>
            <div class="card-body">
                @forelse($anggaran as $item)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0 fw-bold">{{ $item['kategori'] }}</h5>
                            <span class="badge bg-{{ $item['badge'] }}">{{ $item['status'] }} ({{ $item['persentase'] }}%)</span>
                        </div>
                        <p class="mb-1 text-muted">
                            Terpakai: <strong>Rp {{ number_format($item['terpakai'], 0, ',', '.') }}</strong> dari batas <strong>Rp {{ number_format($item['batas'], 0, ',', '.') }}</strong>
                        </p>
                        <small class="text-primary">💡 Tips: {{ $item['tips'] }}</small>
                    </div>
                @empty
                    <p class="text-muted text-center my-4">Silakan masukkan target anggaran di sebelah kiri untuk melihat analisis.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection