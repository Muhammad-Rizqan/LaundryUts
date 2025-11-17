@extends('layouts.app')
@section('title', 'Daftar Order')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold">Daftar Order</h1>
    <a href="{{ route('order.create') }}" class="btn btn-primary shadow-sm">+ Tambah Order</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kostumer</th>
                        <th>Berat</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $order->kostumer->nama }}</strong><br><small class="text-muted">{{ $order->kostumer->telepon }}</small></td>
                        <td>{{ $order->berat }} kg</td>
                        <td class="fw-bold text-success">Rp {{ number_format($order->total_harga) }}</td>
                        <td>
                            <span class="status-badge
                                @if($order->status == 'baru') bg-primary text-white
                                @elseif($order->status == 'diproses') bg-warning text-dark
                                @elseif($order->status == 'selesai') bg-success text-white
                                @else bg-secondary text-white @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('order.edit', $order) }}" class="btn btn-outline-primary">Edit</a>
                                <form action="{{ route('order.destroy', $order) }}" method="POST" id="delete-order-{{ $order->id }}" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDelete('delete-order-{{ $order->id }}')" class="btn btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">Belum ada order.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection