<?php

namespace Database\Seeders;

use App\Models\Materi;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class MateriContentSeeder extends Seeder
{
    /**
     * Seed contoh materi lengkap: Artikel, PDF (artikel panjang), dan Video YouTube.
     */
    public function run(): void
    {
        $daftarMateri = [
            // 1. ARTIKEL
            [
                'judul'           => 'Mengenali dan Memvalidasi Emosi Anak Sejak Dini',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => null,
                'ringkasan'       => 'Memvalidasi emosi anak bukan berarti menyetujui perilaku buruknya, melainkan membantu anak merasa dipahami sehingga lebih mudah diajak bekerja sama.',
                'isi_artikel'     => "## Mengapa Validasi Emosi Penting?\n\nSaat anak menangis atau marah, otak emosionalnya sedang aktif sehingga sulit menerima nasihat panjang. Dengan mengakui perasaannya terlebih dahulu, anak merasa aman dan perlahan mampu menenangkan diri.\n\n### 3 Langkah Praktis Validasi Emosi\n1. **Sebutkan perasaannya**: \"Kamu kesal ya karena mainannya harus dirapikan sekarang.\"\n2. **Beri ruang tenang sejenak**: Dampingi tanpa menghakimi atau membentak.\n3. **Arahkan ke solusi atau batasan**: \"Boleh marah, tapi tidak boleh melempar barang. Yuk kita masukkan baloknya ke kotak bersama-sama.\"",
                'referensi'       => 'Siegel, D. J., & Bryson, T. P. (2012). The Whole-Brain Child.',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Validasi Emosi Anak',
                    'deskripsi'         => 'Evaluasi pemahaman tentang cara merespons emosi anak secara suportif.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa langkah pertama yang sebaiknya dilakukan orang tua saat anak sedang tantrum?',
                            'pilihan_a'       => 'Langsung memberi hukuman agar cepat diam.',
                            'pilihan_b'       => 'Mengakui dan menamai perasaan anak dengan tenang.',
                            'pilihan_c'       => 'Memberi ceramah panjang tentang aturan rumah.',
                            'pilihan_d'       => 'Mengabaikan anak sepanjang hari.',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apakah memvalidasi emosi berarti membolehkan semua perilaku anak?',
                            'pilihan_a'       => 'Ya, semua perilaku harus dibiarkan.',
                            'pilihan_b'       => 'Tidak, perasaan diterima namun batasan perilaku tetap dijaga.',
                            'pilihan_c'       => 'Hanya berlaku untuk anak di atas 5 tahun.',
                            'pilihan_d'       => 'Hanya dilakukan jika anak meminta maaf.',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],

            // 2. PDF / ARTIKEL PANJANG
            [
                'judul'           => 'Panduan Lengkap Disiplin Positif Tanpa Membentak',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'pdf',
                'url_video'       => null,
                // Ganti URL di bawah jika sudah mengunggah file PDF ke storage/app/public/materi/
                'url_pdf'         => 'https://www.unicef.org/parenting/child-care/how-discipline-your-child-smart-and-healthy-way',
                'ringkasan'       => 'Panduan komprehensif mengenai penerapan disiplin positif: menetapkan aturan yang jelas, konsekuensi logis, dan komunikasi penuh hormat.',
                'isi_artikel'     => "## Pengantar Disiplin Positif\n\nDisiplin berasal dari kata *disciplina* yang berarti mengajar atau membimbing, bukan menghukum. Tujuan disiplin positif adalah membantu anak mengembangkan pengendalian diri, tanggung jawab, dan keterampilan memecahkan masalah.\n\n### Prinsip Utama Disiplin Positif\n1. **Hangat sekaligus Tegas**: Orang tua menghormati perasaan anak sekaligus menjaga aturan tetap konsisten.\n2. **Fokus pada Solusi, Bukan Rasa Malu**: Alih-alih melabeli anak \"nakal\", ajak anak memperbaiki kesalahan (misalnya mengelap air yang tumpah).\n3. **Konsistensi Rutinitas**: Anak usia dini merasa aman ketika jadwal makan, bermain, dan tidur dapat diprediksi.\n4. **Teladan Orang Tua**: Anak belajar regulasi emosi paling banyak dari cara orang tua merespons stres.\n\n### Contoh Kalimat Pengganti Bentakan\n- Alih-alih *\"Jangan lari-lari nanti jatuh!\"* → gunakan *\"Di dalam rumah kita berjalan pelan ya, supaya aman.\"*\n- Alih-alih *\"Berhenti menangis sekarang!\"* → gunakan *\"Ibu lihat kamu kecewa. Ibu di sini kalau kamu butuh pelukan.\"*",
                'referensi'       => 'UNICEF Parenting & Positive Discipline Association.',
                'durasi_menit'    => 12,
                'quiz'            => null,
            ],

            // 3. VIDEO YOUTUBE
            [
                'judul'           => 'Video: Cara Membangun Kelekatan Aman (Secure Attachment) dengan Anak',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'video',
                // Ganti link YouTube sesuai video edukasi pilihan tim
                'url_video'       => 'https://www.youtube.com/watch?v=WjOowWxOXCg',
                'url_pdf'         => null,
                'ringkasan'       => 'Penjelasan visual tentang pentingnya respons orang tua yang konsisten dan hangat dalam membentuk rasa aman emosional anak.',
                'isi_artikel'     => "## Poin Utama Video\n\n- **Hadir Penuh (Serve and Return)**: Respons cepat dan hangat terhadap tangisan, ocehan, atau pertanyaan anak membangun koneksi otak yang sehat.\n- **Batasan yang Aman**: Anak tetap membutuhkan struktur dan aturan sederhana agar merasa terlindungi.",
                'referensi'       => 'Center on the Developing Child, Harvard University.',
                'durasi_menit'    => 5,
                'quiz'            => null,
            ],

            // 4. VIDEO YOUTUBE (Pola Asuh Demokratis)
            [
                'judul'           => 'Video: Mengubah Tantrum Menjadi Momen Belajar Emosi',
                'kategori_target' => 'umum',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=xQ6h4vL7s6w',
                'url_pdf'         => null,
                'ringkasan'       => 'Strategi praktis menghadapi tantrum di rumah maupun di tempat umum dengan tetap tenang dan terhubung secara emosional.',
                'isi_artikel'     => "## Menghadapi Tantrum dengan Tenang\n\n1. Pastikan keselamatan anak terlebih dahulu.\n2. Turunkan nada suara dan sejajarkan posisi tubuh dengan mata anak.\n3. Setelah badai emosi reda, baru diskusikan perilaku yang diharapkan.",
                'referensi'       => 'ASQ:SE-2 Learning Activities & Positive Parenting.',
                'durasi_menit'    => 6,
                'quiz'            => null,
            ],
        ];

        foreach ($daftarMateri as $item) {
            $quizData = $item['quiz'] ?? null;
            unset($item['quiz']);

            $materi = Materi::firstOrCreate(
                ['judul' => $item['judul']],
                $item
            );

            if ($quizData && ! $materi->quiz) {
                $pertanyaan = $quizData['pertanyaan'] ?? [];
                unset($quizData['pertanyaan']);

                $quiz = Quiz::create(array_merge($quizData, [
                    'id_materi' => $materi->id_materi,
                ]));

                if (! empty($pertanyaan)) {
                    $quiz->pertanyaan()->createMany($pertanyaan);
                }
            }
        }
    }
}
