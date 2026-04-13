@extends('layouts.app')

@section('title', 'Kelola Items')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Data Master Items</h5>
        <div>
            <a href="{{ route('admin.items.export') }}" class="btn btn-success btn-sm me-2">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
            <a href="{{ route('admin.items.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Item
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Repair</th>
                        <th class="text-center">Lending</th>
                        <th width="10%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->category->name ?? '-' }}</td>
                        <td>{{ $item->name }}</td>
                        <td class="text-center">{{ $item->total }}</td>
                        <td class="text-center text-danger">{{ $item->repair }}</td>
                        <td class="text-center">
                            @if($item->lending_total > 0)
                                <a href="{{ route('admin.items.lending_details', $item->id) }}" class="badge bg-primary text-decoration-none">
                                    {{ $item->lending_total }} Dipinjam
                                </a>
                            @else
                                <span class="badge bg-secondary">0</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection