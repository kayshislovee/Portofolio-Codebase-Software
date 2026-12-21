<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CTA_ORDER = 'order';       // produk belum terjual -> Pesan Produk
    public const CTA_VISIT = 'visit';       // produk web -> Kunjungi Website
    public const CTA_DOWNLOAD = 'download'; // produk app -> App Store / Google Play

    protected $fillable = [
        'slug', 'name', 'category', 'genre', 'short_description', 'description',
        'price', 'platforms', 'status', 'website_url', 'demo_url',
        'app_store_url', 'play_store_url', 'image', 'gallery', 'features',
        'video_url', 'screenshots', 'feature_icons', 'technologies',
    ];

    protected $casts = [
        'platforms' => 'array',
        'gallery' => 'array',
        'screenshots' => 'array',
        'features' => 'array',
        'feature_icons' => 'array',
        'technologies' => 'array',
        'price' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getCategoryLabelAttribute(): string
    {
        $key = 'ui.categories.'.$this->category;

        return __($key) !== $key ? __($key) : config('company.categories.'.$this->category, $this->category);
    }

    public function getPlatformLabelsAttribute(): array
    {
        return collect($this->platforms ?? [])
            ->map(fn ($p) => config('company.platforms.'.$p, $p))
            ->all();
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->price ? 'Rp '.number_format($this->price, 0, ',', '.') : 'Hubungi kami';
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->status === 'available';
    }

    /**
     * Menentukan 3 kasus tombol di bawah harga pada halaman detail:
     *  1. Produk belum terjual           -> order    (Pesan Produk)
     *  2. Produk sudah jalan, tipe web   -> visit    (Kunjungi Website + Lihat Demo)
     *  3. Produk sudah jalan, tipe app   -> download (App Store / Google Play)
     */
    public function getCtaTypeAttribute(): string
    {
        $platforms = $this->platforms ?? [];
        $isApp = array_intersect($platforms, ['android', 'ios']) !== [];
        $isWebOnly = in_array('web', $platforms, true) && ! $isApp;

        // Produk web murni yang punya situs -> arahkan ke situsnya.
        if ($isWebOnly && $this->website_url) {
            return self::CTA_VISIT;
        }

        if ($this->is_available) {
            return self::CTA_ORDER;
        }

        // Produk hanya web -> kunjungi; punya android/ios -> download.
        // Jika multi-platform (web + app) dan ada link store, utamakan download.
        if ($isApp && ($this->app_store_url || $this->play_store_url)) {
            return self::CTA_DOWNLOAD;
        }

        return in_array('web', $platforms, true) ? self::CTA_VISIT : self::CTA_DOWNLOAD;
    }

    public function whatsappLink(?string $message = null): string
    {
        $message ??= __('ui.whatsapp.default', ['name' => $this->name]);

        return 'https://wa.me/'.config('company.whatsapp').'?text='.rawurlencode($message);
    }
}
