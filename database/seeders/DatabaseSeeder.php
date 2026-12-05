<?php

namespace Database\Seeders;

use App\Models\Discussion;
use App\Models\Module;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'mraafi122@gmail.com'],
            [
                'name' => 'rapi',
                'password' => Hash::make('password123'),
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'admin@agrilens.id'],
            [
                'name' => 'Admin AgriLens',
                'password' => Hash::make('password123'),
            ]
        );

        $modulesData = [
            [
                'user_id' => $admin->id,
                'image' => '/storage/uploads/modules/img_1780051235867_sdlq2vl27x9.png',
                'title' => 'Cabai',
                'category' => 'Panduan Menanam',
                'short_desc' => 'Dari biji hingga panen melimpah. Kuasai semua langkah penting untuk menumbuhkan cabai yang sehat dan produktif di kebun Anda.',
                'long_desc' => 'Cabai merupakan tanaman buah yang banyak digunakan sebagai bumbu masakan di Indonesia. Cabai memiliki tingkat nilai ekonomi tinggi dan cocok ditanam di pekarangan, polybag, maupun lahan.',
                'benefits' => "Berikut beberapa manfaat utama cabai:\n• Kaya vitamin C dan antioksidan.\n• Mengandung kapsaisin yang baik untuk metabolisme.\n• Memiliki nilai ekonomi tinggi di pasar.\n• Dapat dibudidayakan di lahan sempit maupun polybag.\n• Menjadi komoditas hortikultura unggulan rumah tangga.",
                'planting_steps' => "Berikut langkah-langkah budidaya cabai yang dapat dilakukan:\n1. Pilih benih cabai berkualitas.\n2. Semai benih pada media tanah dan kompos.\n3. Pindahkan bibit ke polybag atau bedengan setelah berdaun 4–5 helai.\n4. Lakukan penyiraman secara rutin.\n5. Berikan pupuk dasar dan pupuk susulan secara berkala.\n6. Kendalikan gulma dan hama secara terpadu.\n7. Panen saat buah cabai matang sesuai varietas.",
                'care_tips' => 'Hindari penyiraman berlebih karena tanah terlalu basah bisa menyebabkan akar membusuk. Letakkan tanaman di tempat yang mendapat sinar matahari 6–8 jam sehari untuk hasil terbaik.',
            ],
            [
                'user_id' => $admin->id,
                'image' => '/storage/uploads/modules/img_1780051873665_r7alnsodm1k.png',
                'title' => 'Pisang',
                'category' => 'Panduan Menanam',
                'short_desc' => 'Pisang adalah tanaman buah tropis yang mudah dibudidayakan dan memiliki produktivitas tinggi sepanjang tahun.',
                'long_desc' => 'Pisang merupakan salah satu komoditas buah penting di Indonesia. Tanaman ini dapat tumbuh pada berbagai jenis tanah dengan drainase baik dan sangat potensial untuk dikembangkan di pekarangan maupun kebun produktif.',
                'benefits' => "Berikut beberapa manfaat utama pisang:\n• Sumber energi dan kalium alami.\n• Mengandung serat yang membantu pencernaan.\n• Kaya vitamin B6 dan antioksidan.\n• Seluruh bagian tanaman dapat dimanfaatkan.\n• Permintaan pasar stabil sepanjang tahun.",
                'planting_steps' => "Berikut langkah-langkah budidaya pisang yang dapat dilakukan:\n1. Pilih anakan atau bibit kultur jaringan yang sehat.\n2. Buat lubang tanam ukuran 50x50x50 cm.\n3. Campurkan tanah galian dengan pupuk kandang matang.\n4. Tanam bibit tegak lurus dan padatkan tanah di sekitarnya.\n5. Lakukan penyiraman rutin terutama di musim kemarau.\n6. Bersihkan daun kering dan atur jumlah anakan.\n7. Panen saat buah sudah tua dan berisi.",
                'care_tips' => 'Pastikan lahan memiliki drainase yang baik agar akar tidak tergenang. Lakukan penyiangan gulma dan pemangkasan daun tua untuk mencegah penyakit layu.',
            ],
            [
                'user_id' => $admin->id,
                'image' => '/storage/uploads/modules/img_1780051905652_3wlnjb6rrb2.png',
                'title' => 'Jagung',
                'category' => 'Panduan Menanam',
                'short_desc' => 'Jagung adalah tanaman pangan yang menghasilkan biji sebagai sumber karbohidrat, pakan ternak, dan bahan baku industri.',
                'long_desc' => 'Jagung merupakan salah satu komoditas pertanian penting di Indonesia. Tanaman ini dapat tumbuh pada berbagai jenis tanah dan memiliki masa panen relatif singkat, sekitar 90–120 hari setelah tanam. Selain digunakan sebagai bahan makanan pokok di beberapa daerah, jagung juga dimanfaatkan sebagai bahan baku industri makanan, pakan ternak, dan bioenergi.',
                'benefits' => "Berikut beberapa manfaat utama jagung:\n• Sumber karbohidrat yang baik.\n• Mengandung serat yang membantu pencernaan.\n• Kaya vitamin B dan antioksidan.\n• Digunakan sebagai pakan ternak.\n• Menjadi bahan baku berbagai produk makanan dan industri.",
                'planting_steps' => "Berikut langkah-langkah budidaya jagung yang dapat dilakukan:\n1. Pilih benih jagung berkualitas.\n2. Olah tanah dan buat bedengan jika diperlukan.\n3. Tanam benih dengan jarak tanam yang sesuai.\n4. Lakukan penyiraman secara rutin.\n5. Berikan pupuk dasar dan pupuk susulan.\n6. Kendalikan gulma dan hama secara berkala.\n7. Panen saat tongkol matang dan biji mengeras.",
                'care_tips' => 'Untuk mendapatkan hasil panen jagung yang optimal, tanaman perlu dirawat secara rutin sejak masa pertumbuhan awal hingga panen. Pastikan tanaman memperoleh sinar matahari penuh dan hindari genangan air.',
            ],
            [
                'user_id' => $admin->id,
                'image' => 'https://youtu.be/YRHcpHWtf6A?si=4cMn3_I4v7X6EzbJ',
                'title' => 'Pupuk Kompos dari Daun Kering',
                'category' => 'Panduan Membuat Pupuk',
                'short_desc' => 'Panduan pembuatan pupuk kompos organik ramah lingkungan berbahan dasar daun kering.',
                'long_desc' => 'Pupuk kompos dari daun kering merupakan pupuk organik yang dibuat melalui proses penguraian bahan-bahan alami oleh mikroorganisme. Kompos ini bermanfaat untuk meningkatkan kesuburan tanah, memperbaiki struktur tanah, meningkatkan daya serap air, serta menyediakan unsur hara yang dibutuhkan tanaman.',
                'benefits' => "Ingredients (Bahan-bahan)\n• 5 kg daun kering\n• 1 kg tanah humus atau kompos jadi (sebagai starter)\n• 500 ml larutan EM4\n• 500 gram gula merah yang telah dilarutkan dalam 5 liter air\n• Air secukupnya untuk menjaga kelembapan\n• Sisa sayuran atau sampah organik dapur (opsional)",
                'planting_steps' => "Making Steps (Langkah Pembuatan)\n1. Kumpulkan daun kering dan cacah menjadi ukuran yang lebih kecil.\n2. Campurkan daun kering dengan tanah humus atau kompos jadi.\n3. Larutkan gula merah ke dalam air, kemudian campurkan dengan EM4.\n4. Siram larutan EM4 ke campuran daun secara perlahan sambil diaduk.\n5. Masukkan campuran ke dalam ember atau tong komposter.\n6. Tutup wadah dengan penutup yang masih memungkinkan sirkulasi udara.\n7. Aduk kompos setiap 3–5 hari sekali.\n8. Jaga kelembapan dengan menambahkan sedikit air jika kering.\n9. Setelah 4–8 minggu, kompos siap dipanen saat berwarna cokelat kehitaman dan bertekstur remah.",
                'care_tips' => "Tools (Alat yang Dibutuhkan)\n• Ember atau tong komposter\n• Sekop kecil\n• Sarung tangan\n• Pisau atau gunting untuk mencacah daun\n• Sprayer atau alat penyiram\n• Terpal atau penutup komposter\n• Pengaduk kayu",
            ],
            [
                'user_id' => $admin->id,
                'image' => 'https://youtu.be/wAhJvDH5b4k?si=jepz2cfmxSPNWXXm',
                'title' => 'Pupuk Organik Cair',
                'category' => 'Panduan Membuat Pupuk',
                'short_desc' => 'Cara membuat pupuk organik cair (POC) dari limbah sayuran dan buah rumah tangga.',
                'long_desc' => 'Pupuk Organik Cair (POC) adalah pupuk yang dibuat dari bahan-bahan organik yang difermentasi sehingga menghasilkan larutan kaya unsur hara. Pupuk ini mudah diserap oleh tanaman karena diaplikasikan langsung pada daun atau tanah.',
                'benefits' => "Ingredients (Bahan-bahan)\n• 2 kg sisa sayuran dan buah-buahan\n• 1 liter air cucian beras\n• 200 ml EM4\n• 250 gram gula merah\n• 5 liter air bersih\n• 500 gram daun hijau (opsional)",
                'planting_steps' => "Making Steps (Langkah Pembuatan)\n1. Potong kecil-kecil sisa sayuran, buah-buahan, dan daun hijau.\n2. Larutkan gula merah ke dalam air bersih hingga merata.\n3. Masukkan bahan organik ke dalam ember atau jerigen.\n4. Tambahkan air cucian beras dan larutan gula merah.\n5. Tuangkan EM4 lalu aduk seluruh bahan hingga rata.\n6. Tutup rapat wadah, buka sebentar setiap 2–3 hari untuk membuang gas.\n7. Fermentasikan di tempat teduh selama 10–14 hari.\n8. Saring larutan dan encerkan 1:10 sebelum diaplikasikan.",
                'care_tips' => "Tools (Alat yang Dibutuhkan)\n• Ember atau jerigen bertutup\n• Pisau atau gunting\n• Pengaduk kayu\n• Corong\n• Saringan kain\n• Botol penyimpanan\n• Sarung tangan",
            ],
            [
                'user_id' => $admin->id,
                'image' => 'https://youtu.be/70Mzo4LppLI?si=4pxT-MBN-hw3KwgO',
                'title' => 'Pupuk Organik dari Kotoran Kambing',
                'category' => 'Panduan Membuat Pupuk',
                'short_desc' => 'Pengolahan kotoran kambing menjadi pupuk organik matang kaya NPK untuk kesuburan tanah.',
                'long_desc' => 'Pupuk organik hasil olahan kotoran kambing merupakan pupuk alami yang dibuat melalui proses fermentasi atau pengomposan sehingga aman dan kaya unsur hara nitrogen (N), fosfor (P), dan kalium (K) bagi tanaman.',
                'benefits' => "Ingredients (Bahan-bahan)\n• 10 kg kotoran kambing kering\n• 2 kg sekam padi atau serbuk gergaji\n• 1 kg dedak halus\n• 200 ml EM4\n• 250 gram gula merah\n• 10 liter air bersih\n• 1 kg daun kering (opsional)",
                'planting_steps' => "Making Steps (Langkah Pembuatan)\n1. Siapkan kotoran kambing yang cukup kering dan bersih.\n2. Campurkan dengan sekam padi, dedak halus, dan daun kering.\n3. Larutkan gula merah dengan air dan tambahkan EM4.\n4. Siram larutan ke campuran bahan hingga kelembapan sekitar 30–40%.\n5. Masukkan ke wadah fermentasi dan tutup dengan terpal.\n6. Aduk setiap 3–4 hari sekali.\n7. Fermentasikan selama 2–4 minggu hingga tidak berbau menyengat dan teksturnya remah.",
                'care_tips' => "Tools (Alat yang Dibutuhkan)\n• Ember atau drum fermentasi\n• Sekop\n• Sarung tangan\n• Terpal atau plastik penutup\n• Pengaduk kayu\n• Timbangan\n• Sprayer atau alat penyiram",
            ],
        ];

        $createdModules = [];
        foreach ($modulesData as $moduleData) {
            $createdModules[] = Module::query()->firstOrCreate(
                ['title' => $moduleData['title']],
                $moduleData
            );
        }

        $newsData = [
            [
                'user_id' => $admin->id,
                'image' => '/storage/uploads/news/img_1780115526128_40r2poumqxk.jpg',
                'title' => 'Teknologi AI dan Drone Tingkatkan Produktivitas Pertanian Indonesia',
                'category' => 'Teknologi',
                'post_date' => '2026-05-30',
                'long_desc' => "Perkembangan teknologi kecerdasan buatan (Artificial Intelligence/AI) dan drone semakin memberikan dampak positif bagi sektor pertanian Indonesia. Berbagai perusahaan agritech dan institusi penelitian mulai mengembangkan solusi digital yang mampu membantu petani dalam memantau kondisi lahan secara real-time, mendeteksi serangan hama lebih cepat, serta mengoptimalkan penggunaan pupuk dan air.\n\nPenggunaan drone pertanian memungkinkan pemetaan lahan yang lebih akurat melalui citra udara beresolusi tinggi. Data yang diperoleh kemudian dianalisis menggunakan teknologi AI untuk mengidentifikasi tingkat kesehatan tanaman, kebutuhan nutrisi, dan potensi risiko gagal panen. Dengan pendekatan ini, petani dapat mengambil keputusan yang lebih tepat dan efisien.\n\nSelain itu, teknologi Internet of Things (IoT) juga mulai diterapkan melalui sensor tanah yang mampu mengukur kelembapan, suhu, dan kandungan unsur hara. Informasi tersebut dapat diakses langsung melalui aplikasi mobile sehingga petani dapat memantau kondisi lahan kapan saja dan di mana saja.",
            ],
            [
                'user_id' => $admin->id,
                'image' => '/storage/uploads/news/img_1780115782713_mdfwbo7ie8m.jpg',
                'title' => 'Harga Cabai Merah Naik 15% Akibat Cuaca Ekstrem di Sejumlah Daerah',
                'category' => 'Harga Pasar',
                'post_date' => '2026-05-30',
                'long_desc' => "Harga cabai merah di berbagai pasar tradisional mengalami kenaikan hingga 15% dalam dua pekan terakhir. Kenaikan harga ini dipicu oleh curah hujan tinggi yang menyebabkan penurunan hasil panen di sejumlah sentra produksi cabai di Indonesia.\n\nBerdasarkan laporan pedagang dan petani, pasokan cabai dari daerah penghasil utama mengalami penurunan akibat meningkatnya serangan penyakit tanaman serta terganggunya proses distribusi. Kondisi tersebut menyebabkan stok di pasar menjadi lebih terbatas dibandingkan permintaan masyarakat yang tetap tinggi.\n\nPemerintah daerah bersama dinas pertanian terus melakukan pemantauan terhadap perkembangan harga komoditas hortikultura serta memberikan pendampingan kepada petani untuk mengurangi dampak perubahan cuaca terhadap hasil panen.",
            ],
            [
                'user_id' => $admin->id,
                'image' => '/storage/uploads/news/img_1780116218336_lqeo34fvfq.jpg',
                'title' => 'Memasuki Musim Kemarau Basah, Petani Diimbau Atur Strategi Pola Tanam',
                'category' => 'Cuaca & Iklim',
                'post_date' => '2026-05-30',
                'long_desc' => "Fenomena kemarau basah yang diprediksi akan melanda sebagian besar wilayah sentra pangan di Indonesia menuntut para pelaku sektor agrikultur untuk lebih sigap dalam melakukan adaptasi lapangan. Kemarau basah membawa tantangan ganda berupa risiko serangan hama penyakit yang menyukai kelembapan tinggi serta potensi kerusakan fisik pada tanaman akibat curah hujan ekstrem.\n\nGuna mengantisipasi risiko gagal panen, pemerintah melalui dinas terkait mengimbau para petani untuk segera merombak strategi dan pola tanam tradisional. Langkah mitigasi yang direkomendasikan meliputi peralihan ke varietas benih yang lebih tahan terhadap genangan air, perbaikan sistem drainase lahan agar tidak terjadi pembusukan akar, serta diversifikasi komoditas yang adaptif.",
            ],
        ];

        foreach ($newsData as $item) {
            News::query()->firstOrCreate(
                ['title' => $item['title']],
                $item
            );
        }

        $discussionsData = [
            [
                'user_id' => $admin->id,
                'module_id' => $createdModules[0]->id ?? null,
                'content' => 'Bagaimana cara mencegah daun cabai keriting akibat serangan hama kutu daun di musim hujan?',
                'answer' => 'Gunakan perangkap kuning (yellow sticky trap), semprotkan pestisida nabati ekstrak bawang putih atau minyak mimba secara rutin pada pagi/sore hari, dan pastikan jarak tanam tidak terlalu rapat agar sirkulasi udara baik.',
            ],
            [
                'user_id' => $admin->id,
                'module_id' => $createdModules[3]->id ?? null,
                'content' => 'Berapa lama waktu ideal fermentasi kompos daun kering menggunakan EM4 hingga siap dipakai?',
                'answer' => 'Waktu fermentasi ideal berkisar 4–8 minggu dengan pengadukan setiap 3–5 hari sekali. Kompos siap digunakan jika warnanya sudah cokelat kehitaman, bertekstur remah, dan berbau seperti tanah hutan.',
            ],
            [
                'user_id' => null,
                'module_id' => $createdModules[2]->id ?? null,
                'content' => 'Apakah pupuk organik cair (POC) bisa langsung disemprotkan ke tanaman jagung muda tanpa pengenceran?',
                'answer' => null,
            ],
        ];

        foreach ($discussionsData as $discussion) {
            Discussion::query()->firstOrCreate(
                ['content' => $discussion['content']],
                $discussion
            );
        }
    }
}
