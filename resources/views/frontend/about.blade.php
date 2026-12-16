@extends('layouts.frontend')

@section('title', 'About | Hodam Muhtarom - UAS Rekayasa Web')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-4 text-center">
                <img src="{{ asset('images/hodam-profile.jpg') }}"
                     alt="Hodam Muhtarom"
                     class="rounded-4 shadow-sm border"
                     style="width: 240px; height: 295px; object-fit: cover; object-position: top center;">
            </div>
            <div class="col-lg-8">
                <span class="badge bg-primary-subtle text-primary mb-2">About Me</span>
                <h3 class="fw-bold mb-3">Tentang Pengembang &amp; Aplikasi</h3>
                <p class="text-muted mb-3">
                    Saya <strong>Hodam Muhtarom</strong> (NIM <strong>251011700023</strong>), mahasiswa Program Studi <strong>Sistem Informasi S-1</strong> Fakultas Ilmu Komputer Universitas Pamulang. Aplikasi web ini dikembangkan untuk Ujian Akhir Semester (UAS) Mata Kuliah Rekayasa Web dengan fokus pada pengelolaan katalog <strong>Data Aplikasi Mobile</strong>.
                </p>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border section-card">
                            <div class="small text-muted">Program Studi</div>
                            <div class="fw-semibold">Sistem Informasi S-1</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border section-card">
                            <div class="small text-muted">Universitas</div>
                            <div class="fw-semibold">Universitas Pamulang</div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="badge bg-light text-dark border px-3 py-2">Laravel 13</span>
                    <span class="badge bg-light text-dark border px-3 py-2">PHP 8.3</span>
                    <span class="badge bg-light text-dark border px-3 py-2">MySQL</span>
                    <span class="badge bg-light text-dark border px-3 py-2">Bootstrap 5</span>
                    <span class="badge bg-light text-dark border px-3 py-2">jQuery &amp; DataTables</span>
                    <span class="badge bg-light text-dark border px-3 py-2">DomPDF</span>
                </div>
                @auth
                    <a href="{{ route('projects') }}" class="btn btn-purple">
                        Lihat Projects <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @else
                    <a href="{{ route('contact') }}" class="btn btn-purple">
                        Hubungi Saya <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
