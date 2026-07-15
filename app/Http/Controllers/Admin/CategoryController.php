<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View { return view('admin.categories.index', ['items' => Category::withCount('subcategories')->orderBy('name')->get()]); }
    public function create(): View { return view('admin.categories.form', ['item' => new Category]); }
    public function store(Request $request): RedirectResponse { Category::create($this->data($request)); return redirect()->route('admin.categories.index')->with('success', 'Categoría creada.'); }
    public function edit(Category $category): View { return view('admin.categories.form', ['item' => $category]); }
    public function update(Request $request, Category $category): RedirectResponse { $category->update($this->data($request, $category)); return redirect()->route('admin.categories.index')->with('success', 'Categoría actualizada.'); }
    public function destroy(Category $category): RedirectResponse { abort_if($category->subcategories()->exists(), 422, 'La categoría contiene subcategorías.'); $category->delete(); return back()->with('success', 'Categoría eliminada.'); }
    private function data(Request $request, ?Category $category = null): array { $v=$request->validate(['name'=>['required','string','max:120'],'slug'=>['nullable','string','max:140','unique:categories,slug,'.($category?->id ?? 'NULL')],'description'=>['nullable','string','max:2000']]); $v['slug']=($v['slug'] ?? null) ?: Str::slug($v['name']); $v['active']=$request->boolean('active'); return $v; }
}
