<?php
namespace App\Http\Controllers; use App\Models\CartItem; use App\Models\Product; use Illuminate\Http\RedirectResponse; use Illuminate\Http\Request; use Illuminate\View\View;
class CartController extends Controller {
 public function index(Request $r):View{$items=$r->user()->cartItems()->with('product.brand')->get();return view('cart.index',['items'=>$items,'total'=>$items->sum->line_total]);}
 public function store(Request $r,Product $product):RedirectResponse{$r->validate(['quantity'=>['nullable','integer','min:1','max:99']]);abort_unless($product->active,404);$qty=$r->integer('quantity',1);$item=CartItem::firstOrNew(['user_id'=>$r->user()->id,'product_id'=>$product->id]);$item->quantity=min(99,($item->exists?$item->quantity:0)+$qty);$item->save();return back()->with('success','Producto agregado al carrito.');}
 public function update(Request $r,CartItem $cartItem):RedirectResponse{$this->own($r,$cartItem);$d=$r->validate(['quantity'=>['required','integer','min:1','max:99']]);$cartItem->update($d);return back()->with('success','Cantidad actualizada.');}
 public function destroy(Request $r,CartItem $cartItem):RedirectResponse{$this->own($r,$cartItem);$cartItem->delete();return back()->with('success','Producto eliminado del carrito.');}
 private function own(Request $r,CartItem $i):void{abort_unless($i->user_id===$r->user()->id,403);}
}
