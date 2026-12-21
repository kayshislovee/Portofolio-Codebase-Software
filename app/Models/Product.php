<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CTA_ORDER = 'order';       // produk belum terjual -> Pesan Produk
    public const CTA_VISIT = 'visit';       // produk web -> Kunjungi Website
    public const CTA_DOWNLOAD = 'download'; // produk app -> App Store / Google Play

    protected $fillable = [
        'slug', 'name', 'name_en', 'category', 'genre', 'short_description', 'short_description_en', 'description', 'description_en',
        'price', 'platforms', 'status', 'website_url', 'demo_url',
        'app_store_url', 'play_store_url', 'image', 'gallery', 'features', 'features_en',
        'video_url', 'screenshots', 'feature_icons', 'technologies',
    ];

    protected $casts = [
        'platforms' => 'array',
        'gallery' => 'array',
        'screenshots' => 'array',
        'features' => 'array',
        'features_en' => 'array',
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

    public function getLocalizedNameAttribute(): string
    {
        return $this->localizedValue('name');
    }

    public function getLocalizedShortDescriptionAttribute(): string
    {
        return $this->localizedValue('short_description');
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        return $this->localizedValue('description');
    }

    /**
     * @return array<int, string>
     */
    public function getLocalizedFeaturesAttribute(): array
    {
        $locale = app()->getLocale();
        if ($locale !== 'id') {
            $translated = $this->{'features_'.$locale} ?? null;
            if (is_array($translated) && $translated !== []) {
                return $translated;
            }
        }

        return $this->features ?? [];
    }

    /**
     * Pecah deskripsi (teks polos atau HTML dari editor) jadi paragraf bersih.
     *
     * @return array<int, string>
     */
    public function getDescriptionParagraphsAttribute(): array
    {
        $text = (string) $this->localized_description;
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text);
        $text = preg_replace('/<\/p>/i', "\n\n", $text);
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');

        $paragraphs = array_map('trim', preg_split("/\n{2,}/", $text) ?: []);

        return array_values(array_filter($paragraphs, fn ($paragraph) => $paragraph !== ''));
    }

    private function localizedValue(string $field): string
    {
        $locale = app()->getLocale();
        if ($locale !== 'id') {
            $value = $this->{$field.'_'.$locale} ?? null;
            if (filled($value)) {
                return (string) $value;
            }
        }

        return (string) ($this->{$field} ?? '');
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
        $message ??= __('ui.whatsapp.default', ['name' => $this->localized_name]);

        return 'https://wa.me/'.config('company.whatsapp').'?text='.rawurlencode($message);
    }
}
