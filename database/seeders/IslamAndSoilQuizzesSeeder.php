<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class IslamAndSoilQuizzesSeeder extends Seeder
{
    /**
     * Quiz definitions shared by seeder and JSON export.
     */
    public static function definitions(): array
    {
        return [
            [
                'title' => 'Agama Islam',
                'description' => 'Kuis komprehensif seputar Rukun Islam, Rukun Iman, Al-Qur\'an, Sirah Nabawiyah, dan Fiqih dasar (20 Soal).',
                'category' => 'Agama Islam',
                'questions' => [
                    ['q' => 'Rukun Islam yang pertama adalah...', 'a' => 'Mengucapkan dua kalimat syahadat', 'b' => 'Mendirikan salat', 'c' => 'Menunaikan zakat', 'd' => 'Berpuasa di bulan Ramadan', 'correct' => 'A'],
                    ['q' => 'Jumlah Rukun Iman dalam ajaran Islam adalah...', 'a' => '4', 'b' => '5', 'c' => '6', 'd' => '7', 'correct' => 'C'],
                    ['q' => 'Kitab suci yang diturunkan kepada Nabi Dawud AS adalah...', 'a' => 'Taurat', 'b' => 'Zabur', 'c' => 'Injil', 'd' => 'Al-Qur\'an', 'correct' => 'B'],
                    ['q' => 'Malaikat yang bertugas menyampaikan wahyu kepada para nabi dan rasul adalah...', 'a' => 'Mikail', 'b' => 'Israfil', 'c' => 'Izrail', 'd' => 'Jibril', 'correct' => 'D'],
                    ['q' => 'Surat pertama dalam urutan mushaf Al-Qur\'an adalah...', 'a' => 'Al-Baqarah', 'b' => 'Al-Fatihah', 'c' => 'Al-Ikhlas', 'd' => 'An-Nas', 'correct' => 'B'],
                    ['q' => 'Wahyu pertama yang diterima Nabi Muhammad SAW di Gua Hira adalah surat...', 'a' => 'Al-Fatihah ayat 1-7', 'b' => 'Al-Muddatstsir ayat 1-5', 'c' => 'Al-\'Alaq ayat 1-5', 'd' => 'Al-Muzzammil ayat 1-5', 'correct' => 'C'],
                    ['q' => 'Jumlah rakaat salat wajib (fardu) dalam sehari semalam adalah...', 'a' => '15 rakaat', 'b' => '17 rakaat', 'c' => '19 rakaat', 'd' => '21 rakaat', 'correct' => 'B'],
                    ['q' => 'Salat sunah yang dilakukan untuk meminta turunnya hujan disebut salat...', 'a' => 'Istikharah', 'b' => 'Istisqa', 'c' => 'Kusuf', 'd' => 'Tasbih', 'correct' => 'B'],
                    ['q' => 'Zakat yang wajib dikeluarkan oleh setiap muslim menjelang Hari Raya Idulfitri berupa makanan pokok disebut...', 'a' => 'Zakat mal', 'b' => 'Zakat fitrah', 'c' => 'Infak', 'd' => 'Sedekah', 'correct' => 'B'],
                    ['q' => 'Berikut ini merupakan golongan penerima zakat (mustahik) menurut QS. At-Taubah ayat 60, kecuali...', 'a' => 'Fakir', 'b' => 'Miskin', 'c' => 'Ibnu Sabil', 'd' => 'Orang kaya raya', 'correct' => 'D'],
                    ['q' => 'Peristiwa perjalanan Nabi Muhammad SAW dari Masjidil Haram ke Masjidil Aqsa lalu naik ke Sidratul Muntaha disebut...', 'a' => 'Hijrah', 'b' => 'Fathu Makkah', 'c' => 'Isra Mikraj', 'd' => 'Haji Wada', 'correct' => 'C'],
                    ['q' => 'Sahabat Nabi Muhammad SAW yang mendapat gelar Ash-Shiddiq adalah...', 'a' => 'Umar bin Khattab', 'b' => 'Utsman bin Affan', 'c' => 'Ali bin Abi Thalib', 'd' => 'Abu Bakar', 'correct' => 'D'],
                    ['q' => 'Perang besar pertama dalam sejarah Islam yang terjadi pada 17 Ramadan tahun 2 Hijriah adalah...', 'a' => 'Perang Uhud', 'b' => 'Perang Badar', 'c' => 'Perang Khandaq', 'd' => 'Perang Tabuk', 'correct' => 'B'],
                    ['q' => 'Bulan ke-9 dalam kalender Hijriah di mana umat Islam diwajibkan berpuasa adalah...', 'a' => 'Syakban', 'b' => 'Ramadan', 'c' => 'Syawal', 'd' => 'Zulhijah', 'correct' => 'B'],
                    ['q' => 'Salah satu rukun haji berupa berdiam diri di Padang Arafah pada tanggal 9 Zulhijah disebut...', 'a' => 'Tawaf', 'b' => 'Sai', 'c' => 'Wukuf', 'd' => 'Tahalul', 'correct' => 'C'],
                    ['q' => 'Sifat wajib bagi rasul yang berarti dapat dipercaya adalah...', 'a' => 'Shiddiq', 'b' => 'Amanah', 'c' => 'Tabligh', 'd' => 'Fathanah', 'correct' => 'B'],
                    ['q' => 'Hukum bacaan tajwid apabila nun sukun atau tanwin bertemu huruf ya (ي), nun (ن), mim (م), atau wau (و) adalah...', 'a' => 'Izhar Halqi', 'b' => 'Idgham Bighunnah', 'c' => 'Iqlab', 'd' => 'Ikhfa Haqiqi', 'correct' => 'B'],
                    ['q' => 'Air yang suci dan menyucikan untuk bersuci (berwudu) disebut air...', 'a' => 'Mutanajis', 'b' => 'Musta\'mal', 'c' => 'Mutlak', 'd' => 'Musyammas', 'correct' => 'C'],
                    ['q' => 'Nabi yang diberi mukjizat mampu membelah Laut Merah dengan izin Allah SWT adalah...', 'a' => 'Nabi Musa AS', 'b' => 'Nabi Ibrahim AS', 'c' => 'Nabi Nuh AS', 'd' => 'Nabi Sulaiman AS', 'correct' => 'A'],
                    ['q' => 'Surat terpanjang dalam Al-Qur\'an yang memiliki 286 ayat adalah...', 'a' => 'Ali \'Imran', 'b' => 'An-Nisa', 'c' => 'Al-Baqarah', 'd' => 'Al-Maidah', 'correct' => 'C'],
                ],
            ],
            [
                'title' => 'Ilmu Tanah',
                'description' => 'Uji pemahamanmu tentang tekstur, kesuburan, pH, KTK, klasifikasi ordo tanah, dan konservasi lahan (20 Soal).',
                'category' => 'Ilmu Tanah',
                'questions' => [
                    ['q' => 'Tiga fraksi mineral utama penyusun tekstur tanah adalah...', 'a' => 'Kerikil, pasir, dan humus', 'b' => 'Pasir, debu, dan liat', 'c' => 'Pasir, kapur, dan batu', 'd' => 'Debu, gambut, dan mineral', 'correct' => 'B'],
                    ['q' => 'Lapisan tanah paling atas yang kaya akan bahan organik dan aktivitas organisme disebut horizon...', 'a' => 'Horizon O / A', 'b' => 'Horizon B', 'c' => 'Horizon C', 'd' => 'Horizon R', 'correct' => 'A'],
                    ['q' => 'Lima faktor pembentuk tanah menurut Hans Jenny meliputi iklim, organisme, bahan induk, topografi, dan...', 'a' => 'Tekanan udara', 'b' => 'Waktu', 'c' => 'Kedalaman laut', 'd' => 'Gaya magnet', 'correct' => 'B'],
                    ['q' => 'Fraksi tanah dengan ukuran partikel paling halus (< 0,002 mm) dan luas permukaan spesifik tinggi adalah...', 'a' => 'Pasir kasar', 'b' => 'Pasir halus', 'c' => 'Debu (silt)', 'd' => 'Liat (clay)', 'correct' => 'D'],
                    ['q' => 'Kemampuan tanah untuk menjerap dan mempertukarkan kation-kation hara bermuatan positif disebut...', 'a' => 'Kejenuhan Basa', 'b' => 'Kapasitas Tukar Kation (KTK)', 'c' => 'Daya Hantar Listrik', 'd' => 'Bobot Isi Tanah', 'correct' => 'B'],
                    ['q' => 'Kisaran pH tanah yang umumnya paling ideal untuk ketersediaan sebagian besar unsur hara tanaman adalah...', 'a' => '3,0 - 4,0', 'b' => '4,0 - 5,0', 'c' => '6,0 - 7,0', 'd' => '8,5 - 9,5', 'correct' => 'C'],
                    ['q' => 'Bahan yang umum digunakan untuk menaikkan pH tanah masam (pengapuran) adalah...', 'a' => 'Belerang (sulfur)', 'b' => 'Dolomit / Kalsit (CaCO3)', 'c' => 'Urea', 'd' => 'ZA (Amonium Sulfat)', 'correct' => 'B'],
                    ['q' => 'Unsur hara makro primer yang paling dibutuhkan tanaman dalam jumlah besar adalah...', 'a' => 'Fe, Mn, Zn', 'b' => 'N, P, K', 'c' => 'B, Cu, Mo', 'd' => 'Na, Si, Cl', 'correct' => 'B'],
                    ['q' => 'Tanah subur yang berkembang dari bahan induk abu vulkanik di daerah pegunungan berapi termasuk ordo...', 'a' => 'Andisol', 'b' => 'Histosol', 'c' => 'Vertisol', 'd' => 'Spodosol', 'correct' => 'A'],
                    ['q' => 'Ordo tanah yang tersusun terutama dari akumulasi bahan organik (tanah gambut) disebut...', 'a' => 'Oxisol', 'b' => 'Entisol', 'c' => 'Histosol', 'd' => 'Alfisol', 'correct' => 'C'],
                    ['q' => 'Tanah liat berat yang mengembang saat basah serta mengkerut dan retak lebar saat kering adalah ciri khas ordo...', 'a' => 'Andisol', 'b' => 'Vertisol', 'c' => 'Inceptisol', 'd' => 'Mollisol', 'correct' => 'B'],
                    ['q' => 'Bagian bahan organik tanah yang telah terdekomposisi lanjut, berwarna gelap, dan meningkatkan KTK tanah disebut...', 'a' => 'Lignin segar', 'b' => 'Humus', 'c' => 'Kuarsa', 'd' => 'Feldspar', 'correct' => 'B'],
                    ['q' => 'Perbandingan massa padatan tanah kering oven terhadap volume total tanah termasuk ruang porinya disebut...', 'a' => 'Particle density', 'b' => 'Bobot isi (bulk density)', 'c' => 'Porositas total', 'd' => 'Kadar air gravimetrik', 'correct' => 'B'],
                    ['q' => 'Kondisi kadar air tanah setelah air gravitasi berhenti mengalir ke bawah (sekitar 2-3 hari setelah jenuh) disebut...', 'a' => 'Titik layu permanen', 'b' => 'Kapasitas lapang', 'c' => 'Kadar air higroskopis', 'd' => 'Kejenuhan penuh', 'correct' => 'B'],
                    ['q' => 'Batas kadar air tanah ketika tanaman layu dan tidak dapat pulih kembali pada lingkungan jenuh uap air disebut...', 'a' => 'Kapasitas lapang', 'b' => 'Air tersedia', 'c' => 'Titik layu permanen', 'd' => 'Air kapiler', 'correct' => 'C'],
                    ['q' => 'Horizon tanah yang merupakan zona akumulasi (iluviasi) liat, besi, aluminium, atau humus dari lapisan atas adalah...', 'a' => 'Horizon E', 'b' => 'Horizon B', 'c' => 'Horizon C', 'd' => 'Horizon R', 'correct' => 'B'],
                    ['q' => 'Warna tanah yang kemerahan atau kecokelatan cerah umumnya menunjukkan drainase baik dan kandungan oksida...', 'a' => 'Mangan tereduksi', 'b' => 'Besi teroksidasi (Fe3+)', 'c' => 'Natrium karbonat', 'd' => 'Sulfida tereduksi', 'correct' => 'B'],
                    ['q' => 'Teknik konservasi tanah mekanis dengan membuat bidang olah bertingkat di lahan miring untuk menekan erosi disebut...', 'a' => 'Mulsa', 'b' => 'Terasering', 'c' => 'Tumpangsari', 'd' => 'Rotasi tanaman', 'correct' => 'B'],
                    ['q' => 'Alat standar yang digunakan di laboratorium maupun lapangan untuk mengukur pH suspensi tanah adalah...', 'a' => 'Hidrometer', 'b' => 'pH meter', 'c' => 'Permeameter', 'd' => 'Penetrometer', 'correct' => 'B'],
                    ['q' => 'Tanah merah masam berpelapukan lanjut dengan pencucian basa kuat di daerah tropika basah termasuk ordo...', 'a' => 'Aridisol', 'b' => 'Gelisol', 'c' => 'Oxisol', 'd' => 'Histosol', 'correct' => 'C'],
                ],
            ],
        ];
    }

    /**
     * Seed the Agama Islam and Ilmu Tanah quizzes (20 questions each).
     */
    public function run(): void
    {
        $creator = User::where('role', 'admin')->first() ?? User::first();
        if (!$creator) {
            return;
        }

        foreach (self::definitions() as $quizData) {
            $quiz = Quiz::firstOrCreate(
                ['title' => $quizData['title']],
                [
                    'description' => $quizData['description'],
                    'category' => $quizData['category'],
                    'status' => 'approved',
                    'created_by' => $creator->id,
                ]
            );

            if ($quiz->questions()->count() === 0) {
                foreach ($quizData['questions'] as $q) {
                    Question::create([
                        'quiz_id' => $quiz->id,
                        'question_text' => $q['q'],
                        'question_type' => 'multiple_choice',
                        'option_a' => $q['a'],
                        'option_b' => $q['b'],
                        'option_c' => $q['c'],
                        'option_d' => $q['d'],
                        'correct_option' => $q['correct'],
                        'timer_seconds' => 30,
                    ]);
                }
            }
        }
    }
}
