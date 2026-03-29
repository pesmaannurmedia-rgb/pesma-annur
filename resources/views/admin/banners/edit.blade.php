@extends('layouts.vertical', ['title' => 'Edit Banner'])

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="page-title mb-1">Edit Banner</h4>
            <p class="text-muted mb-0">Ubah konfigurasi, urutan, atau gambar banner.</p>
        </div>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary">
            <iconify-icon icon="solar:arrow-left-bold-duotone" class="align-middle me-1"></iconify-icon> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 mx-auto">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="title" class="form-label fw-medium">Judul Besar (Opsional)</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $banner->title) }}">
                        @error('title') <div class="text-danger mt-1 fs-12">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="subtitle" class="form-label fw-medium">Sub Judul (Opsional)</label>
                        <input type="text" name="subtitle" id="subtitle" class="form-control" value="{{ old('subtitle', $banner->subtitle) }}">
                        @error('subtitle') <div class="text-danger mt-1 fs-12">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="link" class="form-label fw-medium">Tautan Aksi / Link (Opsional)</label>
                        <input type="url" name="link" id="link" class="form-control" value="{{ old('link', $banner->link) }}">
                        @error('link') <div class="text-danger mt-1 fs-12">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium d-block">Ganti Gambar Banner (Opsional)</label>
                        @if($banner->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $banner->image) }}" class="rounded shadow-sm" style="max-height: 150px; width: auto; max-width: 100%;">
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <p class="text-muted mt-1 fs-12">Kosongkan jika tidak ingin mengubah tipe file dan gambar yg terekam.</p>
                        @error('image') <div class="text-danger mt-1 fs-12">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="order" class="form-label fw-medium">Urutan Menampilkan</label>
                            <input type="number" name="order" id="order" class="form-control" required value="{{ old('order', $banner->order) }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch pt-2">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-medium" for="is_active">Aktifkan Banner</label>
                        </div>
                    </div>

                    <div class="text-end border-top pt-4">
                        <button type="submit" class="btn btn-primary fw-medium px-4">
                            <iconify-icon icon="solar:diskette-bold-duotone" class="align-middle me-1"></iconify-icon> Perbarui Banner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
