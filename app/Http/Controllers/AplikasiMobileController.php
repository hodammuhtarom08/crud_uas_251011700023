<?php

namespace App\Http\Controllers;

use App\Models\AplikasiMobile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AplikasiMobileController extends Controller
{
    /**
     * Halaman depan publik (Home) tanpa login.
     */
    public function publicIndex(): View
    {
        $stats = [
            'total_aplikasi' => AplikasiMobile::count(),
            'total_developer' => AplikasiMobile::distinct('developer')->count('developer'),
        ];

        return view('frontend.index', compact('stats'));
    }

    /**
     * Halaman Projects (Daftar Aplikasi Mobile) pada dashboard setelah login.
     */
    public function projects(Request $request): View
    {
        $query = AplikasiMobile::query()->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('nama_aplikasi', 'like', "%{$search}%")
                    ->orWhere('developer', 'like', "%{$search}%")
                    ->orWhere('id_aplikasi', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori') && $request->string('kategori')->toString() !== 'Semua') {
            $query->where('kategori', $request->string('kategori')->toString());
        }

        $aplikasi = $query->get();
        $kategoris = AplikasiMobile::query()
            ->whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('backend.aplikasi.projects', compact('aplikasi', 'kategoris'));
    }

    /**
     * Halaman About publik tanpa login.
     */
    public function publicAbout(): View
    {
        return view('frontend.about');
    }

    /**
     * Halaman Contact publik tanpa login.
     */
    public function publicContact(): View
    {
        return view('frontend.contact');
    }

    /**
     * Halaman daftar data aplikasi mobile (Backend / Dashboard Admin).
     */
    public function index(): View
    {
        $aplikasi = AplikasiMobile::latest()->get();

        return view('backend.aplikasi.index', compact('aplikasi'));
    }

    /**
     * Tampilkan form tambah data aplikasi mobile.
     */
    public function create(): View
    {
        $nextNumber = AplikasiMobile::count() + 1;
        $suggestedId = 'APP-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('backend.aplikasi.create', compact('suggestedId'));
    }

    /**
     * Simpan data aplikasi mobile baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_aplikasi' => ['required', 'string', 'max:30', 'unique:aplikasi_mobiles,id_aplikasi'],
            'gambar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'nama_aplikasi' => ['required', 'string', 'max:150'],
            'developer' => ['required', 'string', 'max:150'],
            'versi' => ['required', 'string', 'max:30'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'platform' => ['nullable', 'string', 'max:60'],
        ], $this->validationMessages());

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('aplikasi', 'public');
        }

        AplikasiMobile::create($validated);

        return redirect()->route('aplikasi.index')
            ->with('success', 'Data aplikasi mobile "' . $validated['nama_aplikasi'] . '" berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit data aplikasi mobile.
     */
    public function edit(AplikasiMobile $aplikasi): View
    {
        return view('backend.aplikasi.edit', compact('aplikasi'));
    }

    /**
     * Perbarui data aplikasi mobile di database.
     */
    public function update(Request $request, AplikasiMobile $aplikasi): RedirectResponse
    {
        $validated = $request->validate([
            'id_aplikasi' => [
                'required',
                'string',
                'max:30',
                Rule::unique('aplikasi_mobiles', 'id_aplikasi')->ignore($aplikasi->id),
            ],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'nama_aplikasi' => ['required', 'string', 'max:150'],
            'developer' => ['required', 'string', 'max:150'],
            'versi' => ['required', 'string', 'max:30'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'platform' => ['nullable', 'string', 'max:60'],
        ], $this->validationMessages());

        if ($request->hasFile('gambar')) {
            if ($aplikasi->gambar && Storage::disk('public')->exists($aplikasi->gambar)) {
                Storage::disk('public')->delete($aplikasi->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('aplikasi', 'public');
        } else {
            unset($validated['gambar']);
        }

        $aplikasi->update($validated);

        return redirect()->route('aplikasi.index')
            ->with('success', 'Data aplikasi mobile "' . $validated['nama_aplikasi'] . '" berhasil diperbarui.');
    }

    /**
     * Hapus data aplikasi mobile dari database.
     */
    public function destroy(AplikasiMobile $aplikasi): RedirectResponse
    {
        $nama = $aplikasi->nama_aplikasi;

        if ($aplikasi->gambar && Storage::disk('public')->exists($aplikasi->gambar)) {
            Storage::disk('public')->delete($aplikasi->gambar);
        }

        $aplikasi->delete();

        return redirect()->route('aplikasi.index')
            ->with('success', 'Data aplikasi mobile "' . $nama . '" berhasil dihapus.');
    }

    /**
     * Export laporan data aplikasi mobile ke format PDF.
     */
    public function exportPdf(): Response
    {
        $aplikasi = AplikasiMobile::orderBy('id_aplikasi')->get();

        $pdf = Pdf::loadView('backend.aplikasi.pdf', compact('aplikasi'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-aplikasi-mobile-251011700023.pdf');
    }

    /**
     * Pesan validasi kustom berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'id_aplikasi.required' => 'ID Aplikasi wajib diisi.',
            'id_aplikasi.unique' => 'ID Aplikasi sudah digunakan, silakan gunakan ID lain.',
            'id_aplikasi.max' => 'ID Aplikasi maksimal 30 karakter.',
            'gambar.required' => 'Gambar / ikon aplikasi wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_aplikasi.required' => 'Nama Aplikasi wajib diisi.',
            'nama_aplikasi.max' => 'Nama Aplikasi maksimal 150 karakter.',
            'developer.required' => 'Nama Developer wajib diisi.',
            'developer.max' => 'Nama Developer maksimal 150 karakter.',
            'versi.required' => 'Versi aplikasi wajib diisi.',
            'versi.max' => 'Versi aplikasi maksimal 30 karakter.',
            'deskripsi.required' => 'Deskripsi aplikasi wajib diisi.',
            'deskripsi.min' => 'Deskripsi aplikasi minimal 10 karakter.',
        ];
    }
}
