@extends('layouts.vertical', ['title' => 'Edit Kegiatan'])

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="page-title mb-1">Edit Kegiatan</h4>
            <p class="text-muted mb-0">Ubah detail atau pembaruan tanggal acara kegiatan.</p>
        </div>
        <a href="{{ route('admin.activities.index') }}" class="btn btn-outline-secondary">
            <iconify-icon icon="solar:arrow-left-bold-duotone" class="align-middle me-1"></iconify-icon> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 mx-auto">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.activities.update', $activity->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="title" class="form-label fw-medium">Judul Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control" required value="{{ old('title', $activity->title) }}">
                        @error('title') <div class="text-danger mt-1 fs-12">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-xl-6">
                            <label for="date" class="form-label fw-medium">Tanggal Pelaksanaan</label>
                            <input type="date" name="date" id="date" class="form-control" value="{{ old('date', $activity->date ? \Carbon\Carbon::parse($activity->date)->format('Y-m-d') : '') }}">
                            @error('date') <div class="text-danger mt-1 fs-12">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-xl-6">
                            <label for="created_at" class="form-label fw-medium">Tanggal Publikasi (Opsional)</label>
                            <input type="datetime-local" name="created_at" id="created_at" class="form-control" value="{{ old('created_at', $activity->created_at ? $activity->created_at->format('Y-m-d\TH:i') : '') }}">
                            @error('created_at') <div class="text-danger mt-1 fs-12">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-medium">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="5" class="form-control" required>{{ old('description', $activity->description) }}</textarea>
                        @error('description') <div class="text-danger mt-1 fs-12">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium d-block">Ganti Poster (Opsional)</label>
                        @if($activity->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $activity->image) }}" class="rounded avatar-xl object-fit-cover shadow-sm">
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <p class="text-muted mt-1 fs-12">Kosongkan jika tidak ingin mengubah tipe file dan gambar yg terekam.</p>
                        @error('image') <div class="text-danger mt-1 fs-12">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch pt-2">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ $activity->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-medium" for="is_active">Aktif Tanggal Ini (Tampilkan)</label>
                        </div>
                    </div>

                    <div class="text-end border-top pt-4">
                        <button type="submit" class="btn btn-primary fw-medium px-4">
                            <iconify-icon icon="solar:diskette-bold-duotone" class="align-middle me-1"></iconify-icon> Perbarui Kegiatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
