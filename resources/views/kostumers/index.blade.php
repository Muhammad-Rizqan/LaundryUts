@extends('layouts.app')
@section('title', 'Daftar Kostumer')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold">Daftar Kostumer</h1>
    <a href="{{ route('kostumers.create') }}" class="btn btn-primary shadow-sm">+ Tambah Kostumer</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kostumers as $kostumer)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kostumer->nama }}</td>
                        <td>{{ $kostumer->telepon }}</td>
                        <td>{{ $kostumer->alamat ?? '-' }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('kostumers.edit', $kostumer) }}" class="btn btn-outline-primary">Edit</a>
                                <form action="{{ route('kostumers.destroy', $kostumer) }}" method="POST" id="delete-{{ $kostumer->id }}" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDelete('delete-{{ $kostumer->id }}')" class="btn btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">Belum ada kostumer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection