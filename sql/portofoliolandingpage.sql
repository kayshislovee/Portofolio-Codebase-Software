-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Des 2026 pada 02.51
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.5.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `landingpage`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:2;', 1797595683),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1797595683;', 1797595683),
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6', 'i:1;', 1797848834),
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6:timer', 'i:1797848834;', 1797848834);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_create_products_table', 1),
(5, '2026_12_15_063952_add_feature_icons_and_technologies_to_products_table', 1),
(6, '2026_12_18_000000_add_unique_name_to_partners_table', 2),
(7, '2026_12_21_000000_add_english_translations_to_products_table', 3),
(8, '2026_12_21_000001_create_site_texts_table', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `partners`
--

CREATE TABLE `partners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `info` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `partners`
--

INSERT INTO `partners` (`id`, `name`, `logo`, `info`, `created_at`, `updated_at`) VALUES
(1, 'Cocomart', 'images/partners/cocogroup.png', 'Minimarket', '2026-12-15 20:57:47', '2026-12-15 20:57:47'),
(47, 'LJK', 'images/partners/ljklogo.png', 'Konstruksi', '2026-12-16 23:23:20', '2026-12-16 23:23:20'),
(48, 'Natya Hotel', 'images/partners/natya.png', 'Perhotelan', '2026-12-16 23:23:20', '2026-12-16 23:23:20'),
(49, 'Permata Biro Jasa', 'images/partners/permatabirojasa.png', 'Biro jasa', '2026-12-16 23:23:20', '2026-12-16 23:23:20'),
(50, 'Sanga Sanga', 'images/partners/sangalogo.png', 'Hospitality', '2026-12-16 23:23:20', '2026-12-16 23:23:20'),
(51, 'Semotif', 'images/partners/semotif.jpg', 'Otomotif', '2026-12-16 23:23:20', '2026-12-16 23:32:29'),
(53, 'Trilogi Animasi', 'images/partners/trilogianimasi.png', 'Studio animasi', '2026-12-16 23:32:29', '2026-12-16 23:32:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_en` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `genre` varchar(255) DEFAULT NULL,
  `short_description` varchar(255) NOT NULL,
  `short_description_en` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `price` bigint(20) UNSIGNED DEFAULT NULL,
  `platforms` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`platforms`)),
  `status` varchar(255) NOT NULL DEFAULT 'available',
  `website_url` varchar(255) DEFAULT NULL,
  `demo_url` varchar(255) DEFAULT NULL,
  `app_store_url` varchar(255) DEFAULT NULL,
  `play_store_url` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `features_en` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features_en`)),
  `video_url` varchar(255) DEFAULT NULL,
  `screenshots` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`screenshots`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `feature_icons` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`feature_icons`)),
  `technologies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`technologies`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `slug`, `name`, `name_en`, `category`, `genre`, `short_description`, `short_description_en`, `description`, `description_en`, `price`, `platforms`, `status`, `website_url`, `demo_url`, `app_store_url`, `play_store_url`, `image`, `gallery`, `features`, `features_en`, `video_url`, `screenshots`, `created_at`, `updated_at`, `feature_icons`, `technologies`) VALUES
