@extends('layouts.frontend')

@section('title', 'Hodam Muhtarom | Home - UAS Rekayasa Web')

@section('content')
<section class="flex-grow-1 d-flex align-items-center py-4">
    <div class="container">
        <div class="row align-items-center justify-content-center g-4">
            <div class="col-md-4 text-center">
                <img src="{{ asset('images/hodam-profile.jpg') }}"
                     alt="Hodam Muhtarom"
                     class="hero-photo">
            </div>
            <div class="col-md-6 text-center text-md-start">
                <h1 class="display-6 fw-bold mb-1">Hodam Muhtarom</h1>
                <p class="fs-5 mb-3" style="color: #6366f1; font-weight: 500;">
                    Mobile App Developer &bull; NIM 251011700023
                </p>
                <p class="text-muted small mb-4">
                    Katalog Project &amp; Data Aplikasi Mobile ({{ $stats['total_aplikasi'] }} aplikasi terdaftar dari {{ $stats['total_developer'] }} developer).
                </p>
                <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2">
                    <a href="{{ route('projects') }}" class="btn btn-purple">
                        View Detail <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    @auth
                        <a href="{{ route('aplikasi.index') }}" class="btn btn-outline-secondary px-3">
                            Kelola Data
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary px-3">
                            Login Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
