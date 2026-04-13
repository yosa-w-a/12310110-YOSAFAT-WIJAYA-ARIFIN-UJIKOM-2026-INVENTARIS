@extends('layouts.app')
@section('title', 'Tambah Peminjaman')
@section('content')
<div class="card border-0 shadow-sm col-md-8">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold">Tambah Peminjaman</h5></div>
    <div class="card-body">
        
        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first('error') ?? 'Pastikan semua form diisi dengan benar!' }}
            </div>
        @endif

        <form action="{{ route('staff.lendings.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label>Nama Peminjam <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
                <label>Keterangan (Opsional)</label>
                <textarea class="form-control" name="ket" rows="2"></textarea>
            </div>

            <hr>
            <h6 class="fw-bold">Barang yang Dipinjam</h6>
            
            <div id="dynamic-items-container">
                <div class="row item-row mb-2">
                    <div class="col-md-7">
                        <select name="items[]" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Barang --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }} (Available: {{ $item->available }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="totals[]" class="form-control" placeholder="Total" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100 remove-row" title="Hapus Baris">X</button>
                    </div>
                </div>
            </div>

            <div class="mb-4 mt-2">
                <button type="button" class="btn btn-secondary btn-sm" id="btn-more">+ More Item</button>
            </div>

            <button type="submit" class="btn btn-primary w-100">Simpan Peminjaman</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('btn-more').addEventListener('click', function() {
        let container = document.getElementById('dynamic-items-container');
        let firstRow = container.querySelector('.item-row');
        let newRow = firstRow.cloneNode(true);
        
        // Reset nilai input pada baris baru
        newRow.querySelector('input[type="number"]').value = '';
        newRow.querySelector('select').selectedIndex = 0;
        
        container.appendChild(newRow);
    });

    // Event delegasi untuk tombol X agar baris bisa dihapus
    document.getElementById('dynamic-items-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            if (document.querySelectorAll('.item-row').length > 1) {
                e.target.closest('.item-row').remove();
            } else {
                alert('Minimal harus ada 1 barang yang dipinjam!');
            }
        }
    });
</script>
@endpush
@endsection