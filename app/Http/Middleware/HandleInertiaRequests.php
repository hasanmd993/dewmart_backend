<?php

namespace App\Http\Middleware;

use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? array_merge($request->user()->toArray(), [
                    'roles' => $request->user()->getRoleNames(),
                    'permissions' => $request->user()->getAllPermissions()->pluck('name'),
                    'is_super_admin' => $request->user()->isAdmin(),
                ]) : null,
            ],
            'site_settings' => fn () => Cache::rememberForever('site_settings', function () {
                return Schema::hasTable('settings')
                    ? Setting::all()->pluck('value', 'key')->toArray()
                    : [];
            }),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'admin_notifications' => fn () => $request->user() && $request->is('admin*')
                ? Cache::remember('admin_notifications', 30, fn () => [
                    'pending_orders' => Order::where('status', 'pending')->count(),
                    'unread_inquiries' => Inquiry::where('status', 'unread')->count(),
                    'pending_reviews' => Review::where('status', 'pending')->count(),
                    'low_stock' => Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
                ])
                : null,
        ];
    }
}