(2, 'hiragana-neko', 'Learn Japanese - Hiragana Neko', 'Learn Japanese - Hiragana Neko', 'mobile-app', 'Educational Game', 'Aplikasi belajar bahasa Jepang untuk pemula melalui flashcard interaktif, kuis menulis Hiragana dan Katakana, serta karakter kucing Neko yang menggemaskan.', 'A Japanese learning app for beginners with interactive flashcards, Hiragana and Katakana writing quizzes, and an adorable Neko cat character.', 'Langkah Pertama Kuasai Bahasa Jepang Bersama Teman Bulu Favoritmu! Hiragana Neko adalah aplikasi pembelajaran bahasa Jepang yang dirancang khusus untuk pemula. Mempelajari alfabet Jepang seperti Hiragana dan Katakana sering kali terasa mengintimidasi dan membosankan. Hiragana Neko menghadirkan metode belajar berbasis gamifikasi yang ramah dan menyenangkan, sehingga proses menghafal karakter Jepang yang rumit berubah menjadi permainan seru bersama karakter kucing lucu (Neko).\n\nNikmati berbagai fitur interaktif seperti flashcard visual dengan ilustrasi unik untuk mempercepat daya ingat, kuis latihan menulis sesuai urutan goresan (stroke order), serta tantangan harian dan sistem reward berupa poin dan badge. Dengan Hiragana Neko, pengguna dapat belajar bahasa Jepang dari nol melalui pengalaman belajar yang menyenangkan dan interaktif.', 'Your First Step to Mastering Japanese with Your Favorite Furry Friend! Hiragana Neko is a Japanese learning app designed specifically for beginners. Learning the Japanese alphabets such as Hiragana and Katakana often feels intimidating and boring. Hiragana Neko offers a friendly and fun gamified learning method, turning the process of memorizing complex Japanese characters into an exciting game with a cute cat character (Neko).\n\nEnjoy a range of interactive features such as visual flashcards with unique illustrations to speed up memory, writing practice quizzes that follow stroke order, plus daily challenges and a reward system with points and badges. With Hiragana Neko, users can learn Japanese from scratch through a fun and interactive learning experience.', 100, '[\"android\"]', 'available', NULL, NULL, NULL, 'https://play.google.com/store/apps/details?id=com.codebasedigital.hiragana&pcampaignid=web_share', 'images/products/hiragananeko.png', '[\"images\\/products\\/hiragananeko.png\",\"images\\/learn hiragana\\/hiaragagallery1.webp\",\"images\\/learn hiragana\\/hiraganagallery2.webp\",\"images\\/learn hiragana\\/hiraganagallery3.webp\"]', '[\"Pembelajaran huruf Hiragana dan Katakana\",\"Flashcard visual dengan ilustrasi menarik\",\"Kuis latihan menulis karakter Jepang\",\"Panduan urutan goresan (Stroke Order)\",\"Karakter kucing Neko yang menggemaskan\",\"Tantangan harian untuk meningkatkan motivasi belajar\",\"Sistem poin dan badge sebagai reward\"]', '[\"Learning Hiragana and Katakana characters\",\"Visual flashcards with engaging illustrations\",\"Japanese character writing practice quizzes\",\"Stroke order guide\",\"Adorable Neko cat character\",\"Daily challenges to boost learning motivation\",\"Points and badges as rewards\"]', NULL, '[\"images\\/learn hiragana\\/hiragana1.webp\",\"images\\/learn hiragana\\/hiragana2.webp\",\"images\\/learn hiragana\\/hiragana3.webp\",\"images\\/learn hiragana\\/hiragana4.webp\",\"images\\/learn hiragana\\/hiragana5.webp\",\"images\\/learn hiragana\\/hiaragana6.webp\"]', '2026-12-15 20:57:47', '2026-12-20 22:21:02', NULL, NULL),
(3, 'melajah', 'Melajah - Bahasa & Aksara Bali', 'Melajah - Balinese Language & Script', 'mobile-app', 'Mobile Application', 'Aplikasi pembelajaran bahasa dan Aksara Bali secara digital melalui modul menulis, kamus interaktif, kuis, dan pelacakan kemajuan belajar.', 'A digital learning app for Balinese language and script with writing modules, an interactive dictionary, quizzes, and learning progress tracking.', '<p>Lestarikan Budaya, Kuasai Bahasa &amp; Aksara Bali dengan Mudah. Melajah merupakan aplikasi pembelajaran digital yang hadir untuk melestarikan bahasa dan Aksara Bali di kalangan generasi muda. Dengan metode pembelajaran yang modern, interaktif, dan mudah diakses, Melajah menjadikan proses mempelajari bahasa serta warisan budaya Bali lebih menyenangkan dan relevan bagi masa depan.Melajah menyediakan modul pembelajaran komprehensif untuk mempercepat pemahaman pengguna. Mulai dari latihan menulis Aksara Bali secara langsung pada layar ponsel, kamus bahasa Bali interaktif dengan latihan pengucapan (pronunciation), hingga kuis dan tantangan yang membantu meningkatkan kemampuan. Dilengkapi fitur Progress Tracker, pengguna juga dapat memantau pencapaian dan perkembangan belajar setiap hari.</p>', 'Preserve the Culture, Master Balinese Language & Script with Ease. Melajah is a digital learning app created to keep the Balinese language and script alive among the younger generation. With a modern, interactive, and accessible learning approach, Melajah makes learning the language and cultural heritage of Bali more enjoyable and relevant for the future.\n\nMelajah provides comprehensive learning modules to accelerate understanding. It covers writing practice for Balinese script directly on the phone screen, an interactive Balinese dictionary with pronunciation practice, and quizzes and challenges that help improve skills. Equipped with a Progress Tracker, users can also monitor their achievements and daily learning progress.', 100, '[\"android\",\"ios\"]', 'available', NULL, NULL, 'https://apps.apple.com/id/app/melajah-bahasa-aksara-bali/id6837666758?l=id', 'https://play.google.com/store/apps/details?id=com.codebasedigital.bahasabali&pcampaignid=web_share', 'images/products/melajah.webp', '[\"images\\/products\\/melajah.webp\",\"images\\/melajah\\/melajahaksara.webp\",\"images\\/melajah\\/melajahdashboard.webp\",\"images\\/melajah\\/melajahkamus.webp\"]', '[\"Modul latihan menulis Aksara Bali langsung pada layar ponsel\",\"Panduan urutan goresan (Stroke Guide)\",\"Kamus bahasa Bali interaktif\",\"Latihan pengucapan (Pronunciation)\",\"Kuis interaktif dan tantangan pembelajaran\",\"Pelacak kemajuan belajar (Progress Tracker)\",\"Grafik pencapaian dan perkembangan belajar harian\"]', '[\"Balinese script writing practice directly on the phone screen\",\"Stroke order guide\",\"Interactive Balinese dictionary\",\"Pronunciation practice\",\"Interactive quizzes and learning challenges\",\"Learning progress tracker\",\"Achievement charts and daily learning progress\"]', NULL, '[\"images\\/melajah\\/melajahaksara.webp\",\"images\\/melajah\\/melajahdashboard.webp\",\"images\\/melajah\\/melajahkamus.webp\",\"images\\/melajah\\/melajahkata.webp\",\"images\\/melajah\\/melajahlatihan.webp\"]', '2026-12-15 20:57:47', '2026-12-20 22:21:02', NULL, NULL),
(4, 'trisandhya-doa-hindu', 'Trisandhya - Doa Hindu', 'Trisandhya - Hindu Prayer', 'mobile-app', 'Spiritual & Lifestyle', 'Aplikasi panduan doa dan puja harian umat Hindu yang dilengkapi audio doa, terjemahan lengkap, serta pengingat waktu sembahyang.', 'A daily prayer and worship guide for Hindus, complete with prayer audio, full translations, and prayer time reminders.', '<p>Harmoni Spiritualitas Hindu dalam Genggaman Anda. Trisandya merupakan aplikasi spiritual digital yang membantu umat Hindu menjaga konsistensi bersembahyang serta memahami makna mendalam dari setiap bait doa Trisandya. Aplikasi ini menghadirkan panduan ibadah yang lengkap untuk memastikan kegiatan spiritual harian menjadi lebih khusyuk, teratur, dan bermakna.Dengan menggunakan Trisandya, pengguna mendapatkan akses ke berbagai kemudahan ibadah, mulai dari pelantunan audio doa Trisandya dengan suara yang jernih dan menenangkan, teks doa lengkap beserta arti dan maknanya, hingga notifikasi pengingat waktu sembahyang otomatis yang disesuaikan dengan lokasi pengguna. Dilengkapi jadwal hari baik dan kalender persembahyangan, Trisandya menjadi teman digital untuk menjaga kesucian pikiran dan meningkatkan kualitas spiritualitas setiap hari.</p>', 'Harmony of Hindu Spirituality in Your Hands. Trisandhya is a digital spiritual app that helps Hindus stay consistent in prayer and understand the deep meaning of each verse of the Trisandhya prayer. The app provides a complete worship guide to make daily spiritual practice more solemn, orderly, and meaningful.\n\nWith Trisandhya, users gain access to a range of worship conveniences: Trisandhya prayer audio chanted in a clear and calming voice, the full prayer text with its meaning, and automatic prayer time reminders adjusted to the user\'s location. Complete with auspicious day schedules and a worship calendar, Trisandhya is a digital companion for keeping the mind pure and improving spiritual quality every day.', 100, '[\"android\",\"ios\"]', 'available', NULL, NULL, 'https://apps.apple.com/id/app/trisandhya-kalender-bali/id6820374083?l=id', 'https://play.google.com/store/apps/details?id=com.codebasedigital.trisandhya&pcampaignid=web_share', 'images/products/trisandya.webp', '[\"images\\/products\\/trisandya.webp\",\"images\\/trisandhya\\/trisandhya1.webp\",\"images\\/trisandhya\\/trisandhya2.webp\",\"images\\/trisandhya\\/trisandhya3.webp\"]', '[\"Audio pelantunan doa Trisandya\",\"Teks doa lengkap beserta terjemahan dan maknanya\",\"Pengingat waktu sembahyang otomatis\",\"Penyesuaian pengingat berdasarkan lokasi pengguna\",\"Panduan doa dan puja harian\",\"Informasi hari baik dan jadwal persembahyangan\",\"Kalender kegiatan spiritual Hindu\"]', '[\"Trisandhya prayer chanting audio\",\"Full prayer text with translation and meaning\",\"Automatic prayer time reminders\",\"Location-based reminder adjustment\",\"Daily prayer and worship guide\",\"Auspicious day information and worship schedule\",\"Hindu spiritual activity calendar\"]', NULL, '[\"images\\/trisandhya\\/trisandhya1.webp\",\"images\\/trisandhya\\/trisandhya2.webp\",\"images\\/trisandhya\\/trisandhya3.webp\",\"images\\/trisandhya\\/trisandhya4.webp\",\"images\\/trisandhya\\/trisandhya5.webp\"]', '2026-12-15 20:57:47', '2026-12-20 22:21:02', NULL, NULL),
(5, 'absenyuk', 'AbsenYuk - Online Employee Attendance App', 'AbsenYuk - Online Employee Attendance App', 'mobile-app', 'Employee Attendance App', 'Aplikasi absensi karyawan digital yang memudahkan perusahaan mengelola kehadiran, pengajuan cuti, dan riwayat absensi secara praktis dalam satu platform.', 'A digital employee attendance app that helps companies manage attendance, leave requests, and attendance history in one practical platform.', '<p>AbsenYuk merupakan aplikasi mobile yang dirancang untuk membantu perusahaan dan organisasi mengelola kehadiran, perizinan, serta cuti karyawan dalam satu platform digital. Aplikasi ini menghadirkan solusi pengelolaan absensi yang lebih efisien, praktis, dan terstruktur, sehingga karyawan dapat melakukan pencatatan kehadiran serta mengakses berbagai informasi terkait aktivitas kerja melalui smartphone kapan saja dan di mana saja.Aplikasi ini dilengkapi dengan fitur pencatatan kehadiran masuk dan pulang menggunakan foto selfie secara real-time, pencatatan waktu secara otomatis, serta verifikasi lokasi untuk memastikan absensi dilakukan dari lokasi kerja yang terdaftar. Selain itu, tersedia fitur riwayat kehadiran yang menampilkan informasi lengkap mengenai status kehadiran, seperti hadir, terlambat, alpha, dan lembur. Pengguna juga dapat melihat detail waktu masuk dan pulang, lokasi absensi, serta bukti foto selfie sebagai pendukung validitas data kehadiran.Untuk mendukung pengelolaan perizinan karyawan, AbsenYuk menyediakan sistem pengajuan cuti tahunan maupun cuti khusus, seperti cuti sakit, cuti melahirkan, dan cuti izin. Pengguna dapat mengisi detail pengajuan, menentukan tanggal cuti, menyertakan alasan dan lampiran, serta mengirimkan permohonan kepada atasan untuk mendapatkan persetujuan. Aplikasi ini juga menyediakan informasi saldo cuti, riwayat pengajuan, dan kalender hari libur agar karyawan dapat memantau hak serta jadwal cuti dengan lebih mudah.Dari sisi keamanan dan pengelolaan data, AbsenYuk mengutamakan sistem verifikasi akun, perlindungan data, serta penyimpanan informasi kehadiran yang terpusat untuk mendukung penyajian laporan secara akurat. Dengan antarmuka modern, navigasi sederhana, dan fitur yang saling terintegrasi, aplikasi ini membantu menyederhanakan proses administrasi kehadiran, meningkatkan produktivitas karyawan, serta mendukung perusahaan dalam membangun sistem manajemen absensi yang lebih aman, transparan, dan terorganisir.</p>', 'AbsenYuk is a mobile app designed to help companies and organizations manage employee attendance, permits, and leave in one digital platform. It provides a more efficient, practical, and structured attendance solution, so employees can record attendance and access work-related information from their smartphone anytime, anywhere.\n\nThe app includes clock-in and clock-out attendance using real-time selfie photos, automatic time recording, and location verification to ensure attendance is taken from a registered workplace. There is also an attendance history feature with complete details on attendance status such as present, late, absent, and overtime. Users can view clock-in/out details, attendance location, and selfie proof to support the validity of attendance data.\n\nTo support employee leave management, AbsenYuk provides an online request system for annual leave and special leave such as sick leave, maternity leave, and permitted absence. Users can fill in request details, set leave dates, attach a reason and supporting files, and send the request to their supervisor for approval. The app also provides leave balance information, request history, and a holiday calendar so employees can track their entitlements and schedule more easily.\n\nOn the security and data management side, AbsenYuk prioritizes account verification, data protection, and centralized attendance storage to support accurate reporting. With a modern interface, simple navigation, and integrated features, the app simplifies attendance administration, boosts employee productivity, and helps companies build a safer, more transparent, and better organized attendance management system.', 100, '[\"web\"]', 'available', 'https://absenyuk.id/login', NULL, NULL, NULL, 'images/products/absenyuk.png', '[\"images\\/products\\/absenyuk.png\",\"images\\/absenyuk\\/absenthumb1.webp\",\"images\\/absenyuk\\/absenthumb2.webp\",\"images\\/absenyuk\\/absenthumb3.webp\"]', '[\"Sistem absensi karyawan digital\",\"Pengelolaan dan pemantauan kehadiran karyawan\",\"Pengajuan cuti secara online\",\"Riwayat kehadiran karyawan\",\"Informasi dan pencatatan aktivitas absensi\",\"Tampilan aplikasi yang praktis dan mudah digunakan\",\"Pengelolaan administrasi kehadiran dalam satu platform\"]', '[\"Digital employee attendance system\",\"Employee attendance management and monitoring\",\"Online leave requests\",\"Employee attendance history\",\"Attendance activity information and records\",\"Practical and easy-to-use app interface\",\"Attendance administration in one platform\"]', NULL, '[\"images\\/absenyuk\\/absenyuk1.webp\",\"images\\/absenyuk\\/absenyuk2.webp\",\"images\\/absenyuk\\/absenyuk3.webp\",\"images\\/absenyuk\\/absenyuk4.webp\",\"images\\/absenyuk\\/absenyuk5.webp\"]', '2026-12-15 20:57:47', '2026-12-20 22:21:02', NULL, NULL),
(6, 'natya-membership', 'Natya Membership', 'Natya Membership', 'mobile-app', 'Loyalty & Membership App', 'Aplikasi loyalty dan membership digital untuk tamu Natya Hotel Group di Bali. Nikmati promo eksklusif, jelajahi hotel dan restoran, serta klaim voucher menginap dalam satu platform.', 'A loyalty and membership app for Natya Hotel Group guests in Bali. Enjoy exclusive promos, explore hotels and restaurants, and claim stay vouchers in one platform.', '<p>Natya Membership merupakan aplikasi loyalty dan membership berbasis mobile yang dikembangkan untuk seluruh tamu Natya Hotel Group di Bali. Aplikasi ini menjadi platform digital yang memungkinkan anggota menikmati berbagai keuntungan eksklusif, mulai dari melihat seluruh cabang Hotel Natya, menjelajahi restoran yang berada dalam jaringan Natya, hingga melakukan klaim voucher menginap secara langsung melalui aplikasi.Dirancang untuk meningkatkan pengalaman tamu dan memperkuat loyalitas pelanggan, Natya Membership menghadirkan seluruh layanan membership dalam satu aplikasi yang modern, praktis, dan mudah digunakan.Aplikasi ini dilengkapi sistem registrasi dan autentikasi pengguna, manajemen akun membership, direktori hotel dan restoran, sistem klaim voucher, serta berbagai benefit eksklusif bagi anggota. Pengguna juga dapat menjelajahi informasi properti, fasilitas, lokasi, menu restoran, dan berbagai penawaran menarik dari jaringan Natya Hotel.Untuk mendukung komunikasi dengan anggota, Natya Membership mengintegrasikan sistem push notification secara real-time yang digunakan untuk menyampaikan informasi promo terbaru, voucher, event hotel, dan pengumuman penting. Seluruh data membership, voucher, serta informasi hotel dikelola melalui sistem cloud database agar data dapat tersimpan dan tersinkronisasi secara real-time.Dengan desain antarmuka yang elegan, navigasi intuitif, dan pengalaman mobile yang responsif, Natya Membership menjadi solusi digital untuk meningkatkan kualitas layanan hospitality sekaligus memperkuat hubungan jangka panjang antara Natya Hotel Group dan pelanggan.</p>', 'Natya Membership is a mobile loyalty and membership app built for all guests of Natya Hotel Group in Bali. It is a digital platform where members enjoy exclusive benefits, from browsing every Natya Hotel branch and the restaurants within the Natya network to claiming stay vouchers directly in the app. Designed to enhance the guest experience and strengthen customer loyalty, Natya Membership brings all membership services together in one modern, practical, and easy-to-use app.\n\nThe app includes user registration and authentication, membership account management, a hotel and restaurant directory, a voucher claim system, and a range of exclusive member benefits. Users can also explore property information, facilities, locations, restaurant menus, and attractive offers across the Natya Hotel network.\n\nTo keep members informed, Natya Membership integrates real-time push notifications for the latest promos, vouchers, hotel events, and important announcements. All membership data, vouchers, and hotel information are managed in a cloud database so data is stored and synchronized in real time.\n\nWith an elegant interface, intuitive navigation, and a responsive mobile experience, Natya Membership is a digital solution for raising hospitality service quality while strengthening the long-term relationship between Natya Hotel Group and its customers.', 100, '[\"android\",\"ios\"]', 'available', NULL, 'https://www.instagram.com/reel/C_8QPU9O7Gc/?utm_source=ig_web_copy_link&fqnt=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==', 'https://apps.apple.com/id/app/natya-membership-app/id6711353392?l=id', 'https://play.google.com/store/apps/details?id=com.natyahotel.membership&pcampaignid=web_share', 'images/products/natya.png', '[\"images\\/products\\/natya.png\",\"images\\/natyahotel\\/natya1.webp\",\"images\\/natyahotel\\/natya2.webp\",\"images\\/natyahotel\\/natya3.webp\"]', '[\"Registrasi dan autentikasi akun anggota\",\"Profil dan manajemen akun membership\",\"Akses berbagai benefit dan keuntungan eksklusif anggota\",\"Direktori seluruh cabang Natya Hotel di Bali\",\"Informasi properti, fasilitas, dan lokasi hotel\",\"Direktori restoran dalam jaringan Natya\",\"Informasi menu, fasilitas, dan lokasi restoran\",\"Sistem klaim dan penukaran voucher menginap\",\"Promo khusus, diskon, dan reward membership\",\"Fitur eksplorasi hotel, restoran, dan penawaran\",\"Push notification untuk promo dan informasi terbaru\",\"Notifikasi voucher, event, dan pengumuman hotel\",\"Integrasi cloud database dan sinkronisasi data real-time\",\"Pengujian, debugging, dan optimasi performa aplikasi\"]', '[\"Member registration and authentication\",\"Member profile and membership account management\",\"Access to exclusive member benefits and privileges\",\"Directory of all Natya Hotel branches in Bali\",\"Hotel property, facility, and location information\",\"Restaurant directory within the Natya network\",\"Restaurant menu, facility, and location information\",\"Stay voucher claim and redemption system\",\"Special promos, discounts, and membership rewards\",\"Hotel, restaurant, and offer exploration\",\"Push notifications for the latest promos and news\",\"Voucher, event, and hotel announcement notifications\",\"Cloud database integration and real-time data sync\",\"App testing, debugging, and performance optimization\"]', NULL, '[\"images\\/natyahotel\\/natya1.webp\",\"images\\/natyahotel\\/natya2.webp\",\"images\\/natyahotel\\/natya3.webp\",\"images\\/natyahotel\\/natya4.webp\",\"images\\/natyahotel\\/natya5.webp\",\"images\\/natyahotel\\/natya6.webp\",\"images\\/natyahotel\\/natya7.webp\"]', '2026-12-15 20:57:47', '2026-12-20 22:21:02', '[\"user-round\",\"shield-check\",\"badge-check\",\"hotel\",\"map-pin\",\"utensils\",\"book-open\",\"ticket\",\"gift\",\"search\",\"bell\",\"megaphone\",\"cloud\",\"gauge\"]', '{\"Platform\":\"Mobile Application\",\"Frontend\":\"Native Mobile\",\"Backend\":\"API-Based Architecture\",\"Database\":\"Cloud Database\",\"Authentication\":\"User Authentication System\",\"Notification\":\"Push Notification Service\",\"Membership\":\"Digital Loyalty & Membership System\"}'),
(7, 'cococlub', 'CocoClub', 'CocoClub', 'mobile-app', 'Membership App', 'Aplikasi membership untuk pelanggan Coco Mart dengan sistem point, stamp, dan hadiah event.', 'A membership app for Coco Mart customers with points, stamps, and event rewards.', 'CocoClub adalah aplikasi membership yang dirancang untuk meningkatkan loyalitas pelanggan jaringan Coco Supermarket dan Coco Mart. Pelanggan dapat menunjukkan barcode atau QR Code member saat bertransaksi, mengumpulkan point, lalu menukarkannya menjadi stamp. Stamp tersebut dapat digunakan untuk mengikuti event seperti Cocofest dan memperebutkan berbagai hadiah menarik. Aplikasi juga menyediakan informasi lokasi toko, promo produk, serta riwayat transaksi, penukaran, dan undian, semuanya dalam tampilan cerah dan mudah digunakan.', 'CocoClub is a membership app designed to increase customer loyalty across the Coco Supermarket and Coco Mart network. Customers can show their member barcode or QR Code when shopping, collect points, and redeem them for stamps. Stamps can be used to join events such as Cocofest and compete for various exciting prizes. The app also provides store location information, product promos, and transaction, redemption, and raffle history, all in a bright and easy-to-use interface.', 100, '[\"android\"]', 'available', NULL, NULL, 'https://apps.apple.com/id/app/cococlub-membership/id6776946851?l=id', 'https://play.google.com/store/apps/details?id=com.cocogroupbali.membership&pcampaignid=web_share', 'images/products/CocoClub.png', '[\"images\\/products\\/CocoClub.png\",\"images\\/cococlub\\/cocogallery2.webp\",\"images\\/cococlub\\/cocogallery3.webp\",\"images\\/cococlub\\/cocogallery4.webp\"]', '[\"Profil member dengan status keanggotaan aktif\",\"Barcode dan QR Code member yang berubah otomatis setiap 2 menit demi keamanan\",\"Pengumpulan dan penukaran point menjadi stamp (500 point = 1 stamp)\",\"Informasi jumlah point, stamp, dan kupon yang dimiliki\",\"Event dan program hadiah seperti Cocofest dengan penukaran stamp\",\"Daftar lokasi toko lengkap dengan tombol navigasi peta\",\"Promo dan produk pilihan langsung di beranda\",\"Riwayat transaksi, redeem, dan undian\",\"Pencarian cepat dan navigasi bawah yang praktis\"]', '[\"Member profile with active membership status\",\"Member barcode and QR Code that refresh automatically every 2 minutes for security\",\"Collecting and redeeming points into stamps (500 points = 1 stamp)\",\"Information on the points, stamps, and coupons you own\",\"Events and reward programs such as Cocofest with stamp redemption\",\"Store location list with map navigation buttons\",\"Featured promos and products right on the home screen\",\"Transaction, redemption, and raffle history\",\"Quick search and practical bottom navigation\"]', NULL, '[\"images\\/cococlub\\/coco.webp\",\"images\\/cococlub\\/coco2.webp\",\"images\\/cococlub\\/coco3.webp\",\"images\\/cococlub\\/coco4.webp\",\"images\\/cococlub\\/coco5.webp\",\"images\\/cococlub\\/coco6.webp\",\"images\\/cococlub\\/coco7.webp\"]', '2026-12-15 23:37:55', '2026-12-20 22:21:39', NULL, NULL),
(8, 'ljk-site', 'LJK Site', 'LJK Site', 'corporate-website', 'Company Profile', 'Aplikasi monitoring proyek konstruksi untuk absensi lokasi, laporan harian, dan pengajuan material.', 'A construction project monitoring app for location-based attendance, daily reports, and material requests.', 'LJK Site Monitor adalah solusi digital untuk memantau pekerjaan proyek konstruksi secara terstruktur dan real-time. Tim lapangan dapat melakukan absensi berbasis GPS dengan verifikasi wajah, membuat laporan harian maupun mingguan lengkap dengan foto, serta mengajukan kebutuhan material dan melacak statusnya. Dashboard menampilkan jadwal presensi, jam kerja, dan menu aktivitas utama dalam satu tampilan, sehingga koordinasi antara pekerja lapangan dan pengelola proyek menjadi lebih cepat, transparan, dan akurat.', 'LJK Site Monitor is a digital solution for monitoring construction work in a structured and real-time way. Field teams can clock in with GPS-based attendance and face verification, create daily and weekly reports complete with photos, and request materials while tracking their status. The dashboard shows attendance schedules, working hours, and the main activity menu in one view, making coordination between field workers and project managers faster, more transparent, and more accurate.', 100, '[\"android\"]', 'available', NULL, 'https://www.instagram.com/reel/C-2pw5ivSJz/?utm_source=ig_web_copy_link&dmpr=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==', NULL, 'https://play.google.com/store/apps/details?id=id.ljk.monitor&pcampaignid=web_share', 'images/products/ljkthumb.png', '[\"images\\/products\\/ljkthumb.png\",\"images\\/ljksite\\/ljk1.webp\",\"images\\/ljksite\\/ljk2.webp\",\"images\\/ljksite\\/ljk3.webp\"]', '[\"Login aman dengan username dan password atau akun Google\",\"Dashboard kerja real-time dengan jam digital dan jadwal presensi harian\",\"Absensi berbasis lokasi GPS dengan peta dan titik koordinat otomatis\",\"Rekam wajah untuk verifikasi kehadiran\",\"Laporan harian dan mingguan yang terstruktur\",\"Filter laporan berdasarkan operasional dan tanggal\",\"Pengajuan material dengan pelacakan status\",\"Pemantauan aktivitas tim langsung dari beranda\"]', '[\"Secure login with username and password or a Google account\",\"Real-time work dashboard with a digital clock and daily attendance schedule\",\"GPS-based attendance with a map and automatic coordinate points\",\"Face capture for attendance verification\",\"Structured daily and weekly reports\",\"Report filters by operation and date\",\"Material requests with status tracking\",\"Live team activity monitoring from the home screen\"]', NULL, '[\"images\\/ljksite\\/ljk1.webp\",\"images\\/ljksite\\/ljk2.webp\",\"images\\/ljksite\\/ljk3.webp\",\"images\\/ljksite\\/ljk4.webp\",\"images\\/ljksite\\/ljk5.webp\",\"images\\/ljksite\\/ljk6.webp\"]', '2026-12-15 23:37:55', '2026-12-20 22:21:39', NULL, NULL),
(9, 'loka-nusantara', 'Loka Nusantara', 'Loka Nusantara', 'mobile-app', 'Travel & Culture', 'Aplikasi panduan wisata budaya Bali: tradisi, tempat ibadah, kalender upacara, dan jejak cerita.', 'A Bali cultural travel guide app: traditions, places of worship, ceremony calendar, and story trails.', 'Loka Nusantara membantu wisatawan dan pecinta budaya menjelajahi tradisi, tempat ibadah, dan kuliner lokal Bali. Aplikasi menghadirkan Story Trail berupa rute perjalanan bertema sejarah lengkap dengan cerita di setiap pemberhentian, panduan audio untuk mendengarkan kisah sebuah tempat, serta peta interaktif dengan kategori destinasi seperti tradisi, pura, masjid, dan gereja. Kalender Tradisi dan Budaya menampilkan hari raya, upacara, dan festival yang akan datang, sementara asisten Tanya Loka siap menjawab pertanyaan tentang tiap destinasi.', 'Loka Nusantara helps travelers and culture lovers explore the traditions, places of worship, and local cuisine of Bali. The app offers Story Trail, history-themed travel routes complete with a story at every stop, an audio guide to listen to the tale of a place, and an interactive map with destination categories such as traditions, temples, mosques, and churches. The Traditions and Culture Calendar shows upcoming holidays, ceremonies, and festivals, while the Tanya Loka assistant is ready to answer questions about each destination.', 100, '[\"android\"]', 'available', NULL, NULL, NULL, 'https://play.google.com/store/apps/details?id=id.semotif.mobile&pcampaignid=web_share', 'images/products/lokathumb.png', '[\"images\\/products\\/lokathumb.png\",\"images\\/lokanusantara\\/loka1.webp\",\"images\\/lokanusantara\\/loka2.webp\",\"images\\/lokanusantara\\/loka3.webp\"]', '[\"Story Trail: rute perjalanan bertema lengkap dengan kisah tiap pemberhentian\",\"Panduan audio dengan pilihan kecepatan lambat, normal, dan cepat\",\"Peta interaktif dengan penanda destinasi dan filter kategori\",\"Kategori destinasi: tradisi, pura, masjid, gereja, dan lainnya\",\"Kalender hari raya, upacara, dan festival Bali\",\"Asisten Tanya Loka untuk bertanya tentang sebuah tempat\",\"Rencana kunjungan, ulasan, dan petunjuk arah\",\"Pencarian destinasi dan penyimpanan favorit\"]', '[\"Story Trail: themed travel routes complete with the story of each stop\",\"Audio guide with slow, normal, and fast speed options\",\"Interactive map with destination markers and category filters\",\"Destination categories: traditions, temples, mosques, churches, and more\",\"Bali holiday, ceremony, and festival calendar\",\"Tanya Loka assistant to ask about a place\",\"Visit plans, reviews, and directions\",\"Destination search and saved favorites\"]', NULL, '[\"images\\/lokanusantara\\/loka1.webp\",\"images\\/lokanusantara\\/loka2.webp\",\"images\\/lokanusantara\\/loka3.webp\",\"images\\/lokanusantara\\/loka4.webp\",\"images\\/lokanusantara\\/loka5.webp\"]', '2026-12-15 23:37:55', '2026-12-20 22:21:39', NULL, NULL),
(10, 'morse-code', 'Morse Code', 'Morse Code', 'mobile-app', 'Utility App', 'Aplikasi penerjemah kode Morse dua arah dengan mode tap sinyal dan lampu sinyal.', 'A two-way Morse code translator with a signal tap mode and a signal lamp.', 'Morse Code adalah aplikasi utilitas untuk menerjemahkan teks ke kode Morse dan sebaliknya dengan cepat. Pengguna dapat mengetik pesan lalu memutar sinyalnya dengan kecepatan yang bisa diatur dalam WPM, atau memakai mode Tap untuk mengetuk titik dan garis secara langsung. Tersedia pula kamus alfabet Morse lengkap untuk huruf, angka, dan simbol, serta riwayat pesan yang dapat difavoritkan. Tampilannya bersih dengan visual titik dan garis berwarna yang mudah dibaca, cocok untuk belajar, pramuka, maupun komunikasi sinyal.', 'Morse Code is a utility app for quickly translating text to Morse code and back. Users can type a message and play its signal at an adjustable speed in WPM, or use Tap mode to key dots and dashes directly. A complete Morse alphabet dictionary for letters, numbers, and symbols is also available, along with a message history that can be favorited. The clean interface with color-coded dots and dashes is easy to read, making it suitable for learning, scouting, and signal communication.', 100, '[\"android\"]', 'available', NULL, NULL, NULL, 'https://play.google.com/store/apps/details?id=com.codebasedigital.morsecode&pcampaignid=web_share', 'images/products/morsecode.png', '[\"images\\/products\\/morsecode.png\",\"images\\/morsecode\\/morse1.webp\",\"images\\/morsecode\\/morse2.webp\",\"images\\/morsecode\\/morse3.webp\"]', '[\"Penerjemah dua arah: teks ke Morse dan Morse ke teks\",\"Pemutaran sinyal dengan kecepatan yang dapat diatur (WPM)\",\"Signal lamp untuk menampilkan sinyal secara visual\",\"Mode Tap: ketuk untuk membuat titik dan garis, huruf terbentuk otomatis\",\"Kamus alfabet Morse untuk huruf, angka, dan simbol\",\"Riwayat pesan dengan pencarian dan filter favorit\",\"Salin dan simpan hasil terjemahan dengan mudah\",\"Batas input 500 karakter per pesan\"]', '[\"Two-way translator: text to Morse and Morse to text\",\"Signal playback with adjustable speed (WPM)\",\"Signal lamp to display the signal visually\",\"Tap mode: tap to create dots and dashes, letters form automatically\",\"Morse alphabet dictionary for letters, numbers, and symbols\",\"Message history with search and favorite filter\",\"Easily copy and save translation results\",\"500-character input limit per message\"]', NULL, '[\"images\\/morsecode\\/morse1.webp\",\"images\\/morsecode\\/morse2.webp\",\"images\\/morsecode\\/morse3.webp\",\"images\\/morsecode\\/morse4.webp\",\"images\\/morsecode\\/morse5.webp\"]', '2026-12-15 23:37:55', '2026-12-20 22:21:39', NULL, NULL),
(11, 'sanga-hospital', 'Sanga Hospital', 'Sanga Hospital', 'mobile-app', 'Hospital Website', 'Aplikasi hospitality Sanga Sanga untuk menjelajahi villa, layanan wellness, dan reservasi.', 'The Sanga Sanga hospitality app for exploring villas, wellness services, and reservations.', 'Aplikasi ini menghadirkan pengalaman digital untuk Sanga Sanga, mulai dari menjelajahi properti villa, kamar, layanan, restoran, penawaran khusus, hingga galeri foto. Pengguna dapat melihat paket menginap seperti Rejuvenation Through Silence, mengeksplorasi villa dengan private pool, mengetahui venue acara, serta menikmati layanan spa dan wellness. Navigasi yang sederhana dan visual yang elegan memudahkan tamu melakukan pemesanan villa maupun spa langsung dari aplikasi.', 'This app delivers a digital experience for Sanga Sanga, from exploring villa properties, rooms, services, restaurants, special offers, and photo galleries. Users can view stay packages such as Rejuvenation Through Silence, explore villas with private pools, discover event venues, and enjoy spa and wellness services. Simple navigation and elegant visuals make it easy for guests to book villas or spa treatments right from the app.', 100, '[\"android\"]', 'available', NULL, NULL, NULL, 'https://play.google.com/store/apps/details?id=com.booknpay.sangasangahospitality&pcampaignid=web_share', 'images/products/sangasanga.png', '[\"images\\/products\\/sangasanga.png\",\"images\\/sangahospital\\/sanga1.webp\",\"images\\/sangahospital\\/sanga2.webp\",\"images\\/sangahospital\\/sanga3.webp\"]', '[\"Beranda dengan menu cepat: properti, kamar, layanan, restoran, penawaran, dan galeri\",\"Katalog properti dan villa dengan fasilitas private pool dan internet cepat\",\"Paket dan penawaran khusus menginap\",\"Informasi venue untuk acara dan perayaan\",\"Layanan wellness dan spa\",\"Galeri foto dengan filter produk dan atribut\",\"Pemesanan villa dan spa melalui tab Book\",\"Navigasi bawah: Explore, Properties, Wellness, dan Book\"]', '[\"Home screen with quick menu: properties, rooms, services, restaurants, offers, and gallery\",\"Property and villa catalog with private pool and fast internet facilities\",\"Special stay packages and offers\",\"Venue information for events and celebrations\",\"Wellness and spa services\",\"Photo gallery with product and attribute filters\",\"Villa and spa booking through the Book tab\",\"Bottom navigation: Explore, Properties, Wellness, and Book\"]', NULL, '[\"images\\/sangahospital\\/sanga1.webp\",\"images\\/sangahospital\\/sanga2.webp\",\"images\\/sangahospital\\/sanga3.webp\",\"images\\/sangahospital\\/sanga4.webp\",\"images\\/sangahospital\\/sanga5.webp\",\"images\\/sangahospital\\/sanga6.webp\",\"images\\/sangahospital\\/sanga7.webp\"]', '2026-12-15 23:37:55', '2026-12-20 22:21:39', NULL, NULL),
(12, 'satua-bali', 'Satua Bali', 'Satua Bali', 'mobile-app', 'Educational App', 'Aplikasi baca dan dengar cerita rakyat Bali (satua) yang dapat diakses sepenuhnya offline.', 'A read-and-listen app for Balinese folk tales (satua) that works fully offline.', 'Satua Bali adalah aplikasi edukasi untuk melestarikan cerita rakyat Bali yang diwariskan turun-temurun. Tersedia belasan kisah dalam kategori fabel, dongeng, dan legenda, seperti I Siap Selem dan I Lutung teken I Kakua, lengkap dengan ilustrasi berwarna yang menarik. Pembaca dapat memilih bahasa Indonesia atau Bali, mengatur ukuran huruf, menyimpan cerita favorit, dan melanjutkan progres bacaan. Seluruh cerita, gambar, dan huruf tersimpan di dalam aplikasi sehingga dapat dinikmati tanpa koneksi internet.', 'Satua Bali is an educational app for preserving Balinese folk tales passed down through generations. Dozens of stories are available in the fable, fairy tale, and legend categories, such as I Siap Selem and I Lutung teken I Kakua, complete with engaging colorful illustrations. Readers can choose Indonesian or Balinese, adjust the font size, save favorite stories, and resume reading progress. All stories, images, and fonts are stored inside the app, so they can be enjoyed without an internet connection.', 100, '[\"android\"]', 'available', NULL, NULL, NULL, 'https://play.google.com/store/apps/details?id=com.codebasedigital.satuabali&pcampaignid=web_share', 'images/products/satuabali.png', '[\"images\\/products\\/satuabali.png\",\"images\\/satuabali\\/satuabali1.webp\",\"images\\/satuabali\\/satuabali2.webp\",\"images\\/satuabali\\/satuabali3.webp\"]', '[\"Koleksi 12 satua dalam kategori fabel, dongeng, dan legenda\",\"Pilihan bahasa cerita dan aplikasi: Indonesia atau Bali\",\"Mode baca dengan pengaturan ukuran huruf\",\"Fitur dengar cerita (audio) pada setiap satua\",\"Simpan cerita favorit ke daftar Tersimpan\",\"Penanda progres bacaan dan estimasi waktu baca\",\"Pencarian cerita dan rekomendasi Pilihan untukmu\",\"Sepenuhnya offline, tanpa perlu internet\"]', '[\"Collection of 12 satua in the fable, fairy tale, and legend categories\",\"Story and app language options: Indonesian or Balinese\",\"Reading mode with font size settings\",\"Listen-to-story (audio) feature for every satua\",\"Save favorite stories to the Saved list\",\"Reading progress marker and estimated reading time\",\"Story search and Pilihan untukmu recommendations\",\"Fully offline, no internet needed\"]', NULL, '[\"images\\/satuabali\\/satuabali1.webp\",\"images\\/satuabali\\/satuabali2.webp\",\"images\\/satuabali\\/satuabali3.webp\",\"images\\/satuabali\\/satuabali4.webp\"]', '2026-12-15 23:37:55', '2026-12-20 22:22:21', NULL, NULL),
(13, 'tarot-ai', 'Tarot Ai', 'Tarot AI', 'mobile-app', 'Entertainment App', 'Aplikasi pembacaan kartu tarot dengan interpretasi AI untuk berbagai jenis pembacaan.', 'A tarot card reading app with AI interpretation for several types of readings.', '<p>Tarot AI mengajak pengguna menarik napas, mengajukan pertanyaan, dan membiarkan kartu berbicara. Tersedia beberapa jenis pembacaan seperti Daily Card, Past-Present-Future, Relationship, dan Crossroads. Pengguna memilih kartu dengan insting dari tumpukan yang dapat diacak ulang, lalu melihat makna kartu dalam posisi upright maupun reversed beserta kata kunci dan elemennya. Setiap pembacaan dilengkapi interpretasi AI yang merangkum pesan kartu dan saran praktis. Tampilan gelap bernuansa mistis dengan dukungan dua bahasa membuat pengalaman terasa tenang dan imersif.</p>', 'Tarot AI invites users to take a breath, ask a question, and let the cards speak. Several reading types are available, such as Daily Card, Past-Present-Future, Relationship, and Crossroads. Users pick cards by instinct from a deck they can reshuffle, then see each card\'s meaning in both upright and reversed positions along with its keywords and element. Every reading comes with an AI interpretation that summarizes the cards\' message and offers practical advice. A dark, mystical-looking interface with two-language support makes the experience feel calm and immersive.', 100, '[\"android\"]', 'available', NULL, NULL, NULL, 'https://play.google.com/store/apps/details?id=com.codebasedigital.tarotai&pcampaignid=web_share', 'images/products/tarotai.png', '[\"images\\/products\\/tarotai.png\",\"images\\/tarot\\/tarot1.webp\",\"images\\/tarot\\/tarot2.webp\",\"images\\/tarot\\/tarot3.webp\"]', '[\"Berbagai jenis pembacaan: Daily Card, Past-Present-Future, Relationship, dan Crossroads\",\"Pemilihan kartu interaktif dengan swipe dan opsi acak ulang\",\"Makna kartu upright dan reversed lengkap dengan kata kunci\",\"Informasi arcana, suit, dan elemen setiap kartu\",\"Interpretasi dan saran dari AI Reading\",\"Kolom pertanyaan atau niat untuk pembacaan personal\",\"Dukungan dua bahasa dengan tombol ganti bahasa\",\"Tema gelap yang nyaman dan bernuansa mistis\"]', '[\"Multiple reading types: Daily Card, Past-Present-Future, Relationship, and Crossroads\",\"Interactive card selection with swipe and a reshuffle option\",\"Upright and reversed card meanings with keywords\",\"Arcana, suit, and element information for each card\",\"Interpretation and advice from AI Reading\",\"Question or intention field for a personal reading\",\"Two-language support with a language switch button\",\"Comfortable dark theme with a mystical feel\"]', NULL, '[\"images\\/tarot\\/tarot1.webp\",\"images\\/tarot\\/tarot2.webp\",\"images\\/tarot\\/tarot3.webp\",\"images\\/tarot\\/tarot4.webp\"]', '2026-12-15 23:37:55', '2026-12-20 22:22:21', NULL, NULL),
(14, 'tekateki-silang', 'Teka-Teki Silang', 'Crossword Puzzle', 'game-dev', 'Puzzle Game', 'Game teka-teki silang bertema budaya Indonesia dengan level, TTS harian, dan statistik.', 'An Indonesian-culture-themed crossword game with levels, daily puzzles, and stats.', 'TTS Nusantara adalah game teka-teki silang berbahasa Indonesia yang mengangkat tema khas Nusantara, seperti Budaya Nusantara, Kuliner Daerah, Sejarah Indonesia, Jadul 90-an, Sepak Bola, dan Pengetahuan Umum. Setiap kategori memiliki 8 level dengan petunjuk mendatar dan menurun yang menantang. Tersedia TTS Harian untuk menjaga streak, koin untuk membuka huruf, serta fitur cek jawaban. Pemain juga dapat memantau statistik permainan dan meraih lencana pencapaian. Seluruh kategori dapat dimainkan secara offline.', 'TTS Nusantara is an Indonesian-language crossword game that celebrates the archipelago\'s themes, such as Nusantara Culture, Regional Cuisine, Indonesian History, 90s Nostalgia, Football, and General Knowledge. Each category has 8 levels with challenging across and down clues. A Daily Crossword keeps your streak going, coins unlock letters, and there is a check-answers feature. Players can also track game statistics and earn achievement badges. Every category can be played offline.', 100, '[\"android\"]', 'available', NULL, NULL, NULL, 'https://play.google.com/store/apps/details?id=com.codebasedigital.ttsnusantara&pcampaignid=web_share', 'images/products/ttnusantara.png', '[\"images\\/products\\/ttnusantara.png\",\"images\\/tekatekisilang\\/tekateki1.webp\",\"images\\/tekatekisilang\\/tekateki2.webp\",\"images\\/tekatekisilang\\/tekateki3.webp\"]', '[\"Banyak kategori tema: budaya, kuliner, sejarah, jadul 90-an, sepak bola, dan pengetahuan umum\",\"Total 48 level dengan petunjuk mendatar dan menurun\",\"TTS Harian dengan sistem streak\",\"Sistem koin untuk membuka huruf dan bantuan\",\"Fitur cek jawaban dan hadiah koin gratis\",\"Statistik permainan dan grafik level selesai 7 hari terakhir\",\"Lencana pencapaian\",\"Pengaturan suara, penanda huruf salah, pengingat harian, dan ukuran huruf\",\"Dapat dimainkan offline\"]', '[\"Many theme categories: culture, cuisine, history, 90s nostalgia, football, and general knowledge\",\"48 levels in total with across and down clues\",\"Daily crossword with a streak system\",\"Coin system to unlock letters and hints\",\"Check-answers feature and free coin rewards\",\"Game statistics and a 7-day completed level chart\",\"Achievement badges\",\"Sound, wrong-letter marker, daily reminder, and font size settings\",\"Playable offline\"]', NULL, '[\"images\\/tekatekisilang\\/tekateki1.webp\",\"images\\/tekatekisilang\\/tekateki2.webp\",\"images\\/tekatekisilang\\/tekateki3.webp\",\"images\\/tekatekisilang\\/tekateki4.webp\"]', '2026-12-15 23:37:55', '2026-12-20 22:22:21', NULL, NULL),
(15, 'hantugo', 'HantuGo: Tangkap dan Adu Hantu', 'HantuGo: Catch and Duel Ghosts', 'mobile-app', 'Mobile Game', 'Game petualangan berbasis AR untuk menangkap, mengoleksi, mempelajari, dan mengadu hantu dari mitologi serta cerita rakyat Nusantara.', 'An AR adventure game to catch, collect, study, and duel ghosts from Indonesian mythology and folklore.', '<p>Jelajahi Mitos Lokal, Tangkap Hantu, dan Jadilah Pemburu Terkuat! HantuGo adalah game petualangan berbasis lokasi yang mengangkat kekayaan mitologi dan cerita rakyat Indonesia ke dalam pengalaman bermain modern. Dengan teknologi Augmented Reality (AR) dan GPS, pemain dapat menjelajahi dunia nyata untuk menemukan dan menangkap berbagai hantu khas Nusantara.Kumpulkan ratusan jenis hantu melalui sistem Hantugo, pelajari asal-usul dan cerita di balik setiap hantu, serta tingkatkan kekuatan mereka melalui sistem evolusi. Tantang pemain lain dalam mode PvP (Player vs Player) menggunakan strategi dan kemampuan hantu yang telah dikumpulkan. Dilengkapi animasi 3D dengan karakter hantu khas Indonesia, HantuGo menghadirkan perpaduan eksplorasi, edukasi budaya, dan pertarungan yang seru.</p>', 'Explore Local Myths, Catch Ghosts, and Become the Strongest Hunter! HantuGo is a location-based adventure game that brings Indonesia\'s rich mythology and folklore into a modern gaming experience. With Augmented Reality (AR) and GPS technology, players can explore the real world to find and catch various ghosts unique to the archipelago.\n\nCollect hundreds of ghost types through the Hantugo system, learn the origin and story behind each ghost, and increase their power through an evolution system. Challenge other players in PvP (Player vs Player) mode using strategy and the abilities of the ghosts you have collected. Featuring 3D animation with distinctive Indonesian ghost characters, HantuGo blends exploration, cultural education, and exciting battles.', 100, '[\"android\"]', 'available', NULL, NULL, NULL, 'https://play.google.com/store/apps/details?id=com.codebasedigital.hantudex&pcampaignid=web_share', 'images/products/hantugo.png', '[\"images\\/products\\/hantugo.png\",\"images\\/hantugo\\/dashboardhantugowebp.webp\",\"images\\/hantugo\\/gameplayhantugo.webp\",\"images\\/hantugo\\/karakterhantugo.webp\"]', '[\"Eksplorasi hantu menggunakan AR dan Radar GPS\",\"Sistem Hantugo untuk mengoleksi dan mempelajari hantu Nusantara\",\"Mode pertarungan PvP antar pemain\",\"Sistem evolusi dan peningkatan kekuatan hantu\",\"Animasi 3D karakter hantu khas Indonesia\",\"Jelajahi mitologi dan cerita rakyat Nusantara\"]', '[\"Ghost exploration using AR and GPS Radar\",\"Hantugo system to collect and learn about archipelago ghosts\",\"PvP battle mode between players\",\"Ghost evolution and power upgrade system\",\"3D animation of distinctive Indonesian ghost characters\",\"Explore the mythology and folklore of the archipelago\"]', NULL, '[\"images\\/hantugo\\/dashboardhantugowebp.webp\",\"images\\/hantugo\\/gameplayhantugo.webp\",\"images\\/hantugo\\/karakterhantugo.webp\",\"images\\/hantugo\\/rewardhantugo.webp\"]', '2026-12-16 22:30:34', '2026-12-20 22:22:21', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('8fqhn4nJgCEArEiA7bPhCAN4QUkYQGyoMLADk3Zi', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) OpenCode/2.0.26 Chrome/152.0.7977.130 Electron/44.4.5 Safari/537.36', 'eyJfdG9rZW4iOiJTSHVwQUpIdWFoRDFhckU1MEQ1dEg3dEl1MWRLZzk5OFo2Vnhvb09oIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiZjczMGMzODQ4NzVkN2ZhZjA3NjBhNDA2YWE5MDVhZWRhYjExNmU3MjZlNjRkYjA5NWFiMjk3NmFkYjI4ZjQzNiJ9fSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FkbWluIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImZpbGFtZW50LmFkbWluLmF1dGgubG9naW4ifX0=', 1797848848),
('tqmeFnCMPMj8vrd2bWOdMWadib9B3HOTu3G2fodE', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJOa3E5NG45Tm82anQ3NFFObmVZWTlRUUNvMlRMMWYySnlLa3ozZnJFIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiVFN5REdGT2tOV3IwZjZhWEJXUHJLMUpOdzFYWUlmMWQ2YnBtMHVGRiJ9LCJ0YWJsZXMiOnsiMWNjZmU3YWU5MDlhZGUxZjNmZWQyMTY5ZTJlYjJmZTgxNWEyMDhjOGNlOTAwMTkxMzZlMjQ1NWQwYTM1NjZlNSI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImltYWdlIiwibGFiZWwiOiJJbWFnZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJOYW1lIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNhdGVnb3J5IiwibGFiZWwiOiJDYXRlZ29yeSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJnZW5yZSIsImxhYmVsIjoiR2VucmUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOmZhbHNlfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGxhdGZvcm1zIiwibGFiZWwiOiJQbGF0Zm9ybXMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicHJpY2UiLCJsYWJlbCI6IlByaWNlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN0YXR1cyIsImxhYmVsIjoiU3RhdHVzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InVwZGF0ZWRfYXQiLCJsYWJlbCI6IlVwZGF0ZWQgYXQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfV19LCIyMGEzODAyNmQ1OWUxMDM3OTBmY2RiNGQ3MzdkMjhmNTE1MmFhMTMxYWI1YjJhMjYyY2EyZjg0NTZlMWMwNzUzIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiaW1hZ2UiLCJsYWJlbCI6IkdhbWJhciIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJOYW1hIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNhdGVnb3J5IiwibGFiZWwiOiJLYXRlZ29yaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwcmljZSIsImxhYmVsIjoiSGFyZ2EiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidXBkYXRlZF9hdCIsImxhYmVsIjoiRGlwZXJiYXJ1aSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sIjljZTY2YzQyNGUwNTM3ZjE0ODM0ZmM3MmVhYTIwYmMzODM3NTdiYzAxMzU0MzgwNWNlZGYyYWM0YWQ5OGE5ZmIiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzZWN0aW9uIiwibGFiZWwiOiJCYWdpYW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoia2V5IiwibGFiZWwiOiJLdW5jaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ0ZXh0X2lkIiwibGFiZWwiOiJJbmRvbmVzaWEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOmZhbHNlfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidGV4dF9lbiIsImxhYmVsIjoiRW5nbGlzaCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOnRydWUsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6ZmFsc2V9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ1cGRhdGVkX2F0IiwibGFiZWwiOiJEaXBlcmJhcnVpIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOmZhbHNlLCJpc1RvZ2dsZWFibGUiOnRydWUsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6dHJ1ZX1dfX19LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiJjNjlmY2EzNDhhMTg0ZmZkYTUwYzY1M2FmOWUxNGI1ODZhMzRhYTE3YWExZDQ0NTM1MDY1ZjE1N2JkMDBjMGE5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9jYWxlIjoiZW4ifQ==', 1797849604);

-- --------------------------------------------------------

--
-- Struktur dari tabel `site_texts`
--

CREATE TABLE `site_texts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `text_id` text DEFAULT NULL,
  `text_en` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `site_texts`
--

INSERT INTO `site_texts` (`id`, `section`, `key`, `text_id`, `text_en`, `created_at`, `updated_at`) VALUES
(1, 'meta', 'meta.products', 'Produk Digital', 'Digital Products', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(2, 'nav', 'nav.home', 'Home', 'Home', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(3, 'nav', 'nav.about', 'About', 'About', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(4, 'nav', 'nav.products', 'Products', 'Products', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(5, 'nav', 'nav.partners', 'Partners', 'Partners', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(6, 'nav', 'nav.contact', 'Contact', 'Contact', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(7, 'nav', 'nav.open', 'Buka menu', 'Open menu', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(8, 'nav', 'nav.close', 'Tutup menu', 'Close menu', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(9, 'nav', 'nav.language', 'Bahasa', 'Language', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(10, 'hero', 'hero.title', 'Buat produk digital yang membantu bisnis tumbuh lebih cepat', 'Build digital products that help your business grow faster', '2026-12-21 02:22:36', '2026-12-21 02:25:25'),
(11, 'hero', 'hero.subtitle', 'Kami membangun software, aplikasi web, aplikasi Android/iOS, dan game untuk membantu bisnis tumbuh lebih cepat.', 'We build software, web apps, Android/iOS apps, and games to help your business grow faster.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(12, 'hero', 'hero.explore', 'Jelajahi Produk Kami', 'Explore Our Products', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(13, 'hero', 'hero.partners', 'Lihat mitra kami', 'See our partners', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(14, 'hero', 'hero.logo_alt', 'Logo Codebase Digital Solutions', 'Codebase Digital Solutions logo', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(15, 'about', 'about.title', 'Tentang Kami', 'About Us', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(16, 'about', 'about.body', 'Codebase Digital Solutions adalah software house di Bali yang merancang dan mengembangkan solusi digital komprehensif, mulai dari website, aplikasi mobile, hingga sistem bisnis terintegrasi. Selama beroperasi, kami telah dipercaya oleh lebih dari 25 mitra bisnis, meluncurkan 10+ aplikasi sukses, dan memiliki tim ahli dengan pengalaman lebih dari 5 tahun di industri teknologi. Melalui pendekatan arsitektur kode yang bersih dan desain UI/UX intuitif, kami memastikan setiap produk mampu mempercepat pertumbuhan bisnis Anda secara relevan dan terukur.', 'Codebase Digital Solutions is a software house in Bali that designs and builds end-to-end digital solutions, from websites and mobile apps to integrated business systems. Over the years we have earned the trust of more than 25 business partners, launched 10+ successful apps, and built a team of experts with 5+ years of experience in the tech industry. With clean code architecture and intuitive UI/UX design, we make sure every product moves your business forward in a relevant, measurable way.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(17, 'about', 'about.business_title', 'Bidang usaha', 'What we do', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(18, 'about', 'about.business_text', 'Pengembangan software & aplikasi.', 'Software & app development.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(19, 'about', 'about.focus_title', 'Fokus produk', 'Product focus', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(20, 'about', 'about.focus_text', 'Produk digital siap pakai & custom.', 'Ready-to-use & custom digital products.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(21, 'about', 'about.vision_title', 'Visi singkat', 'Our vision', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(22, 'about', 'about.vision_text', 'Menjadi mitra teknologi terpercaya.', 'To be a trusted technology partner.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(23, 'products', 'products.title', 'Produk Kami', 'Our Products', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(24, 'products', 'products.subtitle', 'Software · Aplikasi Web · Aplikasi Android · Pengembangan Game', 'Software · Web Application · Android Application · Game Development', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(25, 'products', 'products.platform', 'Platform', 'Platform', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(26, 'products', 'products.all', 'Semua', 'All', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(27, 'products', 'products.category', 'Kategori', 'Category', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(28, 'products', 'products.all_categories', 'Semua Kategori', 'All Categories', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(29, 'products', 'products.hint', 'Filter platform + kategori dapat dipakai bersamaan', 'Platform and category filters can be combined', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(30, 'products', 'products.empty', 'Belum ada produk yang cocok dengan filter ini.', 'No products match this filter yet.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(31, 'card', 'card.platform', 'Platform', 'Platform', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(32, 'card', 'card.view', 'Lihat Detail', 'View Details', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(33, 'store', 'store.download_on', 'Unduh di', 'Download on the', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(34, 'store', 'store.get_it_on', 'Dapatkan di', 'GET IT ON', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(35, 'store', 'store.open', 'BUKA', 'OPEN', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(36, 'store', 'store.visit', 'Kunjungi Website', 'Visit Website', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(37, 'partners', 'partners.title', 'Mitra Kami', 'Our Partners', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(38, 'partners', 'partners.subtitle', 'Logo, nama mitra, info kerja sama singkat.', 'Logos, partner names, and a short note on each collaboration.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(39, 'partners', 'partners.hint', 'Arahkan kursor ke deretan mitra untuk menjeda', 'Hover over the partner row to pause', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(40, 'why', 'why.title', 'Mengapa Memilih Kami', 'Why Choose Us', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(41, 'why', 'why.subtitle', 'Keunggulan, kompetensi teknologi, nilai & kualitas.', 'Strengths, technical expertise, value & quality.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(42, 'why', 'why.p1_title', 'Tim berpengalaman', 'Experienced team', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(43, 'why', 'why.p1_text', 'Dikerjakan engineer dengan rekam jejak proyek nyata.', 'Built by engineers with a track record of real projects.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(44, 'why', 'why.p2_title', 'Teknologi modern', 'Modern technology', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(45, 'why', 'why.p2_text', 'Stack terbaru yang mudah dirawat dan dikembangkan.', 'A current stack that is easy to maintain and extend.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(46, 'why', 'why.p3_title', 'Kualitas terjaga', 'Quality assured', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(47, 'why', 'why.p3_text', 'Proses QA dan code review di setiap rilis.', 'QA and code review on every release.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(48, 'why', 'why.p4_title', 'Dukungan purna jual', 'After-sales support', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(49, 'why', 'why.p4_text', 'Pendampingan setelah produk berjalan.', 'We stay with you after the product goes live.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(50, 'contact', 'contact.title', 'Mari bekerja sama', 'Let\'s work together', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(51, 'contact', 'contact.subtitle', 'Ajakan menggunakan produk atau menjadi mitra.', 'An invitation to use our products or become a partner.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(52, 'contact', 'contact.email', 'Email', 'Email', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(53, 'contact', 'contact.whatsapp', 'WhatsApp', 'WhatsApp', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(54, 'contact', 'contact.social', 'Media sosial', 'Social media', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(55, 'contact', 'contact.instagram', 'Instagram', 'Instagram', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(56, 'contact', 'contact.cta', 'Hubungi Kami', 'Contact Us', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(57, 'footer', 'footer.navigation', 'Navigasi', 'Navigation', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(58, 'footer', 'footer.contact', 'Kontak', 'Contact', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(59, 'footer', 'footer.social', 'Media sosial', 'Social media', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(60, 'footer', 'footer.instagram', 'Instagram', 'Instagram', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(61, 'footer', 'footer.rights', 'Hak cipta dilindungi.', 'All rights reserved.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(62, 'footer', 'footer.tagline', 'Solusi produk digital untuk bisnis Anda.', 'Digital product solutions for your business.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(63, 'detail', 'detail.back', 'Kembali ke Home', 'Back to Home', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(64, 'detail', 'detail.order', 'Pesan Produk', 'Order Product', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(65, 'detail', 'detail.visit', 'Kunjungi Website', 'Visit Website', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(66, 'detail', 'detail.demo', 'Lihat Demo', 'View Demo', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(67, 'detail', 'detail.app_store', 'App Store', 'App Store', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(68, 'detail', 'detail.google_play', 'Google Play', 'Google Play', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(69, 'detail', 'detail.features', 'Fitur Utama', 'Key Features', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(70, 'detail', 'detail.description', 'Deskripsi Produk', 'Product Description', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(71, 'detail', 'detail.description_sub', 'Penjelasan lengkap produk.', 'Full details about the product.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(72, 'detail', 'detail.docs', 'Dokumentasi', 'Documentation', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(73, 'detail', 'detail.docs_sub', 'Screenshot, video demo, dan panduan.', 'Screenshots, demo video, and guide.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(74, 'detail', 'detail.docs_hint', 'Geser atau pakai tombol untuk melihat semua frame', 'Drag or use the arrows to browse every frame', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(75, 'detail', 'detail.video_demo', 'Video demo', 'Demo video', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(76, 'detail', 'detail.screenshot', 'Screenshot :n', 'Screenshot :n', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(77, 'detail', 'detail.photo', 'Foto :n', 'Photo :n', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(78, 'detail', 'detail.prev', 'Frame sebelumnya', 'Previous frame', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(79, 'detail', 'detail.next', 'Frame berikutnya', 'Next frame', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(80, 'detail', 'detail.similar_title', 'Tertarik dengan produk yang mirip?', 'Interested in a similar product?', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(81, 'detail', 'detail.similar_text', 'Ceritakan kebutuhanmu, tim kami siap membantu membuatkan solusi serupa.', 'Tell us what you need and our team will help build a similar solution.', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(82, 'detail', 'detail.chat', 'Chat via WhatsApp', 'Chat via WhatsApp', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(83, 'categories', 'categories.company-profile', 'Profil Perusahaan', 'Company Profile', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(84, 'categories', 'categories.mobile-app', 'Aplikasi Mobile', 'Mobile App', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(85, 'categories', 'categories.on-demand', 'On-Demand', 'On-Demand', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(86, 'categories', 'categories.corporate-website', 'Website Perusahaan', 'Corporate Website', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(87, 'categories', 'categories.marketplace-service', 'Marketplace & Layanan', 'Marketplace & Service', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(88, 'categories', 'categories.web-dev', 'Pengembangan Web', 'Web Dev', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(89, 'categories', 'categories.software', 'Software', 'Software', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(90, 'categories', 'categories.game-dev', 'Pengembangan Game', 'Game Dev', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(91, 'whatsapp', 'whatsapp.default', 'Halo, saya tertarik dengan produk \":name\".', 'Hello, I am interested in the product \":name\".', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(92, 'whatsapp', 'whatsapp.order', 'Halo, saya ingin memesan produk \":name\".', 'Hello, I would like to order the product \":name\".', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(93, 'whatsapp', 'whatsapp.similar', 'Halo, saya tertarik dengan produk serupa \":name\".', 'Hello, I am interested in a product similar to \":name\".', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(94, 'company', 'company.email', 'codebasedigitalsolutions@gmail.com', 'codebasedigitalsolutions@gmail.com', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(95, 'company', 'company.whatsapp', '6281353300571', '6281353300571', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(96, 'company', 'company.address', 'Jl. Kemuda No.6, Tonja, Denpasar Utara, Bali 80237', 'Jl. Kemuda No.6, Tonja, Denpasar Utara, Bali 80237', '2026-12-21 02:22:36', '2026-12-21 02:22:36'),
(97, 'company', 'company.instagram', 'https://www.instagram.com/codebasedigital', 'https://www.instagram.com/codebasedigital', '2026-12-21 02:22:36', '2026-12-21 02:22:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Kayshie', 'ilham.offc1012@gmail.com', NULL, '$2y$12$xboF9uXEIctbEskgHkoAW.nhHidPU/K6ZFSW3FAe/4Q8jVf6dW7XK', 'XbOD8SpqSTxAYpE6mzb0MAAdci76x94ceYldFh5gaaVpHlQjvIQ2kFHnQugc', '2026-12-17 20:52:55', '2026-12-17 20:52:55');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `partners_name_unique` (`name`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `site_texts`
--
ALTER TABLE `site_texts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_texts_key_unique` (`key`),
  ADD KEY `site_texts_section_index` (`section`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `partners`
--
ALTER TABLE `partners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `site_texts`
--
ALTER TABLE `site_texts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
