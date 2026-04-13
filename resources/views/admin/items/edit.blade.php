@extends('layouts.app')

@section('title', 'Edit Item')

@section('content')
    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Edit Item: {{ $item->name }}</h5>
                </div>
                <div class="card-body">

                    <form action="{{ route('admin.items.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                value="{{ old('name', $item->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="total" class="form-label">Total Item <span class="text-danger">*</span></label>
                            <input type="number" min="1" class="form-control @error('total') is-invalid @enderror"
                                id="total" name="total" value="{{ old('total', $item->total) }}" required>
                            @error('total')
                                <div class="invalid-feedback fw-bold">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 p-3 bg-light rounded border">
                            <label for="new_broke_item" class="form-label fw-bold text-danger">New Broke Item</label>
                            <div class="input-group has-validation">
                                <input type="number" min="0"
                                    class="form-control @error('new_broke_item') is-invalid @enderror" id="new_broke_item"
                                    name="new_broke_item" value="0">
                                <span class="input-group-text bg-white text-muted">
                                    Currently: {{ $item->repair }}
                                </span>
                                @error('new_broke_item')
                                    <div class="invalid-feedback fw-bold">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Isi angka jika ada tambahan barang yang rusak.</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.items.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-warning">Update Item</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
