@extends('layouts.backend')

@section('title', 'Data Aplikasi Mobile')
@section('page_title', 'DASHBOARD')
@section('breadcrumb', 'Data Aplikasi Mobile')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <h6 class="fw-semibold text-dark mb-3">Data Aplikasi Mobile</h6>

        <div class="mb-3">
            <a href="{{ route('aplikasi.create') }}" class="btn btn-skote-primary btn-sm px-3">
                Add Data
            </a>
        </div>

        <div class="mb-3">
            <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('projects') }}" class="btn btn-skote-gray px-3">
                    Projects
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-skote-gray px-3 border-start border-light border-opacity-25">
                    Kelola Admin
                </a>
                <a href="{{ route('aplikasi.export-pdf') }}" class="btn btn-skote-gray px-3 border-start border-light border-opacity-25">
                    PDF
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-skote-gray px-3 border-start border-light border-opacity-25">
                    Public View
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="aplikasiTable" class="table table-bordered table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th width="4%">No</th>
                        <th>ID Aplikasi</th>
                        <th>Gambar</th>
                        <th>Nama Aplikasi</th>
                        <th>Developer</th>
                        <th>Versi</th>
                        <th>Deskripsi</th>
                        <th width="14%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aplikasi as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->id_aplikasi }}</td>
                            <td>
                                @if ($item->gambar)
                                    <img src="{{ asset('images/' . $item->gambar) }}"
                                         alt="{{ $item->nama_aplikasi }}"
                                         class="app-thumb">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $item->nama_aplikasi }}</td>
                            <td>{{ $item->developer }}</td>
                            <td>{{ $item->versi }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}</td>
                            <td>
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('aplikasi.edit', $item->id) }}"
                                       class="btn btn-skote-success btn-sm px-2 py-1">
                                        Edit
                                    </a>
                                    <form action="{{ route('aplikasi.destroy', $item->id) }}"
                                          method="POST"
                                          class="d-inline form-delete"
                                          data-nama="{{ $item->nama_aplikasi }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-skote-danger btn-sm px-2 py-1">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        const table = $('#aplikasiTable').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Showing 0 to 0 of 0 entries",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            columnDefs: [
                { orderable: false, targets: [2, 7] }
            ]
        });

        $('#topbarSearch').on('keyup', function () {
            table.search($(this).val()).draw();
        });

        $('.form-delete').on('submit', function (e) {
            const nama = $(this).data('nama');
            if (!confirm('Apakah Anda yakin ingin menghapus data aplikasi "' + nama + '"?')) {
                e.preventDefault();
            }
        });
    });
</script>
@endpush
