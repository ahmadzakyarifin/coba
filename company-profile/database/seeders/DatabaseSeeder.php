<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $superAdminRole = Role::where('name', 'super_admin')->first();
        $adminRole = Role::where('name', 'admin')->first();

        User::updateOrCreate(
            ['email' => 'admin@gradasi.org'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role_id' => $superAdminRole->id,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin2@gradasi.org'],
            [
                'name' => 'Admin Konten',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        Setting::updateOrCreate(['id' => 1], [
            'site_name' => 'DPP GRADASI',
            'tagline' => 'Generasi Digital Indonesia',
            'contact_email' => 'halo@gradasi.org',
            'contact_phone' => '+62 812-3456-7890',
            'address' => 'Jakarta, Indonesia',
            'sejarah' => "DPP GRADASI (Generasi Digital Indonesia) adalah organisasi yang berfokus pada pengembangan potensi generasi muda di bidang digital. Berdiri dengan semangat kolaborasi, organisasi ini mewadahi anak muda untuk belajar, berkarya, dan berkontribusi bagi kemajuan bangsa di era digital.\n\nSejak awal berdirinya, DPP GRADASI konsisten menjalankan program-program pemberdayaan seperti pelatihan keterampilan digital, workshop kewirausahaan, serta kegiatan sosial kemasyarakatan.",
            'tanggal_berdiri' => '2020-01-01',
            'nomor_sk' => 'SK/GRADASI/001/2020',
            'visi' => 'Menjadi organisasi generasi muda terdepan dalam pengembangan sumber daya manusia digital Indonesia yang unggul, inovatif, dan berdaya saing global.',
            'misi' => "1. Menyelenggarakan program pendidikan dan pelatihan keterampilan digital.\n2. Membangun ekosistem kolaborasi antar generasi muda di seluruh Indonesia.\n3. Mendorong inovasi dan kewirausahaan digital.\n4. Mengadakan kegiatan sosial yang berdampak positif bagi masyarakat.",
            'greeting_title' => 'Selamat Datang di DPP GRADASI',
            'greeting_subtitle' => 'Generasi Digital Indonesia',
            'greeting_content' => "Assalamualaikum warahmatullahi wabarakatuh.\n\nSelamat datang di website resmi DPP GRADASI. Melalui website ini, kami berharap dapat menjadi jembatan informasi antara organisasi dengan seluruh anggota, kader, dan masyarakat luas.\n\nMari bersama-sama membangun generasi digital Indonesia yang lebih baik.",
            'greeting_date' => '2024-01-01',
            'meta_description' => 'Website resmi DPP GRADASI - Generasi Digital Indonesia. Informasi profil, berita, kegiatan, dan kepengurusan.',
        ]);
    }
}
