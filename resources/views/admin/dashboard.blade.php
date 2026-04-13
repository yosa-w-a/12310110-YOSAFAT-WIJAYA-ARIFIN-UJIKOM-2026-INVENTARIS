@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl fw-bold text-gray-900 mb-2">Selamat Datang, {{ auth()->user()->name }}</h2>
    <p class="text-lg text-gray-600">Ringkasan sistem inventaris secara real-time</p>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card border shadow-sm bg-white hover:shadow-md transition-none border-gray-200">
            <div class="card-body d-flex align-items-center p-4">
                <div class="p-3 rounded-xl bg-blue-50 text-blue-600" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1 fw-medium">Total Items</h6>
                    <h3 class="fw-bold text-gray-900 mb-0" id="stat-items">Loading...</h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border shadow-sm bg-white hover:shadow-md transition-none border-gray-200">
            <div class="card-body d-flex align-items-center p-4">
                <div class="p-3 rounded-xl bg-blue-50 text-blue-600" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-tags fs-4"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1 fw-medium">Categories</h6>
                    <h3 class="fw-bold text-gray-900 mb-0" id="stat-categories">Loading...</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border shadow-sm bg-white hover:shadow-md transition-none border-gray-200">
            <div class="card-body d-flex align-items-center p-4">
                <div class="p-3 rounded-xl bg-blue-50 text-blue-600" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-arrow-left-right fs-4"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1 fw-medium">Active Lendings</h6>
                    <h3 class="fw-bold text-gray-900 mb-0" id="stat-lendings">Loading...</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border shadow-sm bg-white hover:shadow-md transition-none border-gray-200">
            <div class="card-body d-flex align-items-center p-4">
                <div class="p-3 rounded-xl bg-blue-50 text-blue-600" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-1 fw-medium">Total Users</h6>
                    <h3 class="fw-bold text-gray-900 mb-0" id="stat-users">Loading...</h3>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Fungsi untuk mengambil data dari server
    function fetchRealtimeStats() {
        // Panggil route API yang sudah kita buat
        fetch("{{ route('admin.dashboard.stats') }}")
            .then(response => response.json())
            .then(data => {
                // Tembakkan datanya ke masing-masing Card
                document.getElementById('stat-items').innerText = data.total_items;
                document.getElementById('stat-categories').innerText = data.total_categories;
                document.getElementById('stat-lendings').innerText = data.active_lendings;
                document.getElementById('stat-users').innerText = data.total_users;
            })
            .catch(error => console.error("Error fetching stats:", error));
    }

    // Panggil fungsi sekali saat halaman pertama kali dimuat
    fetchRealtimeStats();

    // JURUS NINJA: Jalankan fungsi tersebut secara otomatis setiap 3 detik (3000 ms)
    setInterval(fetchRealtimeStats, 3000);
</script>
@endpush
@endsection