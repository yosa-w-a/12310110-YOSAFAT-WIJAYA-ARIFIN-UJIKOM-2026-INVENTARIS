@extends('layouts.app')

@section('title', 'Edit Profil Akun')

@section('content')
<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Pengaturan Akun Saya</h5>
            </div>
            <div class="card-body">

                <form action="{{ route('staff.users.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Role Akun</label>
                        <input type="text" class="form-control bg-light" value="{{ ucfirst($user->role) }}" readonly>
                        <small class="text-muted">Hubungi Administrator jika ingin mengubah role Anda.</small>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold text-danger mb-3"><i class="bi bi-shield-lock"></i> Keamanan (Ganti Password)</h6>
                    
                    <div class="mb-4">
                        <label for="new_password" class="form-label">Password Baru (Opsional)</label>
                        <input type="password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" name="new_password" placeholder="Kosongkan jika tidak ingin mengubah password">
                        <small class="text-muted">Minimal 6 karakter. Password akan diubah hanya jika diisi.</small>
                        @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        {{-- <a href="{{ route('staff.users.export') }}" class="btn btn-info" title="Export data akun ke Excel"><i class="bi bi-file-earmark-excel"></i> Export</a> --}}
                        <a href="{{ route('staff.lendings.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning px-4">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
