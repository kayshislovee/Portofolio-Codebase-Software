<?php

namespace Database\Seeders;

use App\Models\Partner;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            'Dashboard realtime', 'Manajemen pengguna', 'Notifikasi otomatis', 'Laporan & ekspor data',
            'Keamanan berlapis', 'Integrasi pembayaran', 'Multi bahasa', 'Dukungan teknis',
        ];
        $desc = "Produk ini dibangun dengan teknologi modern untuk membantu bisnis berjalan lebih efisien.\n\nDilengkapi fitur yang bisa disesuaikan dengan kebutuhan, mudah dipakai, dan siap dikembangkan lebih lanjut oleh tim kami.";

        $items = [
            // CASE download: sudah jalan, berbentuk aplikasi
            ['slug' => 'kasir-kita', 'name' => 'Kasir Kita', 'category' => 'mobile-app', 'genre' => 'Application',
             'short_description' => 'Aplikasi kasir dan stok untuk UMKM.', 'price' => 7500000,
             'platforms' => ['android', 'ios'], 'status' => 'sold',
             'app_store_url' => 'https://apps.apple.com', 'play_store_url' => 'https://play.google.com'],
            // CASE visit: sudah jalan, berbentuk web
            ['slug' => 'company-profile-nusantara', 'name' => 'Nusantara Corporate Site', 'category' => 'corporate-website', 'genre' => 'Web',
             'short_description' => 'Website company profile modern dan responsif.', 'price' => 5000000,
             'platforms' => ['web'], 'status' => 'sold',
             'website_url' => 'https://example.com', 'demo_url' => 'https://example.com/demo'],
            // CASE order: belum terjual
            ['slug' => 'ojek-on-demand', 'name' => 'Antar Cepat', 'category' => 'on-demand', 'genre' => 'Marketplace',
             'short_description' => 'Platform layanan on-demand untuk kurir lokal.', 'price' => 25000000,
             'platforms' => ['android', 'ios'], 'status' => 'available'],
            // CASE download
            ['slug' => 'puzzle-nusa', 'name' => 'Puzzle Nusa', 'category' => 'game-dev', 'genre' => 'Game',
             'short_description' => 'Game puzzle kasual bertema budaya Indonesia.', 'price' => 12000000,
             'platforms' => ['android'], 'status' => 'sold',
             'play_store_url' => 'https://play.google.com'],
            // CASE order
            ['slug' => 'inventory-pro', 'name' => 'Inventory Pro', 'category' => 'software', 'genre' => 'Software',
             'short_description' => 'Software manajemen gudang berbasis web.', 'price' => 18000000,
             'platforms' => ['web'], 'status' => 'available'],
            // CASE download (multi platform web + android, ada link store)
            ['slug' => 'pasar-jasa', 'name' => 'Pasar Jasa', 'category' => 'marketplace-service', 'genre' => 'Marketplace',
             'short_description' => 'Marketplace jasa freelance untuk komunitas lokal.', 'price' => 30000000,
             'platforms' => ['web', 'android'], 'status' => 'sold',
             'website_url' => 'https://example.com', 'play_store_url' => 'https://play.google.com'],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(['slug' => $item['slug']], $item + [
                'description' => $desc,
                'features' => $features,
            ]);
        }

        foreach (['Mitra Satu', 'Mitra Dua', 'Mitra Tiga', 'Mitra Empat', 'Mitra Lima'] as $name) {
            Partner::updateOrCreate(['name' => $name], ['info' => 'Kerja sama pengembangan produk digital.']);
        }
    }
}
