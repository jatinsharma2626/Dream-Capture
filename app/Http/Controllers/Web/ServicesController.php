<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\cms\Page;
use App\Models\cms\Service;
use Illuminate\Support\Str;

class ServicesController extends Controller
{
    public function index()
    {
        $servicePage = Page::findByName('Services');
        $services = Service::query()
            ->with('tags')
            ->orderBy('id')
            ->get()
            ->values()
            ->map(function ($service, $index) {
                return [
                    'number' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    'title' => $service->title,
                    'description' => $service->description,
                    'tags' => $service->tags->pluck('tag')->toArray(),
                    'image_url' => $this->resolveImageUrl($service->image),
                    'image_alt' => $service->image_alt,
                    'reverse' => (bool) $service->reverse,
                ];
            })
            ->toArray();



        return view('web.services', compact('servicePage','services'));
    }

    protected function resolveImageUrl(?string $image): ?string
    {
        if (blank($image)) {
            return null;
        }

        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }

        if (request()) {
            return request()->getSchemeAndHttpHost() . '/' . ltrim($image, '/');
        }

        return asset($image);
    }
}
