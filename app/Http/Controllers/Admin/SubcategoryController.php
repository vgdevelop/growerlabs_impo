<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubcategoryController extends Controller
{
    public function index(): View { return view('admin.subcategories.index', ['items'=>Subcategory::with('category')->withCount('products')->orderBy('name')->get()]); }
    public function create(): View { return view('admin.subcategories.form', ['item'=>new Subcategory,'categories'=>Category::orderBy('name')->get()]); }
    public function store(Request $r): RedirectResponse { Subcategory::create($this->data($r)); return redirect()->route('admin.subcategories.index')->with('success','Subcategoría creada.'); }
    public function edit(Subcategory $subcategory): View { return view('admin.subcategories.form', ['item'=>$subcategory,'categories'=>Category::orderBy('name')->get()]); }
    public function update(Request $r, Subcategory $subcategory): RedirectResponse { $subcategory->update($this->data($r,$subcategory)); return redirect()->route('admin.subcategories.index')->with('success','Subcategoría actualizada.'); }
    public function destroy(Subcategory $subcategory): RedirectResponse { abort_if($subcategory->products()->exists(),422,'La subcategoría contiene productos.'); $subcategory->delete(); return back()->with('success','Subcategoría eliminada.'); }
    private function data(Request $r, ?Subcategory $item=null): array { $v=$r->validate(['category_id'=>['required','exists:categories,id'],'name'=>['required','string','max:120'],'slug'=>['nullable','string','max:140',Rule::unique('subcategories')->where(fn($q)=>$q->where('category_id',$r->integer('category_id')))->ignore($item)],'description'=>['nullable','string','max:2000']]); $v['slug']=($v['slug']??null)?:Str::slug($v['name']); $v['active']=$r->boolean('active'); return $v; }
}
