@extends('layouts.frontend')

@section('title', 'Contact | Hodam Muhtarom - UAS Rekayasa Web')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge bg-primary-subtle text-primary mb-2">Contact</span>
            <h3 class="fw-bold mb-1">Hubungi Saya</h3>
            <p class="text-muted small">Silakan kirim pesan terkait project atau kolaborasi pengembangan aplikasi mobile</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-4">
                <div class="card section-card border shadow-sm rounded-4 h-100 p-4">
                    <h5 class="fw-bold mb-3">Informasi Kontak</h5>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="bg-primary-subtle text-primary p-2 rounded-3"><i class="bi bi-person-badge"></i></div>
                        <div>
                            <div class="small text-muted">Nama &amp; NIM</div>
                            <div class="fw-semibold small">Hodam Muhtarom (251011700023)</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="bg-primary-subtle text-primary p-2 rounded-3"><i class="bi bi-envelope"></i></div>
                        <div>
                            <div class="small text-muted">Email</div>
                            <div class="fw-semibold small">251011700023@unpam.ac.id</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-primary-subtle text-primary p-2 rounded-3"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <div class="small text-muted">Kampus</div>
                            <div class="fw-semibold small">Jl. Puspitek Raya No 10, Serpong, Tangerang Selatan</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card section-card border shadow-sm rounded-4 p-4">
                    <div id="contactAlert" class="alert alert-success d-none small py-2" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i> Terima kasih! Pesan Anda telah dicatat.
                    </div>
                    <form id="contactForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="contactName" placeholder="Nama Anda" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" class="form-control" id="contactEmail" placeholder="email@contoh.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Pesan</label>
                                <textarea class="form-control" id="contactMessage" rows="3" placeholder="Tulis pesan Anda di sini..." required></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-purple">
                                    <i class="bi bi-send me-1"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    $('#contactForm').on('submit', function (e) {
        e.preventDefault();
        $('#contactAlert').removeClass('d-none');
        this.reset();
    });
</script>
@endpush
