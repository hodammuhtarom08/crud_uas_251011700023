<?php

namespace Tests\Feature;

use App\Models\AplikasiMobile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AplikasiMobileTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Hodam Muhtarom',
            'username' => 'admin',
            'email' => '251011700023@unpam.ac.id',
            'password' => Hash::make('admin123'),
        ]);
    }

    public function test_public_homepage_is_accessible_without_login(): void
    {
        AplikasiMobile::create([
            'id_aplikasi' => 'APP-001',
            'nama_aplikasi' => 'NusaPay Mobile',
            'developer' => 'PT Nusantara Fintech',
            'versi' => '3.4.2',
            'deskripsi' => 'Aplikasi dompet digital dan pembayaran QRIS instan.',
            'kategori' => 'Finansial',
            'platform' => 'Android & iOS',
        ]);

        $this->get('/')->assertStatus(200)->assertSee('Hodam Muhtarom');

        $projectsResponse = $this->get('/projects');
        $projectsResponse->assertStatus(200);
        $projectsResponse->assertSee('NusaPay Mobile');
        $projectsResponse->assertSee('APP-001');

        $this->get('/about')->assertStatus(200)->assertSee('251011700023');
        $this->get('/contact')->assertStatus(200)->assertSee('Hubungi Saya');
    }

    public function test_backend_routes_require_authentication(): void
    {
        $this->get('/admin/aplikasi')->assertRedirect('/login');
        $this->get('/admin/aplikasi/create')->assertRedirect('/login');
        $this->get('/admin/aplikasi/export-pdf')->assertRedirect('/login');
    }

    public function test_user_can_login_with_username_and_logout(): void
    {
        $badLogin = $this->post('/login', [
            'username' => 'admin',
            'password' => 'wrong-password',
        ]);
        $badLogin->assertSessionHasErrors('username');
        $this->assertGuest();

        $goodLogin = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);
        $goodLogin->assertRedirect('/admin/aplikasi');
        $this->assertAuthenticatedAs($this->admin);

        $logout = $this->post('/logout');
        $logout->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_store_validation_fails_when_required_fields_are_empty(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/aplikasi', []);

        $response->assertSessionHasErrors([
            'id_aplikasi',
            'gambar',
            'nama_aplikasi',
            'developer',
            'versi',
            'deskripsi',
        ]);
    }

    public function test_authenticated_user_can_create_update_and_delete_aplikasi(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('app-icon.png', 200, 200);

        $storeResponse = $this->actingAs($this->admin)->post('/admin/aplikasi', [
            'id_aplikasi' => 'APP-099',
            'gambar' => $file,
            'nama_aplikasi' => 'KampusKu Mobile',
            'developer' => 'SI UNPAM Dev',
            'versi' => '1.0.0',
            'kategori' => 'Edukasi',
            'platform' => 'Android & iOS',
            'deskripsi' => 'Aplikasi portal akademik mahasiswa Universitas Pamulang.',
        ]);

        $storeResponse->assertRedirect('/admin/aplikasi');
        $this->assertDatabaseHas('aplikasi_mobiles', [
            'id_aplikasi' => 'APP-099',
            'nama_aplikasi' => 'KampusKu Mobile',
        ]);

        $aplikasi = AplikasiMobile::where('id_aplikasi', 'APP-099')->firstOrFail();

        $updateResponse = $this->actingAs($this->admin)->put("/admin/aplikasi/{$aplikasi->id}", [
            'id_aplikasi' => 'APP-099',
            'nama_aplikasi' => 'KampusKu Mobile Pro',
            'developer' => 'SI UNPAM Dev',
            'versi' => '1.2.0',
            'kategori' => 'Edukasi',
            'platform' => 'Android & iOS',
            'deskripsi' => 'Versi terbaru aplikasi portal akademik mahasiswa Universitas Pamulang.',
        ]);

        $updateResponse->assertRedirect('/admin/aplikasi');
        $this->assertDatabaseHas('aplikasi_mobiles', [
            'id' => $aplikasi->id,
            'nama_aplikasi' => 'KampusKu Mobile Pro',
            'versi' => '1.2.0',
        ]);

        $deleteResponse = $this->actingAs($this->admin)->delete("/admin/aplikasi/{$aplikasi->id}");
        $deleteResponse->assertRedirect('/admin/aplikasi');
        $this->assertDatabaseMissing('aplikasi_mobiles', ['id' => $aplikasi->id]);
    }

    public function test_authenticated_user_can_export_pdf(): void
    {
        AplikasiMobile::create([
            'id_aplikasi' => 'APP-001',
            'nama_aplikasi' => 'NusaPay Mobile',
            'developer' => 'PT Nusantara Fintech',
            'versi' => '3.4.2',
            'deskripsi' => 'Aplikasi dompet digital dan pembayaran QRIS instan.',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/aplikasi/export-pdf');

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }
}
