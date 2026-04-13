@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Edit Kategori: {{ $category->name }}</h5>
            </div>
            <div class="card-body">

                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT') <div class="mb-3">
                        <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="division_pj" class="form-label">Divisi Penanggung Jawab <span class="text-danger">*</span></label>
                        <select class="form-select @error('division_pj') is-invalid @enderror" id="division_pj" name="division_pj" required>
                            <option value="IT Support" {{ old('division_pj', $category->division_pj) == 'IT Support' ? 'selected' : '' }}>IT Support</option>
                            <option value="General Affair" {{ old('division_pj', $category->division_pj) == 'General Affair' ? 'selected' : '' }}>General Affair</option>
                            <option value="Lab Komputer" {{ old('division_pj', $category->division_pj) == 'Lab Komputer' ? 'selected' : '' }}>Lab Komputer</option>
                        </select>
                        @error('division_pj')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning">Update Kategori</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection