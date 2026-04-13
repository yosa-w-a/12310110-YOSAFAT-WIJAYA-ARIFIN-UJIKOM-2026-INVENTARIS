@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Data Peminjaman Barang</h5>
        <div>
            <a href="{{ route('staff.lendings.export') }}" class="btn btn-success btn-sm me-2"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
            <a href="{{ route('staff.lendings.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Tambah Pinjaman</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Items & Total</th>
                        <th>Nama Peminjam</th>
                        <th>Ket</th>
                        <th>Date</th>
                        <th>Returned</th>
                        <th>Edited By</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lendings as $lending)
                    <tr>
                        <td>
                            <ul class="mb-0 ps-3">
                                @foreach($lending->items as $item)
                                    <li>{{ $item->name }} (<b>{{ $item->pivot->total_borrowed }}</b>)</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $lending->name }}</td>
                        <td>{{ $lending->ket ?? '-' }}</td>
                        <td>
                            <small>
                                Pinjam: {{ \Carbon\Carbon::parse($lending->loan_date)->format('d M Y H:i') }} <br>
                                @if($lending->return_date)
                                    <span class="text-success">
                                        Kembali: {{ \Carbon\Carbon::parse($lending->return_date)->format('d M Y H:i') }}
                                    </span>
                                @endif
                            </small>
                        </td>
                        <td class="text-center">
                            @if($lending->return_date)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-warning text-dark">No</span>
                            @endif
                        </td>
                        <td>{{ $lending->editor->name ?? 'Sistem' }}</td>
                        <td class="text-center">
                            @if($lending->return_date)
                            <form action="{{ route('staff.lendings.destroy', $lending->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mb-1"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                            @endif

                            @if(!$lending->return_date)
                                <form action="{{ route('staff.lendings.return', $lending->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tandai barang sudah dikembalikan?');">
                                    @csrf @method('PUT')
                                    <button type="submit" class="btn btn-success btn-sm mb-1"><i class="bi bi-check-circle"></i> Returned</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada data peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection