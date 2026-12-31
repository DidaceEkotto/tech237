<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Models\Platform;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $settings = Schema::hasTable('site_settings') ? SiteSetting::current() : new SiteSetting();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => Auth::guard('web')->user(),
            ],
            'siteSettings' => $settings,
            'navPlatforms' => fn () => Schema::hasTable('platforms')
                ? Platform::where('is_active', true)->orderBy('order')->get()
                : collect(),
            'navCategories' => fn () => Schema::hasTable('categories')
                ? Category::where('is_active', true)->orderBy('order')->get()
                : collect(),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }
}
