<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class BrandController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Brand::withCount('products');

        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('slug', 'like', "%{$s}%")
                    ->orWhere('website', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->query('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->query('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $brands = $query->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $metrics = [
            'total_brands' => Brand::count(),
            'active_brands' => Brand::where('is_active', true)->count(),
            'inactive_brands' => Brand::where('is_active', false)->count(),
            'linked_products' => Product::whereNotNull('brand_id')->count(),
        ];

        return Inertia::render('Admin/Brands/Index', [
            'brands' => $brands,
            'metrics' => $metrics,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:150|unique:brands,slug',
            'logo' => 'nullable|string|max:2048',
            'website' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        if (Brand::where('slug', $slug)->exists()) {
            $slug = $slug.'-'.Str::random(4);
        }

        Brand::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'logo' => $validated['logo'] ?? null,
            'website' => $validated['website'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->back()->with('success', 'Brand created successfully.');
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:150|unique:brands,slug,'.$brand->id,
            'logo' => 'nullable|string|max:2048',
            'website' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : $brand->slug;

        $brand->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'logo' => $validated['logo'] ?? null,
            'website' => $validated['website'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? $brand->is_active,
        ]);

        return redirect()->back()->with('success', 'Brand updated successfully.');
    }

    public function toggleStatus(Brand $brand): RedirectResponse
    {
        $brand->update(['is_active' => ! $brand->is_active]);

        return redirect()->back()->with('success', 'Brand status updated.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if ($brand->logo && str_starts_with($brand->logo, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $brand->logo));
        }

        $brand->products()->update(['brand_id' => null]);
        $brand->delete();

        return redirect()->back()->with('success', 'Brand deleted successfully.');
    }

    public function uploadLogo(Request $request): JsonResponse
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $url = ImageUploadService::storeOptimized($request->file('logo'), 'brands', 800);

        return response()->json([
            'url' => $url,
        ]);
    }
}
