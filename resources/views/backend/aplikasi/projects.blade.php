@extends('layouts.backend')

@section('title', 'Projects | Daftar Aplikasi Mobile')
@section('page_title', 'PROJECTS')
@section('breadcrumb', 'Projects')

@push('styles')
<style>
    .btn-purple {
        background-color: #5b46f6;
        border-color: #5b46f6;
        color: #fff;
        border-radius: 0.5rem;
        padding: 0.55rem 1.25rem;
        font-weight: 600;
        font-size: 0.875rem;
    }
    .btn-purple:hover {
        background-color: #4834d4;
        border-color: #4834d4;
        color: #fff;
    }
    .app-card {
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: #fff;
    }
    .app-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 30px -12px rgba(91, 70, 246, 0.16);
    }
    .app-cover {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 0.75rem;
        border: 1px solid #e2e8f0;
    }
    .app-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 0.875rem;
        object-fit: cover;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .carousel-control-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #5b46f6;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 16px rgba(91, 70, 246, 0.3);
    }
    .carousel-indicators [data-bs-target] {
        background-color: #5b46f6;
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
</style>
@endpush

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
            <div>
                <span class="badge bg-primary-subtle text-primary mb-2">Projects &amp; Katalog</span>
                <h5 class="fw-bold mb-1">Daftar Aplikasi Mobile</h5>
                <p class="text-muted small mb-0">Geser slide untuk melihat seluruh project aplikasi mobile</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('aplikasi.index') }}" class="btn btn-skote-gray btn-sm px-3">
                    <i class="bi bi-table me-1"></i> Kelola Data
                </a>
                @if ($aplikasi->count() > 3)
                    <button class="btn p-0 border-0" type="button" data-bs-target="#projectsCarousel" data-bs-slide="prev" title="Slide Sebelumnya">
                        <span class="carousel-control-circle"><i class="bi bi-chevron-left"></i></span>
                    </button>
                    <button class="btn p-0 border-0" type="button" data-bs-target="#projectsCarousel" data-bs-slide="next" title="Slide Berikutnya">
                        <span class="carousel-control-circle"><i class="bi bi-chevron-right"></i></span>
                    </button>
                @endif
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="card border shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <form action="{{ route('projects') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent"><i class="bi bi-search text-muted"></i></span>
                            <input type="text"
                                   class="form-control"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari nama aplikasi, developer, atau ID aplikasi...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select name="kategori" class="form-select">
                            <option value="Semua">Semua Kategori</option>
                            @foreach ($kategoris as $kat)
                                <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                                    {{ $kat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-purple">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if ($aplikasi->isEmpty())
            <div class="text-center py-5 rounded-4 border">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <h5 class="mt-3 fw-bold">Data Aplikasi Tidak Ditemukan</h5>
                <a href="{{ route('projects') }}" class="btn btn-outline-primary btn-sm mt-2">Reset Pencarian</a>
            </div>
        @else
            @php
                $slides = $aplikasi->chunk(3);
            @endphp

            <div id="projectsCarousel" class="carousel slide" data-bs-ride="false">
                <div class="carousel-inner pb-4">
                    @foreach ($slides as $slideIndex => $slideApps)
                        <div class="carousel-item {{ $slideIndex === 0 ? 'active' : '' }}">
                            <div class="row g-4">
                                @foreach ($slideApps as $item)
                                    <div class="col-md-6 col-lg-4">
                                        <div class="card app-card h-100 p-3">
                                            @if ($item->gambar)
                                                <img src="{{ asset('images/' . $item->gambar) }}"
                                                     alt="{{ $item->nama_aplikasi }}"
                                                     class="app-cover mb-3">
                                            @else
                                                <div class="app-cover mb-3 bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-2">
                                                    {{ strtoupper(substr($item->nama_aplikasi, 0, 2)) }}
                                                </div>
                                            @endif

                                            <div class="card-body p-0 d-flex flex-column">
                                                <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                                                    <span class="badge bg-primary-subtle text-primary">{{ $item->id_aplikasi }}</span>
                                                    <span class="badge bg-light text-dark border">v{{ $item->versi }}</span>
                                                </div>

                                                <h5 class="fw-bold mb-1 text-truncate">{{ $item->nama_aplikasi }}</h5>
                                                <div class="small text-muted mb-2 text-truncate">
                                                    <i class="bi bi-building me-1"></i>{{ $item->developer }}
                                                </div>

                                                <div class="d-flex flex-wrap gap-1 mb-2">
                                                    @if ($item->kategori)
                                                        <span class="badge bg-secondary-subtle text-secondary">{{ $item->kategori }}</span>
                                                    @endif
                                                    @if ($item->platform)
                                                        <span class="badge bg-info-subtle text-info-emphasis">{{ $item->platform }}</span>
                                                    @endif
                                                </div>

                                                <p class="text-muted small flex-grow-1 mb-3">
                                                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 105) }}
                                                </p>

                                                <button type="button"
                                                        class="btn btn-outline-primary btn-sm w-100 rounded-3 fw-semibold btn-detail"
                                                        data-id="{{ $item->id_aplikasi }}"
                                                        data-nama="{{ $item->nama_aplikasi }}"
                                                        data-developer="{{ $item->developer }}"
                                                        data-versi="v{{ $item->versi }}"
                                                        data-kategori="{{ $item->kategori ?? '-' }}"
                                                        data-platform="{{ $item->platform ?? '-' }}"
                                                        data-deskripsi="{{ $item->deskripsi }}"
                                                        data-gambar="{{ $item->gambar ? asset('images/' . $item->gambar) : '' }}">
                                                    View Detail <i class="bi bi-arrow-right ms-1"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($slides->count() > 1)
                    <div class="carousel-indicators position-static mt-2">
                        @foreach ($slides as $slideIndex => $slideApps)
                            <button type="button"
                                    data-bs-target="#projectsCarousel"
                                    data-bs-slide-to="{{ $slideIndex }}"
                                    class="{{ $slideIndex === 0 ? 'active' : '' }}"
                                    aria-label="Slide {{ $slideIndex + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Detail Aplikasi Mobile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img id="modalGambar" src="" alt="Ikon Aplikasi" class="app-icon-box d-none">
                    <div>
                        <span id="modalId" class="badge bg-primary-subtle text-primary mb-1"></span>
                        <h5 id="modalNama" class="fw-bold mb-0"></h5>
                        <div id="modalDeveloper" class="small text-muted"></div>
                    </div>
                </div>
                <table class="table table-sm table-borderless small mb-3">
                    <tr>
                        <td class="text-muted" width="32%">Versi</td>
                        <td class="fw-semibold" id="modalVersi"></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kategori</td>
                        <td class="fw-semibold" id="modalKategori"></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Platform</td>
                        <td class="fw-semibold" id="modalPlatform"></td>
                    </tr>
                </table>
                <div class="p-3 bg-light text-dark rounded-3">
                    <div class="small fw-semibold text-muted mb-1">Deskripsi Aplikasi</div>
                    <p id="modalDeskripsi" class="small mb-0"></p>
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));

        $('.btn-detail').on('click', function () {
            const btn = $(this);
            $('#modalId').text(btn.data('id'));
            $('#modalNama').text(btn.data('nama'));
            $('#modalDeveloper').text(btn.data('developer'));
            $('#modalVersi').text(btn.data('versi'));
            $('#modalKategori').text(btn.data('kategori'));
            $('#modalPlatform').text(btn.data('platform'));
            $('#modalDeskripsi').text(btn.data('deskripsi'));

            const gambar = btn.data('gambar');
            if (gambar) {
                $('#modalGambar').attr('src', gambar).removeClass('d-none');
            } else {
                $('#modalGambar').addClass('d-none');
            }
            detailModal.show();
        });
    });
</script>
@endpush
