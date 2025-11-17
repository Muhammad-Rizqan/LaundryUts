@extends('layouts.app')
@section('title', 'Tambah Order')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header text-white text-center py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px 16px 0 0;">
                <h4 class="mb-0">Tambah Order Baru</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('order.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Kostumer Lama atau Input Baru -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Pilih Kostumer</label>
                        <div class="row">
                            <div class="col-md-6">
                                <select id="kostumer_lama" class="form-select @error('kostumer_id') is-invalid @enderror" onchange="toggleKostumerForm()">
                                    <option value="">-- Pilih Kostumer Lama --</option>
                                    @foreach($kostumers as $kostumer)
                                    <option value="{{ $kostumer->id }}" {{ old('kostumer_id') == $kostumer->id ? 'selected' : '' }}>
                                        {{ $kostumer->nama }} ({{ $kostumer->telepon }})
                                    </option>
                                    @endforeach
                                </select>
                                @error('kostumer_id') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="kostumer_baru_check" onchange="toggleKostumerForm()">
                                    <label class="form-check-label" for="kostumer_baru_check">
                                        Kostumer Baru
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Input Kostumer Baru (Awalnya Disembunyikan) -->
                    <div id="form_kostumer_baru" style="display: none;">
                        <hr>
                        <h5 class="mb-3 text-primary">Input Kostumer Baru</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" name="nama_baru" class="form-control @error('nama_baru') is-invalid @enderror" value="{{ old('nama_baru') }}">
                                @error('nama_baru') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Telepon</label>
                                <input type="text" name="telepon_baru" class="form-control @error('telepon_baru') is-invalid @enderror" value="{{ old('telepon_baru') }}">
                                @error('telepon_baru') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Alamat</label>
                                <input type="text" name="alamat_baru" class="form-control @error('alamat_baru') is-invalid @enderror" value="{{ old('alamat_baru') }}">
                                @error('alamat_baru') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Input Order -->
                    <hr class="my-4">
                    <h5 class="mb-3 text-primary">Detail Order</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Berat (kg)</label>
                            <input type="number" step="0.1" name="berat" class="form-control @error('berat') is-invalid @enderror" value="{{ old('berat') }}" required>
                            @error('berat') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Penjemputan</label>
                            <input type="date" name="tanggal_penjemputan" class="form-control" value="{{ old('tanggal_penjemputan') }}">
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('order.index') }}" class="btn btn-secondary me-md-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleKostumerForm() {
    const kostumerLama = document.getElementById('kostumer_lama');
    const kostumerBaruCheck = document.getElementById('kostumer_baru_check');
    const formKostumerBaru = document.getElementById('form_kostumer_baru');

    if (kostumerBaruCheck.checked) {
        formKostumerBaru.style.display = 'block';
        kostumerLama.disabled = true;
        kostumerLama.value = '';
        // Kosongkan validasi
        document.querySelectorAll('#form_kostumer_baru input').forEach(input => input.required = true);
    } else {
        formKostumerBaru.style.display = 'none';
        kostumerLama.disabled = false;
        document.querySelectorAll('#form_kostumer_baru input').forEach(input => input.required = false);
    }
}

// Jalankan saat halaman load (jika ada old input)
document.addEventListener('DOMContentLoaded', function() {
    const hasNewKostumer = '{{ old("nama_baru") }}' || '{{ old("telepon_baru") }}';
    if (hasNewKostumer) {
        document.getElementById('kostumer_baru_check').checked = true;
        toggleKostumerForm();
    }
});
</script>
@endsection