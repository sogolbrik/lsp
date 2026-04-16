<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KegiatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kegiatan::create([
            'judul' => 'Upacara Bendera Hari Senin',
            'deskripsi' => 'Kegiatan rutin setiap hari Senin untuk menanamkan kedisiplinan dan rasa nasionalisme siswa.',
            'tanggal' => '2026-04-07',
            'gambar' => 'kegiatan/melambai.png',
        ]);

        Kegiatan::create([
            'judul' => 'Lomba Kebersihan Kelas',
            'deskripsi' => 'Kompetisi antar kelas untuk menjaga kebersihan dan kerapian lingkungan sekolah.',
            'tanggal' => '2026-04-10',
            'gambar' => 'kegiatan/melambai.png',
        ]);

        Kegiatan::create([
            'judul' => 'Workshop Web Development',
            'deskripsi' => 'Pelatihan dasar pembuatan website untuk siswa jurusan RPL.',
            'tanggal' => '2026-04-12',
            'gambar' => 'kegiatan/melambai.png',
        ]);

        Kegiatan::create([
            'judul' => 'Praktik Tata Boga',
            'deskripsi' => 'Siswa jurusan Tataboga melakukan praktik memasak menu khas Indonesia.',
            'tanggal' => '2026-04-14',
            'gambar' => 'kegiatan/melambai.png',
        ]);

        Kegiatan::create([
            'judul' => 'Simulasi Perhotelan',
            'deskripsi' => 'Siswa jurusan Perhotelan melakukan simulasi pelayanan tamu hotel.',
            'tanggal' => '2026-04-15',
            'gambar' => 'kegiatan/melambai.png',
        ]);

        Kegiatan::create([
            'judul' => 'Class Meeting',
            'deskripsi' => 'Kegiatan antar kelas setelah ujian dengan berbagai lomba menarik.',
            'tanggal' => '2026-04-18',
            'gambar' => 'kegiatan/melambai.png',
        ]);

        Kegiatan::create([
            'judul' => 'Kunjungan Industri',
            'deskripsi' => 'Kegiatan belajar langsung ke perusahaan untuk menambah wawasan siswa.',
            'tanggal' => '2026-04-20',
            'gambar' => 'kegiatan/melambai.png',
        ]);

        Kegiatan::create([
            'judul' => 'Peringatan Hari Kartini',
            'deskripsi' => 'Kegiatan memperingati Hari Kartini dengan lomba busana adat.',
            'tanggal' => '2026-04-21',
            'gambar' => 'kegiatan/melambai.png',
        ]);

        Kegiatan::create([
            'judul' => 'Ekstrakurikuler Futsal',
            'deskripsi' => 'Latihan rutin ekstrakurikuler futsal untuk meningkatkan kemampuan siswa.',
            'tanggal' => '2026-04-23',
            'gambar' => 'kegiatan/melambai.png',
        ]);

        Kegiatan::create([
            'judul' => 'Bakti Sosial',
            'deskripsi' => 'Kegiatan sosial untuk membantu masyarakat sekitar yang membutuhkan.',
            'tanggal' => '2026-04-25',
            'gambar' => 'kegiatan/melambai.png',
        ]);
    }
}
