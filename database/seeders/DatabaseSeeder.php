<?php

namespace Database\Seeders;

use App\Models\Partner;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // CASE download: sudah jalan, berbentuk aplikasi
         
[
    'slug' => 'hantudex',
    'name' => 'HantuDex: Tangkap dan Adu Hantu',
    'category' => 'mobile-app',
    'genre' => 'Mobile Game',

    'short_description' => 'Game petualangan berbasis AR untuk menangkap, mengoleksi, mempelajari, dan mengadu hantu dari mitologi serta cerita rakyat Nusantara.',

    'description' => "Jelajahi Mitos Lokal, Tangkap Hantu, dan Jadilah Pemburu Terkuat! HantuDex adalah game petualangan berbasis lokasi yang mengangkat kekayaan mitologi dan cerita rakyat Indonesia ke dalam pengalaman bermain modern. Dengan teknologi Augmented Reality (AR) dan GPS, pemain dapat menjelajahi dunia nyata untuk menemukan dan menangkap berbagai hantu khas Nusantara.\n\nKumpulkan ratusan jenis hantu melalui sistem Hantudex, pelajari asal-usul dan cerita di balik setiap hantu, serta tingkatkan kekuatan mereka melalui sistem evolusi. Tantang pemain lain dalam mode PvP (Player vs Player) menggunakan strategi dan kemampuan hantu yang telah dikumpulkan. Dilengkapi animasi 3D dengan karakter hantu khas Indonesia, HantuDex menghadirkan perpaduan eksplorasi, edukasi budaya, dan pertarungan yang seru.",

    'price' => 100,
    'platforms' => ['android', 'ios'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => null,
    'app_store_url' => null,
    'play_store_url' => null,

    'image' => 'images/products/hantudex.png',

    'gallery' => [
        'images/products/hantudex.png',
        'images/products/hantudex.png',
    ],

    'screenshots' => [
        'images/products/hantudex.png',
        'images/products/hantudex.png',
        'images/products/hantudex.png',
    ],

    'video_url' => null,

    'features' => [
        'Eksplorasi hantu menggunakan AR dan Radar GPS',
        'Sistem Hantudex untuk mengoleksi dan mempelajari hantu Nusantara',
        'Mode pertarungan PvP antar pemain',
        'Sistem evolusi dan peningkatan kekuatan hantu',
        'Animasi 3D karakter hantu khas Indonesia',
        'Jelajahi mitologi dan cerita rakyat Nusantara',
    ],
],

            // CASE visit: sudah jalan, berbentuk web
          
[
    'slug' => 'hiragana-neko',
    'name' => 'Learn Japanese - Hiragana Neko',
    'category' => 'mobile-app',
    'genre' => 'Educational Game',

    'short_description' => 'Aplikasi belajar bahasa Jepang untuk pemula melalui flashcard interaktif, kuis menulis Hiragana dan Katakana, serta karakter kucing Neko yang menggemaskan.',

    'description' => "Langkah Pertama Kuasai Bahasa Jepang Bersama Teman Bulu Favoritmu! Hiragana Neko adalah aplikasi pembelajaran bahasa Jepang yang dirancang khusus untuk pemula. Mempelajari alfabet Jepang seperti Hiragana dan Katakana sering kali terasa mengintimidasi dan membosankan. Hiragana Neko menghadirkan metode belajar berbasis gamifikasi yang ramah dan menyenangkan, sehingga proses menghafal karakter Jepang yang rumit berubah menjadi permainan seru bersama karakter kucing lucu (Neko).\n\nNikmati berbagai fitur interaktif seperti flashcard visual dengan ilustrasi unik untuk mempercepat daya ingat, kuis latihan menulis sesuai urutan goresan (stroke order), serta tantangan harian dan sistem reward berupa poin dan badge. Dengan Hiragana Neko, pengguna dapat belajar bahasa Jepang dari nol melalui pengalaman belajar yang menyenangkan dan interaktif.",

    'price' => 100,
    'platforms' => ['android', 'ios'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => null,
    'app_store_url' => null,
    'play_store_url' => null,

    'image' => 'images/products/hiragananeko.png',

    'gallery' => [
        'images/products/hiragananeko.png',
        'images/products/hiragananeko.png',
    ],

    'screenshots' => [
        'images/products/hiragananeko.png',
        'images/products/hiragananeko.png',
        'images/products/hiragananeko.png',
    ],

    'video_url' => null,

    'features' => [
        'Pembelajaran huruf Hiragana dan Katakana',
        'Flashcard visual dengan ilustrasi menarik',
        'Kuis latihan menulis karakter Jepang',
        'Panduan urutan goresan (Stroke Order)',
        'Karakter kucing Neko yang menggemaskan',
        'Tantangan harian untuk meningkatkan motivasi belajar',
        'Sistem poin dan badge sebagai reward',
    ],
],

           
[
    'slug' => 'melajah',
    'name' => 'Melajah - Bahasa & Aksara Bali',
    'category' => 'mobile-app',
    'genre' => 'Mobile Application',

    'short_description' => 'Aplikasi pembelajaran bahasa dan Aksara Bali secara digital melalui modul menulis, kamus interaktif, kuis, dan pelacakan kemajuan belajar.',

    'description' => "Lestarikan Budaya, Kuasai Bahasa & Aksara Bali dengan Mudah. Melajah merupakan aplikasi pembelajaran digital yang hadir untuk melestarikan bahasa dan Aksara Bali di kalangan generasi muda. Dengan metode pembelajaran yang modern, interaktif, dan mudah diakses, Melajah menjadikan proses mempelajari bahasa serta warisan budaya Bali lebih menyenangkan dan relevan bagi masa depan.\n\nMelajah menyediakan modul pembelajaran komprehensif untuk mempercepat pemahaman pengguna. Mulai dari latihan menulis Aksara Bali secara langsung pada layar ponsel, kamus bahasa Bali interaktif dengan latihan pengucapan (pronunciation), hingga kuis dan tantangan yang membantu meningkatkan kemampuan. Dilengkapi fitur Progress Tracker, pengguna juga dapat memantau pencapaian dan perkembangan belajar setiap hari.",

    'price' => 100,
    'platforms' => ['android'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => null,
    'app_store_url' => null,
    'play_store_url' => null,

    'image' => 'images/products/melajah.webp',

    'gallery' => [
        'images/products/melajah.webp',
        'images/products/melajah.webp',
    ],

    'screenshots' => [
        'images/products/melajah.webp',
        'images/products/melajah.webp',
        'images/products/melajah.webp',
    ],

    'video_url' => null,

    'features' => [
        'Modul latihan menulis Aksara Bali langsung pada layar ponsel',
        'Panduan urutan goresan (Stroke Guide)',
        'Kamus bahasa Bali interaktif',
        'Latihan pengucapan (Pronunciation)',
        'Kuis interaktif dan tantangan pembelajaran',
        'Pelacak kemajuan belajar (Progress Tracker)',
        'Grafik pencapaian dan perkembangan belajar harian',
    ],
],

           
[
    'slug' => 'trisandya',
    'name' => 'Trisandya - Doa Hindu',
    'category' => 'mobile-app',
    'genre' => 'Spiritual & Lifestyle',

    'short_description' => 'Aplikasi panduan doa dan puja harian umat Hindu yang dilengkapi audio doa, terjemahan lengkap, serta pengingat waktu sembahyang.',

    'description' => "Harmoni Spiritualitas Hindu dalam Genggaman Anda. Trisandya merupakan aplikasi spiritual digital yang membantu umat Hindu menjaga konsistensi bersembahyang serta memahami makna mendalam dari setiap bait doa Trisandya. Aplikasi ini menghadirkan panduan ibadah yang lengkap untuk memastikan kegiatan spiritual harian menjadi lebih khusyuk, teratur, dan bermakna.\n\nDengan menggunakan Trisandya, pengguna mendapatkan akses ke berbagai kemudahan ibadah, mulai dari pelantunan audio doa Trisandya dengan suara yang jernih dan menenangkan, teks doa lengkap beserta arti dan maknanya, hingga notifikasi pengingat waktu sembahyang otomatis yang disesuaikan dengan lokasi pengguna. Dilengkapi jadwal hari baik dan kalender persembahyangan, Trisandya menjadi teman digital untuk menjaga kesucian pikiran dan meningkatkan kualitas spiritualitas setiap hari.",

    'price' => 100,
    'platforms' => ['android', 'ios'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => null,
    'app_store_url' => null,
    'play_store_url' => null,

    'image' => 'images/products/trisandya.webp',

    'gallery' => [
        'images/products/trisandya.webp',
        'images/products/trisandya.webp',
    ],

    'screenshots' => [
        'images/products/trisandya.webp',
        'images/products/trisandya.webp',
        'images/products/trisandya.webp',
    ],

    'video_url' => null,

    'features' => [
        'Audio pelantunan doa Trisandya',
        'Teks doa lengkap beserta terjemahan dan maknanya',
        'Pengingat waktu sembahyang otomatis',
        'Penyesuaian pengingat berdasarkan lokasi pengguna',
        'Panduan doa dan puja harian',
        'Informasi hari baik dan jadwal persembahyangan',
        'Kalender kegiatan spiritual Hindu',
    ],
],

            // CASE order
           
[
    'slug' => 'absenyuk',
    'name' => 'AbsenYuk - Online Employee Attendance App',
    'category' => 'mobile-app',
    'genre' => 'Employee Attendance App',

    'short_description' => 'Aplikasi absensi karyawan digital yang memudahkan perusahaan mengelola kehadiran, pengajuan cuti, dan riwayat absensi secara praktis dalam satu platform.',

    'description' => 'AbsenYuk merupakan aplikasi mobile yang dirancang untuk membantu perusahaan dan organisasi mengelola kehadiran, perizinan, serta cuti karyawan dalam satu platform digital. Aplikasi ini menghadirkan solusi pengelolaan absensi yang lebih efisien, praktis, dan terstruktur, sehingga karyawan dapat melakukan pencatatan kehadiran serta mengakses berbagai informasi terkait aktivitas kerja melalui smartphone kapan saja dan di mana saja.

Aplikasi ini dilengkapi dengan fitur pencatatan kehadiran masuk dan pulang menggunakan foto selfie secara real-time, pencatatan waktu secara otomatis, serta verifikasi lokasi untuk memastikan absensi dilakukan dari lokasi kerja yang terdaftar. Selain itu, tersedia fitur riwayat kehadiran yang menampilkan informasi lengkap mengenai status kehadiran, seperti hadir, terlambat, alpha, dan lembur. Pengguna juga dapat melihat detail waktu masuk dan pulang, lokasi absensi, serta bukti foto selfie sebagai pendukung validitas data kehadiran.

Untuk mendukung pengelolaan perizinan karyawan, AbsenYuk menyediakan sistem pengajuan cuti tahunan maupun cuti khusus, seperti cuti sakit, cuti melahirkan, dan cuti izin. Pengguna dapat mengisi detail pengajuan, menentukan tanggal cuti, menyertakan alasan dan lampiran, serta mengirimkan permohonan kepada atasan untuk mendapatkan persetujuan. Aplikasi ini juga menyediakan informasi saldo cuti, riwayat pengajuan, dan kalender hari libur agar karyawan dapat memantau hak serta jadwal cuti dengan lebih mudah.

Dari sisi keamanan dan pengelolaan data, AbsenYuk mengutamakan sistem verifikasi akun, perlindungan data, serta penyimpanan informasi kehadiran yang terpusat untuk mendukung penyajian laporan secara akurat. Dengan antarmuka modern, navigasi sederhana, dan fitur yang saling terintegrasi, aplikasi ini membantu menyederhanakan proses administrasi kehadiran, meningkatkan produktivitas karyawan, serta mendukung perusahaan dalam membangun sistem manajemen absensi yang lebih aman, transparan, dan terorganisir.',
    'price' => 100,
    'platforms' => ['android'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => null,
    'app_store_url' => null,
    'play_store_url' => null,

    'image' => 'images/absenyuk/absenyuk1.webp',

    'gallery' => [
        'images/absenyuk/absenyuk1.webp',
        'images/absenyuk/absenyuk2.webp',
        'images/absenyuk/absenyuk3.webp',
        'images/absenyuk/absenyuk4.webp',
    ],

    'screenshots' => [
        'images/absenyuk/absenyuk1.webp',
        'images/absenyuk/absenyuk2.webp',
        'images/absenyuk/absenyuk3.webp',
        'images/absenyuk/absenyuk4.webp',
        'images/absenyuk/absenyuk5.webp',
    ],

    'video_url' => null,

    'features' => [
        'Sistem absensi karyawan digital',
        'Pengelolaan dan pemantauan kehadiran karyawan',
        'Pengajuan cuti secara online',
        'Riwayat kehadiran karyawan',
        'Informasi dan pencatatan aktivitas absensi',
        'Tampilan aplikasi yang praktis dan mudah digunakan',
        'Pengelolaan administrasi kehadiran dalam satu platform',
    ],
],

            // CASE download (multi platform web + android, ada link store)
           
[
    'slug' => 'natya-membership',
    'name' => 'Natya Membership',
    'category' => 'mobile-app',
    'genre' => 'Loyalty & Membership App',

    'short_description' => 'Aplikasi loyalty dan membership digital untuk tamu Natya Hotel Group di Bali. Nikmati promo eksklusif, jelajahi hotel dan restoran, serta klaim voucher menginap dalam satu platform.',

    'description' => "Natya Membership merupakan aplikasi loyalty dan membership berbasis mobile yang dikembangkan untuk seluruh tamu Natya Hotel Group di Bali. Aplikasi ini menjadi platform digital yang memungkinkan anggota menikmati berbagai keuntungan eksklusif, mulai dari melihat seluruh cabang Hotel Natya, menjelajahi restoran yang berada dalam jaringan Natya, hingga melakukan klaim voucher menginap secara langsung melalui aplikasi.\n\nDirancang untuk meningkatkan pengalaman tamu dan memperkuat loyalitas pelanggan, Natya Membership menghadirkan seluruh layanan membership dalam satu aplikasi yang modern, praktis, dan mudah digunakan.\n\nAplikasi ini dilengkapi sistem registrasi dan autentikasi pengguna, manajemen akun membership, direktori hotel dan restoran, sistem klaim voucher, serta berbagai benefit eksklusif bagi anggota. Pengguna juga dapat menjelajahi informasi properti, fasilitas, lokasi, menu restoran, dan berbagai penawaran menarik dari jaringan Natya Hotel.\n\nUntuk mendukung komunikasi dengan anggota, Natya Membership mengintegrasikan sistem push notification secara real-time yang digunakan untuk menyampaikan informasi promo terbaru, voucher, event hotel, dan pengumuman penting. Seluruh data membership, voucher, serta informasi hotel dikelola melalui sistem cloud database agar data dapat tersimpan dan tersinkronisasi secara real-time.\n\nDengan desain antarmuka yang elegan, navigasi intuitif, dan pengalaman mobile yang responsif, Natya Membership menjadi solusi digital untuk meningkatkan kualitas layanan hospitality sekaligus memperkuat hubungan jangka panjang antara Natya Hotel Group dan pelanggan.",

    'price' => 100,
    'platforms' => ['android'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => null,
    'app_store_url' => null,
    'play_store_url' => null,

    'image' => 'images/products/natya.png',

    'gallery' => [
        'images/products/natya.png',
        'images/products/natya.png',
    ],

    'screenshots' => [
        'images/products/natya.png',
        'images/products/natya.png',
        'images/products/natya.png',
        'images/products/natya.png',
    ],

    'video_url' => null,

    'features' => [
        'Registrasi dan autentikasi akun anggota',
        'Profil dan manajemen akun membership',
        'Akses berbagai benefit dan keuntungan eksklusif anggota',
        'Direktori seluruh cabang Natya Hotel di Bali',
        'Informasi properti, fasilitas, dan lokasi hotel',
        'Direktori restoran dalam jaringan Natya',
        'Informasi menu, fasilitas, dan lokasi restoran',
        'Sistem klaim dan penukaran voucher menginap',
        'Promo khusus, diskon, dan reward membership',
        'Fitur eksplorasi hotel, restoran, dan penawaran',
        'Push notification untuk promo dan informasi terbaru',
        'Notifikasi voucher, event, dan pengumuman hotel',
        'Integrasi cloud database dan sinkronisasi data real-time',
        'Pengujian, debugging, dan optimasi performa aplikasi',
    ],

    'feature_icons' => [
        'user-round',
        'shield-check',
        'badge-check',
        'hotel',
        'map-pin',
        'utensils',
        'book-open',
        'ticket',
        'gift',
        'search',
        'bell',
        'megaphone',
        'cloud',
        'gauge',
    ],

    'technologies' => [
        'Platform' => 'Mobile Application',
        'Frontend' => 'Native Mobile',
        'Backend' => 'API-Based Architecture',
        'Database' => 'Cloud Database',
        'Authentication' => 'User Authentication System',
        'Notification' => 'Push Notification Service',
        'Membership' => 'Digital Loyalty & Membership System',
    ],
],

        ];

        foreach ($items as $item) {
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        Product::whereNotIn('slug', array_column($items, 'slug'))->delete();

        Partner::whereIn('name', [
            'Mitra Satu',
            'Mitra Dua',
            'Mitra Tiga',
            'Mitra Empat',
            'Mitra Lima',
            'Mitra Enam',
            'Mitra Tujuh',
            'Mitra Delapan',
            'Mitra Sembilan',
            'Mitra Sepuluh',
        ])->delete();

        Partner::updateOrCreate(['name' => 'Cocomart'], [
            'logo' => 'images/partners/cocogroup.png',
            'info' => 'Minimarket',
        ]);

        // Slot mitra tambahan (logo/info boleh kosong untuk diisi kemudian)
        foreach (['Mitra Enam', 'Mitra Tujuh', 'Mitra Delapan', 'Mitra Sembilan', 'Mitra Sepuluh'] as $name) {
            Partner::updateOrCreate(['name' => $name], [
                'logo' => null,
                'info' => null,
            ]);
        }
    }
}
