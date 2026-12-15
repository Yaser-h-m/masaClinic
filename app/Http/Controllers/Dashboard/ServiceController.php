<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('dashboard/services/Index', [
            'services' => Service::query()->orderBy('sort_order')->orderBy('id')->paginate(15),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('dashboard/services/Form', ['service' => null]);
    }

    public function edit(Service $service): Response
    {
        return Inertia::render('dashboard/services/Form', [
            'service' => [...$service->toArray(), 'image_url' => $service->imageUrl()],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:10000'],
            'is_published' => ['required', 'boolean'],
        ]);

        $data['image_path'] = $data['image']->store('homepage/services', 'public');
        if (! $data['image_path']) {
            throw new RuntimeException('Unable to store the service image.');
        }

        unset($data['image']);
        Service::create($data);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Service added.']);

        return to_route(request()->routeIs('dashboard.website.services.*') ? 'dashboard.website.edit' : 'dashboard.services.index');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:10000'],
            'is_published' => ['required', 'boolean'],
        ]);

        $previousImage = null;
        if ($request->hasFile('image')) {
            $previousImage = $service->image_path;
            $data['image_path'] = $request->file('image')->store('homepage/services', 'public');
            if (! $data['image_path']) {
                throw new RuntimeException('Unable to store the service image.');
            }
        }
        unset($data['image']);

        $service->update($data);

        if ($previousImage) {
            $service->deleteImage($previousImage);
        }
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Service updated.']);

        return to_route(request()->routeIs('dashboard.website.services.*') ? 'dashboard.website.edit' : 'dashboard.services.index');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->deleteImage();
        $service->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Service removed.']);

        return to_route(request()->routeIs('dashboard.website.services.*') ? 'dashboard.website.edit' : 'dashboard.services.index');
    }
}
