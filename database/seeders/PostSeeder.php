<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Pemerintah Resmikan Jalur Kereta Cepat Baru Antarkota',
                'content' => "Pemerintah secara resmi meluncurkan jalur kereta cepat terbaru yang menghubungkan dua kota besar dengan waktu tempuh yang jauh lebih singkat. Proyek ini digadang-gadang mampu memangkas waktu perjalanan hingga separuh dari sebelumnya.\n\nMenteri Perhubungan menyampaikan bahwa proyek ini merupakan bagian dari upaya besar meningkatkan konektivitas antarwilayah sekaligus mendorong pertumbuhan ekonomi di sepanjang jalur yang dilalui. Uji coba operasional telah dilakukan selama beberapa pekan terakhir dan menunjukkan hasil yang memuaskan.\n\nMasyarakat menyambut antusias kehadiran moda transportasi baru ini, terlihat dari tingginya animo pemesanan tiket pada hari pertama peluncuran. Pemerintah menargetkan perluasan jalur ke beberapa kota lain dalam beberapa tahun ke depan.",
                'image' => 'https://picsum.photos/seed/kereta-cepat/900/540',
                'publisher' => 'Ardi Wicaksono',
                'category' => 'Nasional',
                'published' => 'yes',
                'published_at' => now()->subHours(2),
            ],
            [
                'title' => 'Startup Lokal Kembangkan Asisten Kecerdasan Buatan Berbahasa Daerah',
                'content' => "Sebuah startup teknologi dalam negeri berhasil mengembangkan asisten kecerdasan buatan yang mampu memahami dan merespons dalam berbagai bahasa daerah. Inovasi ini diklaim sebagai salah satu terobosan penting dalam pelestarian bahasa lokal melalui teknologi modern.\n\nTim pengembang menjelaskan bahwa model tersebut dilatih menggunakan ribuan jam data percakapan yang dikumpulkan secara etis dari berbagai komunitas. Produk ini rencananya akan dirilis secara bertahap mulai dari layanan pelanggan hingga aplikasi edukasi.\n\nPara pakar teknologi menilai langkah ini sebagai contoh baik bagaimana kecerdasan buatan dapat dimanfaatkan untuk memperkuat identitas budaya, bukan sekadar mengejar efisiensi bisnis semata.",
                'image' => 'https://picsum.photos/seed/ai-startup/900/540',
                'publisher' => 'Nadia Pratama',
                'category' => 'Teknologi',
                'published' => 'yes',
                'published_at' => now()->subHours(5),
            ],
            [
                'title' => 'Timnas Sepak Bola Amankan Tiket Semifinal Usai Menang Dramatis',
                'content' => "Tim nasional sepak bola berhasil melaju ke babak semifinal turnamen regional setelah menang dengan skor tipis pada laga penuh tekanan tadi malam. Gol kemenangan dicetak pada menit-menit akhir babak kedua melalui tendangan bebas yang mengecoh kiper lawan.\n\nPelatih tim menyampaikan apresiasi tinggi terhadap kerja keras para pemain yang tampil disiplin sepanjang laga meski sempat tertinggal lebih dulu. Ia menegaskan skuad akan langsung mempersiapkan strategi baru menghadapi lawan berikutnya yang dikenal memiliki lini serang tajam.\n\nRibuan suporter memadati area sekitar stadion untuk merayakan kemenangan ini, menandai euforia besar publik terhadap performa tim nasional musim ini.",
                'image' => 'https://picsum.photos/seed/timnas-bola/900/540',
                'publisher' => 'Fajar Ramadhan',
                'category' => 'Olahraga',
                'published' => 'yes',
                'published_at' => now()->subHours(9),
            ],
            [
                'title' => 'Harga Komoditas Pangan Stabil Jelang Akhir Tahun',
                'content' => "Kementerian terkait melaporkan bahwa harga sejumlah komoditas pangan pokok tetap stabil menjelang periode akhir tahun, berbeda dari tren kenaikan yang biasa terjadi pada momen serupa di tahun-tahun sebelumnya. Stabilitas ini didorong oleh kelancaran distribusi dan hasil panen yang mencukupi.\n\nSejumlah pedagang pasar tradisional turut membenarkan kondisi tersebut, menyebut pasokan barang datang tepat waktu tanpa kendala berarti. Pemerintah juga disebut telah menyiapkan operasi pasar sebagai langkah antisipasi bila terjadi lonjakan permintaan mendadak.\n\nEkonom menilai kestabilan harga pangan menjadi indikator positif bagi daya beli masyarakat, khususnya kelompok berpenghasilan menengah ke bawah.",
                'image' => 'https://picsum.photos/seed/pangan-pasar/900/540',
                'publisher' => 'Dewi Anggraini',
                'category' => 'Ekonomi',
                'published' => 'yes',
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'Festival Film Independen Tarik Perhatian Sineas Muda',
                'content' => "Festival film independen tahunan kembali digelar dan berhasil menarik ratusan karya dari sineas muda di berbagai daerah. Panitia mencatat peningkatan jumlah pengajuan film pendek dibandingkan penyelenggaraan tahun sebelumnya, menandakan tumbuhnya minat generasi muda terhadap dunia perfilman.\n\nBeberapa karya yang tampil mengangkat isu-isu sosial kontemporer dengan pendekatan sinematik yang segar dan berani. Dewan juri menyebut kualitas produksi tahun ini meningkat signifikan meski dikerjakan dengan anggaran terbatas.\n\nPenyelenggara berharap festival ini dapat menjadi batu loncatan bagi para pembuat film muda untuk berkarya di industri perfilman nasional maupun internasional.",
                'image' => 'https://picsum.photos/seed/festival-film/900/540',
                'publisher' => 'Ratna Sari',
                'category' => 'Hiburan',
                'published' => 'yes',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Peneliti Temukan Metode Baru Deteksi Dini Penyakit Melalui Sampel Napas',
                'content' => "Sekelompok peneliti berhasil mengembangkan metode deteksi dini penyakit dengan memanfaatkan analisis sampel napas, sebuah pendekatan yang diklaim lebih cepat dan tidak invasif dibandingkan metode konvensional. Penelitian ini telah melalui serangkaian uji klinis awal dengan hasil yang menjanjikan.\n\nMetode tersebut bekerja dengan mengidentifikasi senyawa organik tertentu dalam embusan napas yang berkorelasi dengan kondisi kesehatan seseorang. Tim peneliti berharap teknologi ini dapat diaplikasikan secara luas di fasilitas kesehatan primer dalam beberapa tahun mendatang.\n\nPara ahli kesehatan menyambut baik temuan ini sebagai langkah maju dalam upaya deteksi dini yang lebih terjangkau bagi masyarakat luas.",
                'image' => 'https://picsum.photos/seed/riset-kesehatan/900/540',
                'publisher' => 'Bagus Santoso',
                'category' => 'Kesehatan',
                'published' => 'yes',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Wisata Alam Pegunungan Jadi Primadona Liburan Akhir Pekan',
                'content' => "Kawasan wisata alam pegunungan kembali ramai dikunjungi wisatawan pada libur akhir pekan ini. Udara sejuk dan pemandangan hijau yang masih asri menjadi daya tarik utama, terutama bagi keluarga yang ingin melepas penat dari rutinitas perkotaan.\n\nPengelola kawasan wisata mencatat kenaikan jumlah kunjungan dibandingkan periode yang sama tahun lalu. Sejumlah fasilitas tambahan seperti jalur trekking dan area kemah pun terus dikembangkan untuk menunjang kenyamanan pengunjung.\n\nWarga sekitar turut merasakan dampak positif dari geliat pariwisata ini melalui peningkatan penjualan produk lokal dan jasa pemandu wisata.",
                'image' => 'https://picsum.photos/seed/wisata-gunung/900/540',
                'publisher' => 'Intan Permata',
                'category' => 'Wisata',
                'published' => 'yes',
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Draft Kebijakan Baru Masih Dalam Tahap Pembahasan Internal',
                'content' => "Rancangan kebijakan yang sempat menjadi sorotan publik dikabarkan masih berada dalam tahap pembahasan internal dan belum ditetapkan sebagai keputusan resmi. Pihak berwenang meminta masyarakat untuk tidak terburu-buru menyimpulkan sebelum ada pengumuman resmi dari kanal komunikasi resmi lembaga.",
                'image' => 'https://picsum.photos/seed/kebijakan-draft/900/540',
                'publisher' => 'Redaksi',
                'category' => 'Nasional',
                'published' => 'no',
                'published_at' => null,
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}
