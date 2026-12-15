<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class HomepagePageSeeder extends Seeder
{
    public function run(): void
    {
        $page = Page::firstOrCreate(
            ['slug' => 'home'],
            [
                'title' => config('homepage.title'),
                'content' => config('homepage.content'),
                'is_published' => true,
            ],
        );

        $page->content = $this->mergeDefaults(config('homepage.content'), $page->content ?? []);
        $page->save();
    }

    /** @param array<string, mixed> $defaults
     * @param  array<string, mixed>  $existing
     * @return array<string, mixed>
     */
    private function mergeDefaults(array $defaults, array $existing): array
    {
        foreach ($defaults as $key => $value) {
            if (is_array($value)) {
                $existing[$key] = $this->mergeDefaults($value, is_array($existing[$key] ?? null) ? $existing[$key] : []);
            } elseif (! array_key_exists($key, $existing) || $existing[$key] === null) {
                $existing[$key] = $value;
            }
        }

        return $existing;
    }
}
