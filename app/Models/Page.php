<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property array<string, mixed>|null $content
 * @property bool $is_published
 */
class Page extends Model
{
    protected $fillable = ['slug', 'title', 'content', 'is_published'];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /** @return array<string, mixed> */
    public function homepageFields(): array
    {
        $content = array_replace_recursive(config('homepage.content', []), $this->content ?? []);

        // Older homepage rows may contain an empty label from before this item was editable.
        if (! filled($content['menu']['nav_doctor'] ?? null)) {
            $content['menu']['nav_doctor'] = config('homepage.content.menu.nav_doctor', 'Doctor');
        }

        unset($content['hero']['hero_image_path']);

        return array_merge(
            $content['menu'] ?? [],
            $content['hero'] ?? [],
            $content['services'] ?? [],
            $content['footer'] ?? [],
        );
    }

    /** @param array<string, mixed> $fields */
    public function setHomepageFields(array $fields): void
    {
        $groups = [
            'menu' => ['nav_home', 'nav_about', 'nav_doctor', 'nav_services', 'nav_contact'],
            'hero' => ['hero_eyebrow', 'hero_title', 'hero_description', 'hero_button_label', 'hero_button_url'],
            'services' => ['services_title', 'services_description'],
            'footer' => ['footer_brand', 'footer_message', 'footer_copyright', 'footer_instagram_url', 'footer_facebook_url'],
        ];
        $content = $this->content ?? [];

        foreach ($groups as $group => $keys) {
            $content[$group] = array_replace($content[$group] ?? [], array_intersect_key($fields, array_flip($keys)));
        }

        $this->content = $content;
    }
}
