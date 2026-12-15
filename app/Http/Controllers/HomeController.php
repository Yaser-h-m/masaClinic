<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $page = Page::query()->where('slug', 'home')->where('is_published', true)->firstOrFail();
        $settings = Setting::query()
            ->whereIn('key', [
                'brand.logo_path', 'contact.title', 'contact.description', 'contact.email',
                'contact.phone', 'contact.address', 'contact.whatsapp',
            ])
            ->pluck('value', 'key');
        $settingFields = [
            'contact.title' => 'contact_title',
            'contact.description' => 'contact_description',
            'contact.email' => 'contact_email',
            'contact.phone' => 'contact_phone',
            'contact.address' => 'contact_address',
            'contact.whatsapp' => 'contact_whatsapp',
        ];
        $contactContent = collect($settingFields)
            ->mapWithKeys(fn (string $field, string $key) => [$field => $settings->get($key, '')]);
        $content = array_merge($page->homepageFields(), $contactContent->all());
        $logoPath = $settings->get('brand.logo_path');
        $heroImagePath = $page->content['hero']['hero_image_path'] ?? null;

        return Inertia::render('Welcome', [
            'title' => $page->title,
            'content' => $content,
            'logoUrl' => $logoPath ? Storage::disk('public')->url($logoPath) : null,
            'heroImageUrl' => $heroImagePath ? Storage::disk('public')->url($heroImagePath) : null,
            'services' => Service::query()
                ->where('is_published', true)
                ->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn (Service $service) => [
                    'id' => $service->id,
                    'name' => $service->name,
                    'description' => $service->description,
                    'imageUrl' => $service->imageUrl(),
                ]),
        ]);
    }
}
