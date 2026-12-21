<?php

namespace Database\Seeders;

use App\Models\SiteText;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class SiteTextSeeder extends Seeder
{
    public function run(): void
    {
        $id = Arr::dot(require lang_path('id/ui.php'));
        $en = Arr::dot(require lang_path('en/ui.php'));

        foreach (array_unique(array_merge(array_keys($id), array_keys($en))) as $key) {
            SiteText::firstOrCreate(['key' => $key], [
                'section' => explode('.', $key)[0],
                'text_id' => $id[$key] ?? null,
                'text_en' => $en[$key] ?? null,
            ]);
        }
    }
}
