<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $query = Brand::query()->withCount('products')->orderBy('position')->orderBy('name');
        $query->when($request->filled('q'), fn ($q) => $q->where('name', 'ilike', '%'.trim($request->string('q')).'%'));
        return view('admin.brands.index', ['items' => $query->paginate(25)->withQueryString()]);
    }

    public function create(): View { return view('admin.brands.form', ['item' => new Brand]); }
    public function edit(Brand $brand): View { return view('admin.brands.form', ['item' => $brand]); }
    public function store(Request $request): RedirectResponse { Brand::create($this->data($request)); return redirect()->route('admin.brands.index')->with('success', 'Marca creada.'); }
    public function update(Request $request, Brand $brand): RedirectResponse { $brand->update($this->data($request, $brand)); return redirect()->route('admin.brands.index')->with('success', 'Marca actualizada.'); }

    public function destroy(Brand $brand): RedirectResponse
    {
        abort_if($brand->products()->exists(), 422, 'La marca tiene productos asociados.');
        if ($brand->logo_path) Storage::disk('public')->delete($brand->logo_path);
        $brand->delete();
        return back()->with('success', 'Marca eliminada.');
    }

    private function data(Request $request, ?Brand $brand = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('brands')->ignore($brand)],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'logo' => ['nullable', 'image', 'max:4096'],
        ]);
        $data['position'] = $data['position'] ?? 0;
        $data['active'] = $request->boolean('active');
        unset($data['logo']);
        if ($request->hasFile('logo')) {
            if ($brand?->logo_path) Storage::disk('public')->delete($brand->logo_path);
            $data['logo_path'] = $request->file('logo')->store('brands', 'public');
        }
        return $data;
    }
}
