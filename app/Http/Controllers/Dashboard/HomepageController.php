<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateHomepageContentRequest;
use App\Models\Page;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Throwable;

class HomepageController extends Controller
{
    public function edit(): Response
    {
        $page = Page::query()->where('slug', 'home')->firstOrFail();
        $settingValues = Setting::query()
            ->whereIn('key', ['brand.logo_path', ...array_values(UpdateHomepageContentRequest::SETTING_FIELDS)])
            ->pluck('value', 'key');
        $settingsContent = collect(UpdateHomepageContentRequest::SETTING_FIELDS)
            ->mapWithKeys(fn (string $key, string $field) => [$field => $settingValues->get($key, '')]);
        $content = array_merge(['page_title' => $page->title], $page->homepageFields(), $settingsContent->all());
        $heroImagePath = $page->content['hero']['hero_image_path'] ?? null;

        return Inertia::render('dashboard/WebsiteEditor', [
            'content' => $content,
            'logoUrl' => $settingValues->get('brand.logo_path')
                ? Storage::disk('public')->url($settingValues->get('brand.logo_path'))
                : null,
            'heroImageUrl' => $heroImagePath ? Storage::disk('public')->url($heroImagePath) : null,
            'services' => Service::query()
                ->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn ($service) => [
                    ...$service->only(['id', 'name', 'description', 'sort_order', 'is_published']),
                    'image_url' => $service->imageUrl(),
                ]),
        ]);
    }

    public function update(UpdateHomepageContentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $pageFields = array_intersect_key($data, array_flip(UpdateHomepageContentRequest::PAGE_KEYS));
        $settingFields = UpdateHomepageContentRequest::SETTING_FIELDS;
        $replacedPaths = [];
        $newPaths = [];

        try {
            DB::transaction(function () use ($request, $data, $pageFields, $settingFields, &$replacedPaths, &$newPaths): void {
                $page = Page::query()->where('slug', 'home')->lockForUpdate()->firstOrFail();
                $page->title = $data['page_title'];
                $page->setHomepageFields(array_diff_key($pageFields, ['page_title' => true]));

                if ($request->hasFile('hero_image')) {
                    $path = $request->file('hero_image')->store('homepage', 'public');
                    if (! $path) {
                        throw new RuntimeException('Unable to store the homepage image.');
                    }

                    $newPaths[] = $path;
                    $content = $page->content ?? [];
                    $previousPath = $content['hero']['hero_image_path'] ?? null;
                    $content['hero']['hero_image_path'] = $path;
                    $page->content = $content;

                    if ($previousPath) {
                        $replacedPaths[] = $previousPath;
                    }
                }

                $page->save();

                foreach ($settingFields as $field => $key) {
                    Setting::updateOrCreate(['key' => $key], ['value' => $data[$field] ?? '']);
                }

                if ($request->hasFile('logo')) {
                    $path = $request->file('logo')->store('homepage', 'public');
                    if (! $path) {
                        throw new RuntimeException('Unable to store the homepage logo.');
                    }

                    $newPaths[] = $path;
                    $previousPath = Setting::query()->whereKey('brand.logo_path')->value('value');
                    Setting::updateOrCreate(['key' => 'brand.logo_path'], ['value' => $path]);

                    if ($previousPath) {
                        $replacedPaths[] = $previousPath;
                    }
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newPaths);
            throw $exception;
        }

        Storage::disk('public')->delete($replacedPaths);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Homepage content saved.']);

        return to_route('dashboard.website.edit');
    }
}
