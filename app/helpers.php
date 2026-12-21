<?php

use App\Models\SiteText;

if (! function_exists('ui')) {
    /**
     * Ambil teks UI dari database (bisa diedit di admin), fallback ke file bahasa.
     */
    function ui(string $key, array $replace = [], ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        static $texts = null;
        if ($texts === null) {
            try {
                $texts = SiteText::query()->get()->keyBy('key');
            } catch (\Throwable $e) {
                $texts = collect();
            }
        }

        $text = null;
        $record = $texts->get($key);
        if ($record) {
            $text = $locale === 'en'
                ? ($record->text_en ?: $record->text_id)
                : ($record->text_id ?: $record->text_en);
        }

        if (blank($text)) {
            $text = __('ui.'.$key, $replace, $locale);
        }

        foreach ($replace as $name => $value) {
            $text = str_replace(':'.$name, (string) $value, $text);
        }

        return $text;
    }
}
