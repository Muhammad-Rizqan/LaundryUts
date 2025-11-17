@extends('layouts.app')
@section('title', 'Edit Order')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-white text-center py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px 16px 0 0;">
                <h4 class="mb-0">Edit Order</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('order.update', $order) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kostumer</label>
                        <select name="kostumer_id" class="form-select @error('kostumer_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kostumer --</option>
                            @foreach($kostumers as $kostumer)
                            <option value="{{ $kostumer->id }}" {{ old('kostumer_id', $order->kostumer_id) == $kostumer->id ? 'selected' : '' }}>
                                {{ $kostumer->nama }} ({{ $kostumer->telepon }})
                            </option>
                            @endforeach
                        </select>
                        @error('kostumer_id') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Berat (kg)</label>
                        <input type="number" step="0.1" name="berat" class="form-control @error('berat') is-invalid @enderror" value="{{ old('berat', $order->berat) }}" required>
                        @error('berat') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="baru" {{ old('status', $order->status) == 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="diproses" {{ old('status', $order->status) == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ old('status', $order->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="diambil" {{ old('status', $order->status) == 'diambil' ? 'selected' : '' }}>Diambil</option>
                        </select>
                        @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Penjemputan</label>
                        <input type="date" name="tanggal_penjemputan" class="form-control" value="{{ old('tanggal_penjemputan', $order->tanggal_penjemputan) }}">
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('order.index') }}" class="btn btn-secondary me-md-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection