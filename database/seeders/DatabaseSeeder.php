<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use App\Models\Kinerja;
use App\Models\Syarat;
use App\Models\User;
use App\Services\ProgresService;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk demo. Angka kredit di bawah hanya contoh,
 * silakan ubah lewat halaman admin sesuai aturan sebenarnya.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Jenjang jabatan beserta syarat contoh (target total tiap jenjang)
        $jenjang = [
            ['Asisten Ahli', 1, 'Jenjang awal jabatan fungsional dosen.', []],
            ['Lektor', 2, 'Jenjang kedua jabatan fungsional dosen.', [
                ['Pendidikan', 'Pengajaran dan pembimbingan mahasiswa', 50],
                ['Penelitian', 'Publikasi jurnal / hasil penelitian', 30],
                ['Pengabdian', 'Kegiatan pengabdian kepada masyarakat', 10],
                ['Penunjang', 'Kegiatan penunjang tridharma', 10],
            ]],
            ['Lektor Kepala', 3, 'Jenjang ketiga jabatan fungsional dosen.', [
                ['Pendidikan', 'Pengajaran dan pembimbingan mahasiswa', 100],
                ['Penelitian', 'Publikasi jurnal terakreditasi', 60],
                ['Pengabdian', 'Kegiatan pengabdian kepada masyarakat', 20],
                ['Penunjang', 'Kegiatan penunjang tridharma', 20],
            ]],
            ['Guru Besar', 4, 'Jenjang tertinggi jabatan fungsional dosen.', [
                ['Pendidikan', 'Pengajaran dan pembimbingan mahasiswa', 150],
                ['Penelitian', 'Publikasi jurnal internasional bereputasi', 100],
                ['Pengabdian', 'Kegiatan pengabdian kepada masyarakat', 30],
                ['Penunjang', 'Kegiatan penunjang tridharma', 30],
            ]],
        ];

        $jabatan = [];
        foreach ($jenjang as [$nama, $urutan, $ket, $syarats]) {
            $jabatan[$urutan] = Jabatan::create(['nama' => $nama, 'urutan' => $urutan, 'keterangan' => $ket]);
            foreach ($syarats as [$kategori, $namaSyarat, $target]) {
                Syarat::create([
                    'jabatan_id' => $jabatan[$urutan]->id,
                    'kategori' => $kategori,
                    'nama' => $namaSyarat,
                    'target_kredit' => $target,
                ]);
            }
        }

        // Akun contoh (kata sandi seluruhnya: password)
        User::create([
            'name' => 'Admin Prodi', 'email' => 'admin@pilkom.test', 'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        User::create([
            'name' => 'Ketua Prodi', 'email' => 'pimpinan@pilkom.test', 'password' => 'password',
            'role' => User::ROLE_PIMPINAN, 'nip' => '197001012000011001',
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso', 'email' => 'budi@pilkom.test', 'password' => 'password',
            'role' => User::ROLE_DOSEN, 'nip' => '198001012005011001',
            'jabatan_id' => $jabatan[1]->id,
        ]);

        $sari = User::create([
            'name' => 'Sari Wulandari', 'email' => 'sari@pilkom.test', 'password' => 'password',
            'role' => User::ROLE_DOSEN, 'nip' => '198505052010012002',
            'jabatan_id' => $jabatan[1]->id,
        ]);

        // Budi: 60% menuju Lektor (40 + 20 dari total 100)
        $this->kinerja($budi, $jabatan[2], 'Pendidikan', 'Mengampu mata kuliah semester ganjil', 40);
        $this->kinerja($budi, $jabatan[2], 'Penelitian', 'Publikasi jurnal nasional', 20);

        // Sari: seluruh syarat Lektor sudah terpenuhi (100%)
        $this->kinerja($sari, $jabatan[2], 'Pendidikan', 'Mengampu mata kuliah dan membimbing skripsi', 50);
        $this->kinerja($sari, $jabatan[2], 'Penelitian', 'Publikasi jurnal terindeks', 30);
        $this->kinerja($sari, $jabatan[2], 'Pengabdian', 'Pelatihan untuk guru mitra', 10);
        $this->kinerja($sari, $jabatan[2], 'Penunjang', 'Panitia seminar nasional', 10);

        $progres = app(ProgresService::class);
        $progres->perbaruiNotifikasi($budi);
        $progres->perbaruiNotifikasi($sari);
    }

    private function kinerja(User $user, Jabatan $jabatan, string $kategori, string $judul, float $kredit): void
    {
        $syarat = Syarat::where('jabatan_id', $jabatan->id)->where('kategori', $kategori)->firstOrFail();

        Kinerja::create([
            'user_id' => $user->id,
            'syarat_id' => $syarat->id,
            'judul' => $judul,
            'angka_kredit' => $kredit,
            'tanggal' => now()->subDays(rand(10, 200))->toDateString(),
        ]);
    }
}
