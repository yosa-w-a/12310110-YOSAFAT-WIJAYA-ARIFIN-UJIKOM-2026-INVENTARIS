@extends('layouts.app')

@section('title', 'Ketersediaan Items')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Informasi Ketersediaan Barang</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Kategori</th>
                        <th>Nama Barang</th>
                        <th class="text-center">Total Fisik</th>
                        <th class="text-center text-success">Available (Bisa Dipinjam)</th>
                        <th class="text-center text-primary">Sedang Dipinjam</th>
                        <th class="text-center text-danger">Rusak (Repair)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->category->name ?? '-' }}</td>
                        <td>{{ $item->name }}</td>
                        <td class="text-center fw-bold">{{ $item->total }}</td>
                        
                        <td class="text-center fw-bold text-success">
                            {{ $item->available }}
                        </td>
                        
                        <td class="text-center text-primary">
                            {{ $item->lending_total }}
                        </td>

                        <td class="text-center text-danger">
                            {{ $item->repair }}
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