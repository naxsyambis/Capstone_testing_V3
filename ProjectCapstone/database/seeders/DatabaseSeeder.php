<?php

namespace Database\Seeders;

use App\Models\Anak;
use App\Models\Materi;
use App\Models\ParentingMission;
use App\Models\PertanyaanAssessment;
use App\Models\PertanyaanScreening;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Demo
        User::updateOrCreate(
            ['email' => 'admin@vidyaparent.test'],
            [
                'nama_lengkap'   => 'Admin VidyaParent',
                'nama_panggilan' => 'Admin',
                'password'       => Hash::make('Admin123!'),
                'role'           => 'admin',
            ]
        );

        // 2. Akun Orang Tua Demo + Data Anak
        $parent = User::updateOrCreate(
            ['email' => 'orangtua@vidyaparent.test'],
            [
                'nama_lengkap'   => 'Rina Kartika',
                'nama_panggilan' => 'Bunda Rina',
                'nomor_hp'       => '081234567890',
                'usia_orang_tua' => 29,
                'password'       => Hash::make('Parent123!'),
                'role'           => 'orang_tua',
            ]
        );

        Anak::updateOrCreate(
            ['id_user' => $parent->id_user, 'nama' => 'Arka Pratama'],
            [
                'tanggal_lahir' => now()->subMonths(10)->toDateString(), // Usia 10 bulan (BPSC)
                'jenis_kelamin' => 'L',
                'catatan'       => 'Dummy data anak usia bayi untuk demo screening BPSC.',
            ]
        );

        Anak::updateOrCreate(
            ['id_user' => $parent->id_user, 'nama' => 'Nadia Putri'],
            [
                'tanggal_lahir' => now()->subMonths(30)->toDateString(), // Usia 30 bulan (PPSC)
                'jenis_kelamin' => 'P',
                'catatan'       => 'Dummy data anak usia prasekolah untuk demo screening PPSC.',
            ]
        );

        // 3. Contoh Materi, Quiz, & Parenting Mission Demo
        $materi = Materi::firstOrCreate(
            ['judul' => 'Komunikasi Empatik untuk Anak Usia Dini'],
            [
                'kategori_target' => 'umum',
                'tipe_konten'     => 'artikel',
                'ringkasan'       => 'Panduan dasar membangun komunikasi hangat dan responsif bersama anak.',
                'isi_artikel'     => 'Komunikasi empatik membantu anak mengenali dan mengelola emosinya sejak dini.',
                'durasi_menit'    => 5,
            ]
        );

        $quiz = Quiz::firstOrCreate(
            ['id_materi' => $materi->id_materi],
            [
                'judul_quiz'        => 'Kuis Komunikasi Empatik',
                'deskripsi'         => 'Evaluasi pemahaman materi komunikasi anak usia dini.',
                'batas_waktu_menit' => 10,
                'min_skor_lulus'    => 70,
            ]
        );

        $quiz->pertanyaan()->firstOrCreate(
            ['teks_pertanyaan' => 'Respons terbaik saat anak tantrum karena kecewa adalah...'],
            [
                'pilihan_a'     => 'Memvalidasi perasaan anak dengan tenang sebelum memberi arahan',
                'pilihan_b'     => 'Memarahi anak agar langsung diam',
                'pilihan_c'     => 'Mengabaikan anak sepenuhnya tanpa penjelasan',
                'pilihan_d'     => 'Mengancam anak dengan hukuman fisik',
                'kunci_jawaban' => 'a',
                'urutan'        => 1,
            ]
        );

        ParentingMission::firstOrCreate(
            ['judul_misi' => 'Peluk & Validasi Perasaan Harian'],
            [
                'id_materi'        => $materi->id_materi,
                'deskripsi'        => 'Luangkan 10 menit tanpa gawai untuk mendengarkan cerita atau merespons ekspresi anak.',
                'poin'             => 20,
                'tenggat_hari'     => 1,
                'badge_reward'     => 'Pendengar Hangat',
                'usia_min_bulan'   => 1,
                'usia_maks_bulan'  => 65,
                'sumber_aktivitas' => 'ASQ:SE-2',
            ]
        );
    }
}