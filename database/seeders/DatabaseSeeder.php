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
    'slug' => 'hantugo',
    'name' => 'HantuGo: Tangkap dan Adu Hantu',
    'category' => 'mobile-app',
    'genre' => 'Mobile Game',

    'short_description' => 'Game petualangan berbasis AR untuk menangkap, mengoleksi, mempelajari, dan mengadu hantu dari mitologi serta cerita rakyat Nusantara.',

    'description' => "Jelajahi Mitos Lokal, Tangkap Hantu, dan Jadilah Pemburu Terkuat! HantuGo adalah game petualangan berbasis lokasi yang mengangkat kekayaan mitologi dan cerita rakyat Indonesia ke dalam pengalaman bermain modern. Dengan teknologi Augmented Reality (AR) dan GPS, pemain dapat menjelajahi dunia nyata untuk menemukan dan menangkap berbagai hantu khas Nusantara.\n\nKumpulkan ratusan jenis hantu melalui sistem Hantugo, pelajari asal-usul dan cerita di balik setiap hantu, serta tingkatkan kekuatan mereka melalui sistem evolusi. Tantang pemain lain dalam mode PvP (Player vs Player) menggunakan strategi dan kemampuan hantu yang telah dikumpulkan. Dilengkapi animasi 3D dengan karakter hantu khas Indonesia, HantuGo menghadirkan perpaduan eksplorasi, edukasi budaya, dan pertarungan yang seru.",

    'price' => 100,
    'platforms' => ['android'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => null,
    'app_store_url' => null,
    'play_store_url' => 'https://play.google.com/store/apps/details?id=com.codebasedigital.hantudex&pcampaignid=web_share',

    'image' => 'images/products/hantugo.png',

    'gallery' => [
        'images/products/hantugo.png',
        'images/hantugo/dashboardhantugowebp.webp',
        'images/hantugo/gameplayhantugo.webp',
        'images/hantugo/karakterhantugo.webp',
    ],

    'screenshots' => [
        'images/hantugo/dashboardhantugowebp.webp',
        'images/hantugo/gameplayhantugo.webp',
        'images/hantugo/karakterhantugo.webp',
        'images/hantugo/rewardhantugo.webp',
    ],

    'video_url' => null,

    'features' => [
        'Eksplorasi hantu menggunakan AR dan Radar GPS',
        'Sistem Hantugo untuk mengoleksi dan mempelajari hantu Nusantara',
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
    'platforms' => ['android'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => null,
    'app_store_url' => null,
    'play_store_url' => 'https://play.google.com/store/apps/details?id=com.codebasedigital.hiragana&pcampaignid=web_share',

    'image' => 'images/products/hiragananeko.png',

    'gallery' => [
        'images/products/hiragananeko.png',
        'images/learn hiragana/hiaragagallery1.webp',
        'images/learn hiragana/hiraganagallery2.webp',
        'images/learn hiragana/hiraganagallery3.webp',
    ],

    'screenshots' => [
        'images/learn hiragana/hiragana1.webp',
        'images/learn hiragana/hiragana2.webp',
        'images/learn hiragana/hiragana3.webp',
        'images/learn hiragana/hiragana4.webp',
        'images/learn hiragana/hiragana5.webp',
        'images/learn hiragana/hiaragana6.webp',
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
    'platforms' => ['android', 'ios'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => null,
    'app_store_url' => 'https://apps.apple.com/id/app/melajah-bahasa-aksara-bali/id6837666758?l=id',
    'play_store_url' => 'https://play.google.com/store/apps/details?id=com.codebasedigital.bahasabali&pcampaignid=web_share',

    'image' => 'images/products/melajah.webp',

    'gallery' => [
        'images/products/melajah.webp',
        'images/melajah/melajahaksara.webp',
        'images/melajah/melajahdashboard.webp',
        'images/melajah/melajahkamus.webp',
    ],

    'screenshots' => [
        'images/melajah/melajah.webp',
        'images/melajah/melajahaksara.webp',
        'images/melajah/melajahdashboard.webp',
        'images/melajah/melajahkamus.webp',
        'images/melajah/melajahkata.webp',
        'images/melajah/melajahlatihan.webp',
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
    'app_store_url' => 'https://apps.apple.com/id/app/trisandhya-kalender-bali/id6820374083?l=id',
    'play_store_url' => 'https://play.google.com/store/apps/details?id=com.codebasedigital.trisandhya&pcampaignid=web_share',

    'image' => 'images/products/trisandya.webp',

    'gallery' => [
        'images/products/trisandya.webp',
        'images/trisandhya/trisandhya1.webp',
        'images/trisandhya/trisandhya2.webp',
        'images/trisandhya/trisandhya3.webp',
    ],

    'screenshots' => [
        'images/trisandhya/trisandhya1.webp',
        'images/trisandhya/trisandhya2.webp',
        'images/trisandhya/trisandhya3.webp',
        'images/trisandhya/trisandhya4.webp',
        'images/trisandhya/trisandhya5.webp',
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
    'platforms' => ['web'],
    'status' => 'available',

    'website_url' => 'https://absenyuk.id/login',
    'demo_url' => null,
    'app_store_url' => null,
    'play_store_url' => null,

    'image' => 'images/products/absenyuk.png',

    'gallery' => [
        'images/products/absenyuk.png',
        'images/absenyuk/absenthumb1.webp',
        'images/absenyuk/absenthumb2.webp',
        'images/absenyuk/absenthumb3.webp',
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
    'platforms' => ['android', 'ios'],
    'status' => 'available',

    'website_url' => null,
    'demo_url' => 'https://www.instagram.com/reel/C_8QPU9O7Gc/?utm_source=ig_web_copy_link&fqnt=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==',
    'app_store_url' => 'https://apps.apple.com/id/app/natya-membership-app/id6711353392?l=id',
    'play_store_url' => 'https://play.google.com/store/apps/details?id=com.natyahotel.membership&pcampaignid=web_share',
    'image' => 'images/products/natya.png',

    'gallery' => [
        'images/products/natya.png',
        'images/natyahotel/natya1.webp',
        'images/natyahotel/natya2.webp',
        'images/natyahotel/natya3.webp',
    ],

    'screenshots' => [
        'images/natyahotel/natya1.webp',
        'images/natyahotel/natya2.webp',
        'images/natyahotel/natya3.webp',
        'images/natyahotel/natya4.webp',
        'images/natyahotel/natya5.webp',
        'images/natyahotel/natya6.webp',
        'images/natyahotel/natya7.webp',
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

            [
                'slug' => 'cococlub',
                'name' => 'CocoClub',
                'category' => 'mobile-app',
                'genre' => 'Membership App',
                'short_description' => 'Aplikasi membership untuk pelanggan Coco Mart dengan sistem point, stamp, dan hadiah event.',
                'description' => 'CocoClub adalah aplikasi membership yang dirancang untuk meningkatkan loyalitas pelanggan jaringan Coco Supermarket dan Coco Mart. Pelanggan dapat menunjukkan barcode atau QR Code member saat bertransaksi, mengumpulkan point, lalu menukarkannya menjadi stamp. Stamp tersebut dapat digunakan untuk mengikuti event seperti Cocofest dan memperebutkan berbagai hadiah menarik. Aplikasi juga menyediakan informasi lokasi toko, promo produk, serta riwayat transaksi, penukaran, dan undian, semuanya dalam tampilan cerah dan mudah digunakan.',
                'price' => 100,
                'platforms' => ['android'],
                'status' => 'available',
                'website_url' => null,
                'demo_url' => null,
                'app_store_url' => 'https://apps.apple.com/id/app/cococlub-membership/id6776946851?l=id',
                'play_store_url' => 'https://play.google.com/store/apps/details?id=com.cocogroupbali.membership&pcampaignid=web_share',
                'image' => 'images/products/CocoClub.png',
                'gallery' => [
                    'images/products/CocoClub.png',
                    'images/cococlub/cocogallery2.webp',
                    'images/cococlub/cocogallery3.webp',
                    'images/cococlub/cocogallery4.webp',
                ],
                'screenshots' => [
                    'images/cococlub/coco.webp',
                    'images/cococlub/coco2.webp',
                    'images/cococlub/coco3.webp',
                    'images/cococlub/coco4.webp',
                    'images/cococlub/coco5.webp',
                    'images/cococlub/coco6.webp',
                    'images/cococlub/coco7.webp',
                ],
                'video_url' => null,
                'features' => [
                    'Profil member dengan status keanggotaan aktif',
                    'Barcode dan QR Code member yang berubah otomatis setiap 2 menit demi keamanan',
                    'Pengumpulan dan penukaran point menjadi stamp (500 point = 1 stamp)',
                    'Informasi jumlah point, stamp, dan kupon yang dimiliki',
                    'Event dan program hadiah seperti Cocofest dengan penukaran stamp',
                    'Daftar lokasi toko lengkap dengan tombol navigasi peta',
                    'Promo dan produk pilihan langsung di beranda',
                    'Riwayat transaksi, redeem, dan undian',
                    'Pencarian cepat dan navigasi bawah yang praktis',
                ],
            ],

            [
                'slug' => 'ljk-site',
                'name' => 'LJK Site',
                'category' => 'corporate-website',
                'genre' => 'Company Profile',
                'short_description' => 'Aplikasi monitoring proyek konstruksi untuk absensi lokasi, laporan harian, dan pengajuan material.',
                'description' => 'LJK Site Monitor adalah solusi digital untuk memantau pekerjaan proyek konstruksi secara terstruktur dan real-time. Tim lapangan dapat melakukan absensi berbasis GPS dengan verifikasi wajah, membuat laporan harian maupun mingguan lengkap dengan foto, serta mengajukan kebutuhan material dan melacak statusnya. Dashboard menampilkan jadwal presensi, jam kerja, dan menu aktivitas utama dalam satu tampilan, sehingga koordinasi antara pekerja lapangan dan pengelola proyek menjadi lebih cepat, transparan, dan akurat.',
                'price' => 100,
                'platforms' => ['android'],
                'status' => 'available',
                'website_url' => null,
                'demo_url' => 'https://www.instagram.com/reel/C-2pw5ivSJz/?utm_source=ig_web_copy_link&dmpr=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==',
                'app_store_url' => null,
                'play_store_url' => 'https://play.google.com/store/apps/details?id=id.ljk.monitor&pcampaignid=web_share',
                'image' => 'images/products/ljkthumb.png',
                'gallery' => [
                    'images/products/ljkthumb.png',
                    'images/ljksite/ljk1.webp',
                    'images/ljksite/ljk2.webp',
                    'images/ljksite/ljk3.webp',
                ],
                'screenshots' => [
                    'images/ljksite/ljk1.webp',
                    'images/ljksite/ljk2.webp',
                    'images/ljksite/ljk3.webp',
                    'images/ljksite/ljk4.webp',
                    'images/ljksite/ljk5.webp',
                    'images/ljksite/ljk6.webp',
                ],
                'video_url' => null,
                'features' => [
                    'Login aman dengan username dan password atau akun Google',
                    'Dashboard kerja real-time dengan jam digital dan jadwal presensi harian',
                    'Absensi berbasis lokasi GPS dengan peta dan titik koordinat otomatis',
                    'Rekam wajah untuk verifikasi kehadiran',
                    'Laporan harian dan mingguan yang terstruktur',
                    'Filter laporan berdasarkan operasional dan tanggal',
                    'Pengajuan material dengan pelacakan status',
                    'Pemantauan aktivitas tim langsung dari beranda',
                ],
            ],

            [
                'slug' => 'loka-nusantara',
                'name' => 'Loka Nusantara',
                'category' => 'mobile-app',
                'genre' => 'Travel & Culture',
                'short_description' => 'Aplikasi panduan wisata budaya Bali: tradisi, tempat ibadah, kalender upacara, dan jejak cerita.',
                'description' => 'Loka Nusantara membantu wisatawan dan pecinta budaya menjelajahi tradisi, tempat ibadah, dan kuliner lokal Bali. Aplikasi menghadirkan Story Trail berupa rute perjalanan bertema sejarah lengkap dengan cerita di setiap pemberhentian, panduan audio untuk mendengarkan kisah sebuah tempat, serta peta interaktif dengan kategori destinasi seperti tradisi, pura, masjid, dan gereja. Kalender Tradisi dan Budaya menampilkan hari raya, upacara, dan festival yang akan datang, sementara asisten Tanya Loka siap menjawab pertanyaan tentang tiap destinasi.',
                'price' => 100,
                'platforms' => ['android'],
                'status' => 'available',
                'website_url' => null,
                'demo_url' => null,
                'app_store_url' => null,
                'play_store_url' => 'https://play.google.com/store/apps/details?id=id.semotif.mobile&pcampaignid=web_share',
                'image' => 'images/products/lokathumb.png',
                'gallery' => [
                    'images/products/lokathumb.png',
                    'images/lokanusantara/loka1.webp',
                    'images/lokanusantara/loka2.webp',
                    'images/lokanusantara/loka3.webp',
                ],
                'screenshots' => [
                    'images/lokanusantara/loka1.webp',
                    'images/lokanusantara/loka2.webp',
                    'images/lokanusantara/loka3.webp',
                    'images/lokanusantara/loka4.webp',
                    'images/lokanusantara/loka5.webp',
                ],
                'video_url' => null,
                'features' => [
                    'Story Trail: rute perjalanan bertema lengkap dengan kisah tiap pemberhentian',
                    'Panduan audio dengan pilihan kecepatan lambat, normal, dan cepat',
                    'Peta interaktif dengan penanda destinasi dan filter kategori',
                    'Kategori destinasi: tradisi, pura, masjid, gereja, dan lainnya',
                    'Kalender hari raya, upacara, dan festival Bali',
                    'Asisten Tanya Loka untuk bertanya tentang sebuah tempat',
                    'Rencana kunjungan, ulasan, dan petunjuk arah',
                    'Pencarian destinasi dan penyimpanan favorit',
                ],
            ],

            [
                'slug' => 'morse-code',
                'name' => 'Morse Code',
                'category' => 'mobile-app',
                'genre' => 'Utility App',
                'short_description' => 'Aplikasi penerjemah kode Morse dua arah dengan mode tap sinyal dan lampu sinyal.',
                'description' => 'Morse Code adalah aplikasi utilitas untuk menerjemahkan teks ke kode Morse dan sebaliknya dengan cepat. Pengguna dapat mengetik pesan lalu memutar sinyalnya dengan kecepatan yang bisa diatur dalam WPM, atau memakai mode Tap untuk mengetuk titik dan garis secara langsung. Tersedia pula kamus alfabet Morse lengkap untuk huruf, angka, dan simbol, serta riwayat pesan yang dapat difavoritkan. Tampilannya bersih dengan visual titik dan garis berwarna yang mudah dibaca, cocok untuk belajar, pramuka, maupun komunikasi sinyal.',
                'price' => 100,
                'platforms' => ['android'],
                'status' => 'available',
                'website_url' => null,
                'demo_url' => null,
                'app_store_url' => null,
                'play_store_url' => 'https://play.google.com/store/apps/details?id=com.codebasedigital.morsecode&pcampaignid=web_share',
                'image' => 'images/products/morsecode.png',
                'gallery' => [
                    'images/products/morsecode.png',
                    'images/morsecode/morse1.webp',
                    'images/morsecode/morse2.webp',
                    'images/morsecode/morse3.webp',
                ],
                'screenshots' => [
                    'images/morsecode/morse1.webp',
                    'images/morsecode/morse2.webp',
                    'images/morsecode/morse3.webp',
                    'images/morsecode/morse4.webp',
                    'images/morsecode/morse5.webp',
                ],
                'video_url' => null,
                'features' => [
                    'Penerjemah dua arah: teks ke Morse dan Morse ke teks',
                    'Pemutaran sinyal dengan kecepatan yang dapat diatur (WPM)',
                    'Signal lamp untuk menampilkan sinyal secara visual',
                    'Mode Tap: ketuk untuk membuat titik dan garis, huruf terbentuk otomatis',
                    'Kamus alfabet Morse untuk huruf, angka, dan simbol',
                    'Riwayat pesan dengan pencarian dan filter favorit',
                    'Salin dan simpan hasil terjemahan dengan mudah',
                    'Batas input 500 karakter per pesan',
                ],
            ],

            [
                'slug' => 'sanga-hospital',
                'name' => 'Sanga Hospital',
                'category' => 'mobile-app',
                'genre' => 'Hospital Website',
                'short_description' => 'Aplikasi hospitality Sanga Sanga untuk menjelajahi villa, layanan wellness, dan reservasi.',
                'description' => 'Aplikasi ini menghadirkan pengalaman digital untuk Sanga Sanga, mulai dari menjelajahi properti villa, kamar, layanan, restoran, penawaran khusus, hingga galeri foto. Pengguna dapat melihat paket menginap seperti Rejuvenation Through Silence, mengeksplorasi villa dengan private pool, mengetahui venue acara, serta menikmati layanan spa dan wellness. Navigasi yang sederhana dan visual yang elegan memudahkan tamu melakukan pemesanan villa maupun spa langsung dari aplikasi.',
                'price' => 100,
                'platforms' => ['android'],
                'status' => 'available',
                'website_url' => null,
                'demo_url' => null,
                'app_store_url' => null,
                'play_store_url' => 'https://play.google.com/store/apps/details?id=com.booknpay.sangasangahospitality&pcampaignid=web_share',
                'image' => 'images/products/sangasanga.png',
                'gallery' => [
                    'images/products/sangasanga.png',
                    'images/sangahospital/sanga1.webp',
                    'images/sangahospital/sanga2.webp',
                    'images/sangahospital/sanga3.webp',
                ],
                'screenshots' => [
                    'images/sangahospital/sanga1.webp',
                    'images/sangahospital/sanga2.webp',
                    'images/sangahospital/sanga3.webp',
                    'images/sangahospital/sanga4.webp',
                    'images/sangahospital/sanga5.webp',
                    'images/sangahospital/sanga6.webp',
                    'images/sangahospital/sanga7.webp',
                ],
                'video_url' => null,
                'features' => [
                    'Beranda dengan menu cepat: properti, kamar, layanan, restoran, penawaran, dan galeri',
                    'Katalog properti dan villa dengan fasilitas private pool dan internet cepat',
                    'Paket dan penawaran khusus menginap',
                    'Informasi venue untuk acara dan perayaan',
                    'Layanan wellness dan spa',
                    'Galeri foto dengan filter produk dan atribut',
                    'Pemesanan villa dan spa melalui tab Book',
                    'Navigasi bawah: Explore, Properties, Wellness, dan Book',
                ],
            ],

            [
                'slug' => 'satua-bali',
                'name' => 'Satua Bali',
                'category' => 'mobile-app',
                'genre' => 'Educational App',
                'short_description' => 'Aplikasi baca dan dengar cerita rakyat Bali (satua) yang dapat diakses sepenuhnya offline.',
                'description' => 'Satua Bali adalah aplikasi edukasi untuk melestarikan cerita rakyat Bali yang diwariskan turun-temurun. Tersedia belasan kisah dalam kategori fabel, dongeng, dan legenda, seperti I Siap Selem dan I Lutung teken I Kakua, lengkap dengan ilustrasi berwarna yang menarik. Pembaca dapat memilih bahasa Indonesia atau Bali, mengatur ukuran huruf, menyimpan cerita favorit, dan melanjutkan progres bacaan. Seluruh cerita, gambar, dan huruf tersimpan di dalam aplikasi sehingga dapat dinikmati tanpa koneksi internet.',
                'price' => 100,
                'platforms' => ['android'],
                'status' => 'available',
                'website_url' => null,
                'demo_url' => null,
                'app_store_url' => null,
                'play_store_url' => 'https://play.google.com/store/apps/details?id=com.codebasedigital.satuabali&pcampaignid=web_share',
                'image' => 'images/products/satuabali.png',
                'gallery' => [
                    'images/products/satuabali.png',
                    'images/satuabali/satuabali1.webp',
                    'images/satuabali/satuabali2.webp',
                    'images/satuabali/satuabali3.webp',
                ],
                'screenshots' => [
                    'images/satuabali/satuabali1.webp',
                    'images/satuabali/satuabali2.webp',
                    'images/satuabali/satuabali3.webp',
                    'images/satuabali/satuabali4.webp',
                ],
                'video_url' => null,
                'features' => [
                    'Koleksi 12 satua dalam kategori fabel, dongeng, dan legenda',
                    'Pilihan bahasa cerita dan aplikasi: Indonesia atau Bali',
                    'Mode baca dengan pengaturan ukuran huruf',
                    'Fitur dengar cerita (audio) pada setiap satua',
                    'Simpan cerita favorit ke daftar Tersimpan',
                    'Penanda progres bacaan dan estimasi waktu baca',
                    'Pencarian cerita dan rekomendasi Pilihan untukmu',
                    'Sepenuhnya offline, tanpa perlu internet',
                ],
            ],

            [
                'slug' => 'tarot',
                'name' => 'Tarot',
                'category' => 'mobile-app',
                'genre' => 'Entertainment App',
                'short_description' => 'Aplikasi pembacaan kartu tarot dengan interpretasi AI untuk berbagai jenis pembacaan.',
                'description' => 'Tarot AI mengajak pengguna menarik napas, mengajukan pertanyaan, dan membiarkan kartu berbicara. Tersedia beberapa jenis pembacaan seperti Daily Card, Past-Present-Future, Relationship, dan Crossroads. Pengguna memilih kartu dengan insting dari tumpukan yang dapat diacak ulang, lalu melihat makna kartu dalam posisi upright maupun reversed beserta kata kunci dan elemennya. Setiap pembacaan dilengkapi interpretasi AI yang merangkum pesan kartu dan saran praktis. Tampilan gelap bernuansa mistis dengan dukungan dua bahasa membuat pengalaman terasa tenang dan imersif.',
                'price' => 100,
                'platforms' => ['android'],
                'status' => 'available',
                'website_url' => null,
                'demo_url' => null,
                'app_store_url' => null,
                'play_store_url' => 'https://play.google.com/store/apps/details?id=com.codebasedigital.tarotai&pcampaignid=web_share',
                'image' => 'images/products/tarotai.png',
                'gallery' => [
                    'images/products/tarotai.png',
                    'images/tarot/tarot1.webp',
                    'images/tarot/tarot2.webp',
                    'images/tarot/tarot3.webp',
                ],
                'screenshots' => [
                    'images/tarot/tarot1.webp',
                    'images/tarot/tarot2.webp',
                    'images/tarot/tarot3.webp',
                    'images/tarot/tarot4.webp',
                ],
                'video_url' => null,
                'features' => [
                    'Berbagai jenis pembacaan: Daily Card, Past-Present-Future, Relationship, dan Crossroads',
                    'Pemilihan kartu interaktif dengan swipe dan opsi acak ulang',
                    'Makna kartu upright dan reversed lengkap dengan kata kunci',
                    'Informasi arcana, suit, dan elemen setiap kartu',
                    'Interpretasi dan saran dari AI Reading',
                    'Kolom pertanyaan atau niat untuk pembacaan personal',
                    'Dukungan dua bahasa dengan tombol ganti bahasa',
                    'Tema gelap yang nyaman dan bernuansa mistis',
                ],
            ],

            [
                'slug' => 'tekateki-silang',
                'name' => 'Teka-Teki Silang',
                'category' => 'game-dev',
                'genre' => 'Puzzle Game',
                'short_description' => 'Game teka-teki silang bertema budaya Indonesia dengan level, TTS harian, dan statistik.',
                'description' => 'TTS Nusantara adalah game teka-teki silang berbahasa Indonesia yang mengangkat tema khas Nusantara, seperti Budaya Nusantara, Kuliner Daerah, Sejarah Indonesia, Jadul 90-an, Sepak Bola, dan Pengetahuan Umum. Setiap kategori memiliki 8 level dengan petunjuk mendatar dan menurun yang menantang. Tersedia TTS Harian untuk menjaga streak, koin untuk membuka huruf, serta fitur cek jawaban. Pemain juga dapat memantau statistik permainan dan meraih lencana pencapaian. Seluruh kategori dapat dimainkan secara offline.',
                'price' => 100,
                'platforms' => ['android'],
                'status' => 'available',
                'website_url' => null,
                'demo_url' => null,
                'app_store_url' => null,
                'play_store_url' => 'https://play.google.com/store/apps/details?id=com.codebasedigital.ttsnusantara&pcampaignid=web_share',
                'image' => 'images/products/ttnusantara.png',
                'gallery' => [
                    'images/products/ttnusantara.png',
                    'images/tekatekisilang/tekateki1.webp',
                    'images/tekatekisilang/tekateki2.webp',
                    'images/tekatekisilang/tekateki3.webp',
                ],
                'screenshots' => [
                    'images/tekatekisilang/tekateki1.webp',
                    'images/tekatekisilang/tekateki2.webp',
                    'images/tekatekisilang/tekateki3.webp',
                    'images/tekatekisilang/tekateki4.webp',
                ],
                'video_url' => null,
                'features' => [
                    'Banyak kategori tema: budaya, kuliner, sejarah, jadul 90-an, sepak bola, dan pengetahuan umum',
                    'Total 48 level dengan petunjuk mendatar dan menurun',
                    'TTS Harian dengan sistem streak',
                    'Sistem koin untuk membuka huruf dan bantuan',
                    'Fitur cek jawaban dan hadiah koin gratis',
                    'Statistik permainan dan grafik level selesai 7 hari terakhir',
                    'Lencana pencapaian',
                    'Pengaturan suara, penanda huruf salah, pengingat harian, dan ukuran huruf',
                    'Dapat dimainkan offline',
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
            'Trilogia Animasi',
        ])->delete();

        $partners = [
            ['name' => 'Cocomart', 'logo' => 'images/partners/cocogroup.png', 'info' => 'Minimarket'],
            ['name' => 'LJK', 'logo' => 'images/partners/ljklogo.png', 'info' => 'Konstruksi'],
            ['name' => 'Natya Hotel', 'logo' => 'images/partners/natya.png', 'info' => 'Perhotelan'],
            ['name' => 'Permata Biro Jasa', 'logo' => 'images/partners/permatabirojasa.png', 'info' => 'Biro jasa'],
            ['name' => 'Sanga Sanga', 'logo' => 'images/partners/sangalogo.png', 'info' => 'Hospitality'],
            ['name' => 'Semotif', 'logo' => 'images/partners/semotif.jpg', 'info' => 'Otomotif'],
            ['name' => 'Trilogi Animasi', 'logo' => 'images/partners/trilogianimasi.png', 'info' => 'Studio animasi'],
        ];

        foreach ($partners as $partner) {
            Partner::updateOrCreate(['name' => $partner['name']], [
                'logo' => $partner['logo'],
                'info' => $partner['info'],
            ]);
        }

        $this->call(SiteTextSeeder::class);
    }
}
