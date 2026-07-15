<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSegment;
use App\Models\Subcategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->with(['subcategory.category', 'segment', 'brand']);
        $term = trim($request->string('q'));
        $query->when($term !== '', fn ($q) => $q->where(fn ($x) => $x
            ->where('name', 'ilike', "%{$term}%")
            ->orWhere('model', 'ilike', "%{$term}%")
            ->orWhere('sku', 'ilike', "%{$term}%")
            ->orWhere('description', 'ilike', "%{$term}%")));
        $query->when($request->filled('category'), fn ($q) => $q->whereHas('subcategory.category', fn ($x) => $x->where('id', $request->integer('category'))));
        $query->when($request->filled('subcategory'), fn ($q) => $q->where('subcategory_id', $request->integer('subcategory')));
        $query->when($request->filled('brand'), fn ($q) => $q->where('brand_id', $request->integer('brand')));
        $query->when($request->filled('visibility'), fn ($q) => $q->where('active', $request->string('visibility') === 'active'));
        match ($request->string('stock')->toString()) {
            'out' => $query->where('stock', 0),
            'low' => $query->whereBetween('stock', [1, 5]),
            'available' => $query->where('stock', '>', 5),
            default => null,
        };
        match ($request->string('sort')->toString()) {
            'name' => $query->orderBy('name'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'stock_asc' => $query->orderBy('stock'),
            'stock_desc' => $query->orderByDesc('stock'),
            default => $query->orderBy('position')->latest(),
        };

        return view('admin.products.index', [
            'items' => $query->paginate(25)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'subcategories' => Subcategory::with('category')->orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'stats' => [
                'total' => Product::count(),
                'active' => Product::where('active', true)->count(),
                'low' => Product::whereBetween('stock', [1, 5])->count(),
                'out' => Product::where('stock', 0)->count(),
            ],
        ]);
    }

    public function create(): View { return view('admin.products.form', $this->formData(new Product)); }
    public function edit(Product $product): View { return view('admin.products.form', $this->formData($product)); }
    public function store(Request $request): RedirectResponse { Product::create($this->data($request)); return redirect()->route('admin.products.index')->with('success', 'Producto publicado correctamente.'); }
    public function update(Request $request, Product $product): RedirectResponse { $product->update($this->data($request, $product)); return redirect()->route('admin.products.index')->with('success', 'Producto actualizado.'); }
    public function destroy(Product $product): RedirectResponse { if ($product->image_path) Storage::disk('public')->delete($product->image_path); $product->delete(); return back()->with('success', 'Producto eliminado.'); }

    public function updateStock(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['stock' => ['required', 'integer', 'min:0', 'max:999999']]);
        $product->update($data);
        return back()->with('success', "Stock de {$product->display_name} actualizado.");
    }

    private function formData(Product $item): array
    {
        return ['item' => $item, 'subcategories' => Subcategory::with('category')->orderBy('name')->get(), 'segments' => ProductSegment::with('subcategory.category')->orderBy('name')->get(), 'brands' => Brand::orderBy('name')->get()];
    }

    private function data(Request $request, ?Product $item = null): array
    {
        $validated = $request->validate([
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'segment_id' => ['nullable', Rule::exists('product_segments', 'id')->where(fn ($q) => $q->where('subcategory_id', $request->integer('subcategory_id')))],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:180'], 'model' => ['nullable', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('products')->ignore($item)],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products')->ignore($item)],
            'description' => ['nullable', 'string', 'max:10000'], 'slide_text' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'], 'stock' => ['required', 'integer', 'min:0'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'], 'image' => ['nullable', 'image', 'max:10240'],
        ]);
        $validated['slug'] = ($validated['slug'] ?? null) ?: Str::slug(trim(($validated['model'] ?? '').' '.$validated['name']));
        $validated['position'] = $validated['position'] ?? 0;
        $validated['active'] = $request->boolean('active'); $validated['featured'] = $request->boolean('featured');
        $validated['on_home'] = $request->boolean('on_home'); $validated['on_slides'] = $request->boolean('on_slides');
        unset($validated['image']);
        if ($request->hasFile('image')) { if ($item?->image_path) Storage::disk('public')->delete($item->image_path); $validated['image_path'] = $request->file('image')->store('products', 'public'); }
        return $validated;
    }
}
