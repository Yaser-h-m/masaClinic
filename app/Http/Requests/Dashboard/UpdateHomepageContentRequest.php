<?php

namespace App\Http\Requests\Dashboard;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateHomepageContentRequest extends FormRequest
{
    public const PAGE_KEYS = [
        'page_title',
        'nav_home', 'nav_about', 'nav_doctor', 'nav_services', 'nav_contact',
        'hero_eyebrow', 'hero_title', 'hero_description', 'hero_button_label', 'hero_button_url',
        'services_title', 'services_description',
        'footer_brand', 'footer_message', 'footer_copyright', 'footer_instagram_url', 'footer_facebook_url',
    ];

    public const SETTING_FIELDS = [
        'contact_title' => 'contact.title',
        'contact_description' => 'contact.description',
        'contact_email' => 'contact.email',
        'contact_phone' => 'contact.phone',
        'contact_address' => 'contact.address',
        'contact_whatsapp' => 'contact.whatsapp',
    ];

    public const CONTENT_KEYS = [
        'page_title',
        'nav_home', 'nav_about', 'nav_doctor', 'nav_services', 'nav_contact',
        'hero_eyebrow', 'hero_title', 'hero_description', 'hero_button_label', 'hero_button_url',
        'services_title', 'services_description',
        'contact_title', 'contact_description', 'contact_email', 'contact_phone', 'contact_address', 'contact_whatsapp',
        'footer_brand', 'footer_message', 'footer_copyright', 'footer_instagram_url', 'footer_facebook_url',
    ];

    public function authorize(): bool
    {
        return $this->user()?->can('clinic.settings.manage') ?? false;
    }

    /** @return array<string, array<int, string|Closure>> */
    public function rules(): array
    {
        $rules = collect(self::CONTENT_KEYS)->mapWithKeys(function (string $key) {
            $optional = in_array($key, [
                'contact_email', 'contact_phone', 'contact_address', 'contact_whatsapp',
                'footer_instagram_url', 'footer_facebook_url',
            ], true);

            return [$key => [$optional ? 'nullable' : 'required', 'string', 'max:2000']];
        })->all();

        $rules['hero_button_url'] = [
            'required', 'string', 'max:2048',
            function (string $attribute, mixed $value, Closure $fail): void {
                if (! is_string($value)) {
                    return;
                }

                $url = trim($value);
                $safe = Str::startsWith($url, '#')
                    || (Str::startsWith($url, '/') && ! Str::startsWith($url, '//'))
                    || Str::startsWith(Str::lower($url), ['https://', 'mailto:', 'tel:']);

                if (! $safe) {
                    $fail('Use a section link, a site path, or a secure URL.');
                }
            },
        ];
        $rules['contact_email'] = ['nullable', 'email', 'max:255'];
        $rules['page_title'] = ['required', 'string', 'max:255'];
        $rules['footer_instagram_url'] = ['nullable', 'url:https', 'max:2048'];
        $rules['footer_facebook_url'] = ['nullable', 'url:https', 'max:2048'];
        $rules['logo'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        $rules['hero_image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];

        return $rules;
    }
}
