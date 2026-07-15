<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\ProductSegment; use App\Models\Subcategory;
use Illuminate\Http\RedirectResponse; use Illuminate\Http\Request; use Illuminate\Support\Str; use Illuminate\Validation\Rule; use Illuminate\View\View;
class SegmentController extends Controller {
    public function index(): View { return view('admin.segments.index',['items'=>ProductSegment::with('subcategory.category')->withCount('products')->orderBy('position')->orderBy('name')->paginate(30)]); }
    public function create(): View { return view('admin.segments.form',$this->formData(new ProductSegment)); }
    public function store(Request $request): RedirectResponse { ProductSegment::create($this->data($request)); return redirect()->route('admin.segments.index')->with('success','Filtro creado.'); }
    public function edit(ProductSegment $segment): View { return view('admin.segments.form',$this->formData($segment)); }
    public function update(Request $request,ProductSegment $segment): RedirectResponse { $segment->update($this->data($request,$segment)); return redirect()->route('admin.segments.index')->with('success','Filtro actualizado.'); }
    public function destroy(ProductSegment $segment): RedirectResponse { $segment->delete(); return back()->with('success','Filtro eliminado; los productos quedaron sin ese filtro.'); }
    private function formData(ProductSegment $item): array { return ['item'=>$item,'subcategories'=>Subcategory::with('category')->orderBy('name')->get()]; }
    private function data(Request $request,?ProductSegment $item=null): array {
        $data=$request->validate(['subcategory_id'=>['required','exists:subcategories,id'],'name'=>['required','string','max:120'],'slug'=>['nullable','string','max:140',Rule::unique('product_segments')->where(fn($q)=>$q->where('subcategory_id',$request->integer('subcategory_id')))->ignore($item)],'description'=>['nullable','string','max:2000'],'position'=>['nullable','integer','min:0','max:9999']]);
        $data['slug']=($data['slug']??null)?:Str::slug($data['name']); $data['position']=$data['position']??0; $data['active']=$request->boolean('active'); return $data;
    }
}
