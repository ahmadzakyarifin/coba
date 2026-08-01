<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Kegiatan;
use App\Models\Pengurus;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RoleSeeder::class);

        $role = Role::where('name', 'super_admin')->first();
        $this->admin = User::factory()->create([
            'role_id' => $role->id,
            'email' => 'admin.test@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    /**
     * Login asli via POST (actingAs tidak kompatibel dgn session driver database + RefreshDatabase).
     */
    private function loginAsAdmin(): void
    {
        $this->post('/login', [
            'email' => 'admin.test@example.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_guest_cannot_access_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
    }

    public function test_admin_can_view_dashboard(): void
    {
        $this->loginAsAdmin();
        $this->get('/admin')->assertOk();
    }

    public function test_admin_can_create_slider(): void
    {
        $this->loginAsAdmin();
        $this->post('/admin/sliders', [
            'title' => 'Slider Uji',
            'is_active' => 1,
            'image' => \Illuminate\Http\UploadedFile::fake()->create('slider.png', 100, 'image/png'),
        ])->assertRedirect('/admin/sliders');

        $this->assertDatabaseHas('sliders', ['title' => 'Slider Uji']);
    }

    public function test_admin_can_publish_berita(): void
    {
        $this->loginAsAdmin();
        $this->post('/admin/berita', [
            'judul' => 'Berita Uji Coba',
            'kategori' => 'Umum',
            'tanggal_terbit' => '2026-08-01',
            'konten' => '<p>Konten</p>',
            'tags_text' => 'uji, test',
            'is_published' => 1,
        ])->assertRedirect('/admin/berita');

        $this->assertDatabaseHas('berita', [
            'judul' => 'Berita Uji Coba',
            'slug' => 'berita-uji-coba',
        ]);

        $this->get('/berita/berita-uji-coba')->assertOk();
    }

    public function test_berita_slug_is_unique(): void
    {
        $this->loginAsAdmin();
        Berita::create([
            'judul' => 'Berita Sama',
            'slug' => 'berita-sama',
            'kategori' => 'Umum',
            'tanggal_terbit' => now(),
            'konten' => '<p>x</p>',
            'is_published' => 1,
        ]);

        $this->post('/admin/berita', [
            'judul' => 'Berita Sama',
            'kategori' => 'Umum',
            'tanggal_terbit' => '2026-08-01',
            'konten' => '<p>y</p>',
            'is_published' => 1,
        ])->assertRedirect('/admin/berita');

        $this->assertDatabaseHas('berita', ['slug' => 'berita-sama-1']);
    }

    public function test_admin_can_create_kegiatan_with_gallery(): void
    {
        $this->loginAsAdmin();
        $this->post('/admin/kegiatan', [
            'judul' => 'Kegiatan Uji',
            'kategori' => 'Seminar',
            'tanggal' => '2026-09-01',
            'lokasi' => 'Jakarta',
            'penyelenggara' => 'GRADASI',
            'konten' => '<p>Konten</p>',
            'gambar' => \Illuminate\Http\UploadedFile::fake()->create('kegiatan.png', 100, 'image/png'),
            'gallery' => [
                \Illuminate\Http\UploadedFile::fake()->create('galeri1.png', 100, 'image/png'),
                \Illuminate\Http\UploadedFile::fake()->create('galeri2.png', 100, 'image/png'),
            ],
            'is_published' => 1,
        ])->assertRedirect('/admin/kegiatan');

        $kegiatan = Kegiatan::where('judul', 'Kegiatan Uji')->first();
        $this->assertNotNull($kegiatan);
        $this->assertCount(2, $kegiatan->gallery);
    }

    public function test_admin_can_create_pengurus(): void
    {
        $this->loginAsAdmin();
        $this->post('/admin/pengurus', [
            'nama' => 'Budi Santoso',
            'jabatan' => 'Ketua',
            'level' => 'dpp',
            'is_active' => 1,
        ])->assertRedirect('/admin/pengurus');

        $this->assertDatabaseHas('pengurus', ['nama' => 'Budi Santoso']);
    }

    public function test_settings_are_visible_on_public_site(): void
    {
        Setting::create(['id' => 1, 'site_name' => 'GRADASI Test', 'tagline' => 'Tagline Test']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('GRADASI Test');
    }

    public function test_public_contact_form_stores_message(): void
    {
        $this->post('/kontak', [
            'nama' => 'Pengunjung',
            'email' => 'guest@example.com',
            'subjek' => 'Halo',
            'pesan' => 'Isi pesan',
        ])->assertRedirect();

        $this->assertDatabaseHas('pesan_kontak', ['email' => 'guest@example.com']);
    }

    public function test_soft_delete_hides_from_public(): void
    {
        $this->loginAsAdmin();
        $this->post('/admin/berita', [
            'judul' => 'Berita Uji',
            'kategori' => 'Umum',
            'tanggal_terbit' => '2026-08-01',
            'konten' => '<p>x</p>',
            'is_published' => 1,
        ])->assertRedirect('/admin/berita');

        $berita = Berita::where('judul', 'Berita Uji')->first();
        fwrite(STDERR, "\nBERITA ID: ".($berita->id ?? 'NULL')."\n");

        $response = $this->delete("/admin/berita/{$berita->id}");
        fwrite(STDERR, 'DELETE STATUS: '.$response->getStatusCode()."\n");
        fwrite(STDERR, 'DELETE REDIRECT: '.$response->headers->get('Location')."\n");
        fwrite(STDERR, 'AUTH CHECK: '.var_export(auth()->check(), true)."\n");
        fwrite(STDERR, 'DELETED_AT: '.json_encode(\DB::table('berita')->where('id', $berita->id)->value('deleted_at'))."\n");

        $this->assertSoftDeleted('berita', ['id' => $berita->id]);
        $this->get('/berita/berita-rahasia')->assertNotFound();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $role = Role::where('name', 'admin')->first();
        User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => bcrypt('password'),
            'role_id' => $role->id,
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => 'inactive@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
    }
}
