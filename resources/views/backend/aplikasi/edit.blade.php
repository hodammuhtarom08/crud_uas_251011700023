@extends('layouts.backend')

@section('title', 'Edit Data Aplikasi Mobile')
@section('page_title', 'Edit Data Aplikasi Mobile')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Form Edit Aplikasi: {{ $aplikasi->nama_aplikasi }}</h5>
                <a href="{{ route('aplikasi.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Terdapat kesalahan input:</div>
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('aplikasi.update', $aplikasi->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="id_aplikasi" class="form-label fw-semibold">ID Aplikasi <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('id_aplikasi') is-invalid @enderror"
                                   id="id_aplikasi"
                                   name="id_aplikasi"
                                   value="{{ old('id_aplikasi', $aplikasi->id_aplikasi) }}"
                                   required>
                            @error('id_aplikasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8">
                            <label for="nama_aplikasi" class="form-label fw-semibold">Nama Aplikasi <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('nama_aplikasi') is-invalid @enderror"
                                   id="nama_aplikasi"
                                   name="nama_aplikasi"
                                   value="{{ old('nama_aplikasi', $aplikasi->nama_aplikasi) }}"
                                   required>
                            @error('nama_aplikasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="developer" class="form-label fw-semibold">Developer <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('developer') is-invalid @enderror"
                                   id="developer"
                                   name="developer"
                                   value="{{ old('developer', $aplikasi->developer) }}"
                                   required>
                            @error('developer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="versi" class="form-label fw-semibold">Versi <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('versi') is-invalid @enderror"
                                   id="versi"
                                   name="versi"
                                   value="{{ old('versi', $aplikasi->versi) }}"
                                   required>
                            @error('versi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-muted small">(Opsional)</span></label>
                            <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach (['Produktivitas', 'Edukasi', 'Finansial', 'Kesehatan', 'Gaya Hidup', 'Hiburan', 'Utilitas'] as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori', $aplikasi->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="platform" class="form-label fw-semibold">Platform <span class="text-muted small">(Opsional)</span></label>
                            <select class="form-select @error('platform') is-invalid @enderror" id="platform" name="platform">
                                <option value="">-- Pilih Platform --</option>
                                @foreach (['Android & iOS', 'Android', 'iOS'] as $plat)
                                    <option value="{{ $plat }}" {{ old('platform', $aplikasi->platform) === $plat ? 'selected' : '' }}>{{ $plat }}</option>
                                @endforeach
                            </select>
                            @error('platform')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="gambar" class="form-label fw-semibold">Gambar / Ikon Aplikasi</label>
                            <input type="file"
                                   class="form-control @error('gambar') is-invalid @enderror"
                                   id="gambar"
                                   name="gambar"
                                   accept="image/jpeg,image/png,image/jpg,image/webp">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah gambar. Maksimal 2 MB.</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="mt-2 d-flex align-items-center gap-3">
                                @if ($aplikasi->gambar)
                                    <div>
                                        <div class="small text-muted mb-1">Gambar saat ini:</div>
                                        <img src="{{ asset('images/' . $aplikasi->gambar) }}"
                                             id="previewImage"
                                             alt="{{ $aplikasi->nama_aplikasi }}"
                                             class="rounded-3 border"
                                             style="max-height: 110px;">
                                    </div>
                                @else
                                    <div class="d-none" id="previewContainer">
                                        <img id="previewImage" src="#" alt="Preview Gambar" class="rounded-3 border" style="max-height: 110px;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                      id="deskripsi"
                                      name="deskripsi"
                                      rows="4"
                                      required>{{ old('deskripsi', $aplikasi->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('aplikasi.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#gambar').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                $('#previewImage').attr('src', ev.target.result);
                $('#previewContainer').removeClass('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
