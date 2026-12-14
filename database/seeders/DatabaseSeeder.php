<?php

namespace Database\Seeders;

use App\Models\AplikasiMobile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Hodam Muhtarom',
                'email' => '251011700023@unpam.ac.id',
                'password' => Hash::make('admin123'),
            ]
        );

        $apps = [
            [
                'id_aplikasi' => 'APP-001',
                'nama_aplikasi' => 'NusaPay Mobile',
                'developer' => 'PT Nusantara Fintech',
                'versi' => '3.4.2',
                'kategori' => 'Finansial',
                'platform' => 'Android & iOS',
                'deskripsi' => 'Aplikasi dompet digital dan pembayaran QRIS instan untuk UMKM dan transaksi harian dengan fitur transfer antarbank bebas biaya.',
                'color' => [14, 165, 233],
                'label' => 'NP',
            ],
            [
                'id_aplikasi' => 'APP-002',
                'nama_aplikasi' => 'RuangBelajar SI',
                'developer' => 'EduTech Indonesia',
                'versi' => '2.1.0',
                'kategori' => 'Edukasi',
                'platform' => 'Android & iOS',
                'deskripsi' => 'Platform pembelajaran interaktif untuk mahasiswa Sistem Informasi dengan modul video, kuis adaptif, dan forum diskusi dosen.',
                'color' => [99, 102, 241],
                'label' => 'RB',
            ],
            [
                'id_aplikasi' => 'APP-003',
                'nama_aplikasi' => 'TaskFlow Pro',
                'developer' => 'Karya Digital Studio',
                'versi' => '4.0.1',
                'kategori' => 'Produktivitas',
                'platform' => 'Android',
                'deskripsi' => 'Manajer tugas dan papan Kanban kolaboratif dengan pengingat cerdas, pelacakan waktu proyek, dan sinkronisasi cloud real-time.',
                'color' => [16, 185, 129],
                'label' => 'TF',
            ],
            [
                'id_aplikasi' => 'APP-004',
                'nama_aplikasi' => 'SehatKu Telemed',
                'developer' => 'Medika Digital',
                'versi' => '1.8.5',
                'kategori' => 'Kesehatan',
                'platform' => 'Android & iOS',
                'deskripsi' => 'Layanan konsultasi dokter daring 24 jam, penebusan resep apotek terdekat, serta pemantauan rekam medis pribadi.',
                'color' => [244, 63, 94],
                'label' => 'SK',
            ],
            [
                'id_aplikasi' => 'APP-005',
                'nama_aplikasi' => 'RasaNusa Kuliner',
                'developer' => 'Kuliner Nusantara Labs',
                'versi' => '2.6.0',
                'kategori' => 'Gaya Hidup',
                'platform' => 'iOS',
                'deskripsi' => 'Direktori kuliner khas daerah dengan ulasan terverifikasi, reservasi meja restoran, dan rekomendasi menu berbasis lokasi.',
                'color' => [245, 158, 11],
                'label' => 'RN',
            ],
            [
                'id_aplikasi' => 'APP-006',
                'nama_aplikasi' => 'JagaData Vault',
                'developer' => 'CyberGuard Labs',
                'versi' => '5.2.3',
                'kategori' => 'Utilitas',
                'platform' => 'Android & iOS',
                'deskripsi' => 'Pengelola kata sandi terenkripsi AES-256 dengan autentikator dua faktor dan pemantau kebocoran kredensial otomatis.',
                'color' => [139, 92, 246],
                'label' => 'JD',
            ],
            [
                'id_aplikasi' => 'APP-007',
                'nama_aplikasi' => 'KampusGo UNPAM',
                'developer' => 'SI Dev Community',
                'versi' => '2.0.4',
                'kategori' => 'Edukasi',
                'platform' => 'Android & iOS',
                'deskripsi' => 'Portal mobile mahasiswa untuk jadwal kuliah, presensi QR, informasi nilai KHS, dan pengumuman akademik real-time.',
                'color' => [37, 99, 235],
                'label' => 'KG',
            ],
            [
                'id_aplikasi' => 'APP-008',
                'nama_aplikasi' => 'LokaRide Transport',
                'developer' => 'Mobilitas Karya ID',
                'versi' => '3.9.0',
                'kategori' => 'Gaya Hidup',
                'platform' => 'Android',
                'deskripsi' => 'Aplikasi pemesanan ojek dan kurir lokal berbasis GPS dengan pelacakan rute langsung dan tarif transparan.',
                'color' => [20, 184, 166],
                'label' => 'LR',
            ],
            [
                'id_aplikasi' => 'APP-009',
                'nama_aplikasi' => 'NadaStream Music',
                'developer' => 'Harmoni Digital',
                'versi' => '6.1.2',
                'kategori' => 'Hiburan',
                'platform' => 'Android & iOS',
                'deskripsi' => 'Streaming musik dan podcast indie Indonesia dengan kualitas audio lossless, lirik sinkron, dan mode offline.',
                'color' => [236, 72, 153],
                'label' => 'NS',
            ],
            [
                'id_aplikasi' => 'APP-010',
                'nama_aplikasi' => 'PustakaKita Reader',
                'developer' => 'Literasi Digital ID',
                'versi' => '2.3.1',
                'kategori' => 'Edukasi',
                'platform' => 'Android & iOS',
                'deskripsi' => 'Aplikasi perpustakaan digital dan pembaca e-book EPUB/PDF dengan fitur catatan pintar dan sinkronisasi antar perangkat.',
                'color' => [79, 70, 229],
                'label' => 'PK',
            ],
        ];

        Storage::disk('public')->makeDirectory('aplikasi');

        foreach ($apps as $item) {
            $filename = 'aplikasi/' . strtolower($item['id_aplikasi']) . '.png';
            if (!Storage::disk('public')->exists($filename)) {
                $this->generateIcon($filename, $item['color'], $item['label']);
            }

            AplikasiMobile::updateOrCreate(
                ['id_aplikasi' => $item['id_aplikasi']],
                [
                    'gambar' => $filename,
                    'nama_aplikasi' => $item['nama_aplikasi'],
                    'developer' => $item['developer'],
                    'versi' => $item['versi'],
                    'kategori' => $item['kategori'],
                    'platform' => $item['platform'],
                    'deskripsi' => $item['deskripsi'],
                ]
            );
        }
    }

    /**
     * Generate a simple crisp PNG icon in public storage using GD.
     */
    private function generateIcon(string $relativePath, array $rgb, string $initials): void
    {
        if (!function_exists('imagecreatetruecolor')) {
            return;
        }

        $size = 240;
        $img = imagecreatetruecolor($size, $size);
        $bg = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
        $accent = imagecolorallocate(
            $img,
            max(0, $rgb[0] - 28),
            max(0, $rgb[1] - 28),
            max(0, $rgb[2] - 28)
        );
        $white = imagecolorallocate($img, 255, 255, 255);

        imagefilledrectangle($img, 0, 0, $size, $size, $bg);
        imagefilledellipse($img, (int) ($size * 0.8), (int) ($size * 0.2), 140, 140, $accent);

        $font = 5;
        $charWidth = imagefontwidth($font) * strlen($initials);
        $charHeight = imagefontheight($font);
        $x = (int) (($size - $charWidth) / 2);
        $y = (int) (($size - $charHeight) / 2);
        imagestring($img, $font, $x, $y, $initials, $white);

        ob_start();
        imagepng($img);
        $pngData = ob_get_clean();
        imagedestroy($img);

        Storage::disk('public')->put($relativePath, $pngData);
    }
}
