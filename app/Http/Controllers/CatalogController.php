<?php
namespace App\Http\Controllers;
use App\Models\Brand; use App\Models\Category; use App\Models\Product; use App\Models\ProductSegment; use App\Models\Subcategory;
use Illuminate\Http\Request; use Illuminate\View\View;
class CatalogController extends Controller {
    public function index(Request $request): View {
        $query=Product::query()->with(['subcategory.category','segment','brand'])->where('active',true);
        $term=trim($request->string('q')->toString());
        $query->when($term!=='',fn($q)=>$q->where(fn($x)=>$x->where('name','ilike',"%{$term}%")->orWhere('model','ilike',"%{$term}%")->orWhere('description','ilike',"%{$term}%")->orWhere('sku','ilike',"%{$term}%")));
        $query->when($request->filled('category'),fn($q)=>$q->whereHas('subcategory.category',fn($x)=>$x->where('slug',$request->string('category'))));
        $query->when($request->filled('subcategory'),fn($q)=>$q->whereHas('subcategory',fn($x)=>$x->where('slug',$request->string('subcategory'))));
        $query->when($request->filled('segment'),fn($q)=>$q->whereHas('segment',fn($x)=>$x->where('slug',$request->string('segment'))));
        match($request->string('order')->toString()){'pa'=>$query->orderBy('price'),'pd'=>$query->orderByDesc('price'),'na'=>$query->orderBy('name'),'nd'=>$query->orderByDesc('name'),default=>$query->orderBy('position')->latest()};
        return view('catalog.index',[
            'products'=>$query->paginate(24)->withQueryString(),
            'categories'=>Category::with(['subcategories'=>fn($q)=>$q->where('active',true)->with(['segments'=>fn($s)=>$s->where('active',true)->orderBy('position')->orderBy('name')])->orderBy('name')])->where('active',true)->orderBy('name')->get(),
            'subcategories'=>Subcategory::with('category')->where('active',true)->orderBy('name')->get(),
            'segments'=>ProductSegment::with('subcategory.category')->where('active',true)->orderBy('name')->get(),
            'featured'=>Product::with(['brand','segment'])->where('active',true)->where('featured',true)->orderBy('position')->limit(8)->get(),
            'slides'=>Product::with('brand')->where('active',true)->where('on_slides',true)->orderBy('position')->limit(5)->get(),
            'brands'=>Brand::where('active',true)->orderBy('position')->limit(12)->get(),
        ]);
    }
    public function show(Product $product): View { abort_unless($product->active,404); $product->load(['subcategory.category','segment','brand']); return view('catalog.show',compact('product')); }
}
