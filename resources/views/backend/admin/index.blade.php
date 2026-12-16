@extends('layouts.backend')

@section('title', 'Kelola User')
@section('page_title', 'KELOLA USER')
@section('breadcrumb', 'Kelola User')

@section('content')
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-dark mb-3">Tambah User Baru</h6>

                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text"
                               class="form-control form-control-sm @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Budi Santoso"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label small fw-semibold">Username</label>
                        <input type="text"
                               class="form-control form-control-sm @error('username') is-invalid @enderror"
                               id="username"
                               name="username"
                               value="{{ old('username') }}"
                               placeholder="Contoh: user_budi"
                               required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email</label>
                        <input type="email"
                               class="form-control form-control-sm @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Contoh: budi@unpam.ac.id"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <input type="password"
                               class="form-control form-control-sm @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               placeholder="Minimal 6 karakter"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password</label>
                        <input type="password"
                               class="form-control form-control-sm"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Ulangi password"
                               required>
                    </div>

                    <button type="submit" class="btn btn-skote-primary btn-sm px-4">
                        <i class="bi bi-person-plus me-1"></i> Tambah User
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-dark mb-3">Daftar Akun User</h6>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="8%">No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th width="22%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($admins as $index => $admin)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ $admin->name }}
                                        @if (Auth::id() === $admin->id)
                                            <span class="badge bg-primary-subtle text-primary ms-1">Anda</span>
                                        @endif
                                    </td>
                                    <td>{{ $admin->username }}</td>
                                    <td>{{ $admin->email }}</td>
                                    <td>
                                        <div class="d-inline-flex gap-1">
                                            <button type="button"
                                                    class="btn btn-skote-success btn-sm px-2 py-1 btn-edit-user"
                                                    data-action="{{ route('admin.users.update', $admin->id) }}"
                                                    data-name="{{ $admin->name }}"
                                                    data-username="{{ $admin->username }}"
                                                    data-email="{{ $admin->email }}">
                                                Edit
                                            </button>
                                            @if (Auth::id() !== $admin->id)
                                                <form action="{{ route('admin.users.destroy', $admin->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus user {{ $admin->username }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-skote-danger btn-sm px-2 py-1">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada data user.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header">
                <h6 class="modal-title fw-semibold">Edit Data User</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-sm" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_username" class="form-label small fw-semibold">Username</label>
                        <input type="text" class="form-control form-control-sm" id="edit_username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label small fw-semibold">Email</label>
                        <input type="email" class="form-control form-control-sm" id="edit_email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password" class="form-label small fw-semibold">Password Baru <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="password" class="form-control form-control-sm" id="edit_password" name="password" placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <div class="mb-0">
                        <label for="edit_password_confirmation" class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control form-control-sm" id="edit_password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-skote-primary btn-sm px-3">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));

        $('.btn-edit-user').on('click', function () {
            const btn = $(this);
            $('#editUserForm').attr('action', btn.data('action'));
            $('#edit_name').val(btn.data('name'));
            $('#edit_username').val(btn.data('username'));
            $('#edit_email').val(btn.data('email'));
            $('#edit_password').val('');
            $('#edit_password_confirmation').val('');
            editModal.show();
        });
    });
</script>
@endpush
