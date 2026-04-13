@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl fw-bold text-gray-900 mb-2">Selamat Datang, {{ auth()->user()->name }}</h2>
    <p class="text-lg text-gray-600">Ringkasan inventaris untuk staff</p>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card border shadow-sm bg-white hover:shadow-md transition-none border-gray-200">
            <div class="card-body d-flex align-items-center p-4">
                <div class="p-3 rounded-xl bg-primary bg-opacity-10 text-primary" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1 fw-medium">Total Items</h6>
                    <h3 class="fw-bold text-gray-900 mb-0" id="stat-items">{{ $total_items }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border shadow-sm bg-white hover:shadow-md transition-none border-gray-200">
            <div class="card-body d-flex align-items-center p-4">
                <div class="p-3 rounded-xl bg-success bg-opacity-10 text-success" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-check-circle fs-4"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1 fw-medium">Tersedia</h6>
                    <h3 class="fw-bold text-gray-900 mb-0" id="stat-available">{{ $available_items }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border shadow-sm bg-white hover:shadow-md transition-none border-gray-200">
            <div class="card-body d-flex align-items-center p-4">
                <div class="p-3 rounded-xl bg-info bg-opacity-10 text-info" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-tags fs-4"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1 fw-medium">Kategori</h6>
                    <h3 class="fw-bold text-gray-900 mb-0" id="stat-categories">{{ $total_categories }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border shadow-sm bg-white hover:shadow-md transition-none border-gray-200">
            <div class="card-body d-flex align-items-center p-4">
                <div class="p-3 rounded-xl bg-warning bg-opacity-10 text-warning" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-arrow-left-right fs-4"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1 fw-medium">Pinjam Aktif</h6>
                    <h3 class="fw-bold text-gray-900 mb-0" id="stat-lendings">{{ $active_lendings }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Peminjaman Terbaru</h5>
            </div>
            <div class="card-body pt-0">
                @if($recent_lendings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Items</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_lendings as $lending)
                                <tr>
                                    <td>{{ $lending->name }}</td>
<td>{{ \Carbon\Carbon::parse($lending->loan_date)->format('d/m/Y') }}</td>
                                    <td>
                                        <small>
                                            @foreach($lending->items as $item)
                                                {{ $item->name }} ({{ $item->pivot->total_borrowed }})
                                                @if(!$loop->last), @endif
                                            @endforeach
                                        </small>
                                    </td>
                                    <td>
                                        @if($lending->return_date)
                                            <span class="badge bg-success">Returned</span>
                                        @else
                                            <span class="badge bg-warning">Active</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <p class="text-muted mt-3">Belum ada peminjaman</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0">
                <h6 class="card-title mb-0 fw-semibold">Quick Actions</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('staff.items.index') }}" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-box-seam me-2"></i>Lihat Items
                </a>
                <a href="{{ route('staff.lendings.index') }}" class="btn btn-outline-success w-100 mb-2">
                    <i class="bi bi-arrow-left-right me-2"></i>Kelola Peminjaman
                </a>
                <a href="{{ route('staff.users.edit') }}" class="btn btn-outline-info w-100">
                    <i class="bi bi-person me-2"></i>Edit Profil
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function fetchRealtimeStats() {
    fetch("{{ route('staff.dashboard.stats') }}")
        .then(response => response.json())
        .then(data => {
            document.getElementById('stat-items').innerText = data.total_items;
            document.getElementById('stat-available').innerText = data.available_items;
            document.getElementById('stat-categories').innerText = data.total_categories;
            document.getElementById('stat-lendings').innerText = data.active_lendings;
        })
        .catch(error => console.error("Error fetching stats:", error));
}

fetchRealtimeStats();
setInterval(fetchRealtimeStats, 5000);
</script>
@endpush
@endsection

